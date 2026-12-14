<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\WhatsappTemplate;
use Illuminate\Support\Facades\DB;

class BillingService
{
    public function __construct(protected RadiusService $radiusService) {}

    /**
     * Terbitkan invoice pertama saat aktivasi PSB:
     * - Prabayar Fixed: Prorata sisa hari bulan berjalan.
     * - Prabayar Cycle: Full 30 hari sejak tanggal aktivasi.
     */
    public function createInitialInvoice(Customer $customer): Invoice
    {
        $customer->loadMissing('package');
        $package = $customer->package;

        $basePrice = (int) $package->price;
        $isProrated = false;

        if ($customer->billing_scheme === 'prabayar_fixed') {
            $today = now();
            $daysInMonth = $today->daysInMonth;
            $remainingDays = max(1, ($daysInMonth - $today->day) + 1);
            if ($remainingDays < $daysInMonth) {
                $basePrice = (int) round(($basePrice / $daysInMonth) * $remainingDays / 1000) * 1000;
                $isProrated = true;
            }
            $dueDay = max(1, min(28, (int) $customer->billing_day));
            $dueDate = now()->addMonth()->setDay($dueDay);
        } else {
            $dueDate = now()->addDays(30);
        }

        $ppnAmount = $package->include_ppn
            ? (int) round($basePrice * ($package->ppn_percent / 100))
            : 0;

        $customer->update(['next_due_date' => $dueDate]);

        return Invoice::create([
            'invoice_number' => 'INV-' . now()->format('Ym') . '-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT),
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'period_label' => now()->locale('id')->translatedFormat('M Y'),
            'subtotal' => $basePrice,
            'ppn_amount' => $ppnAmount,
            'amount' => $basePrice + $ppnAmount,
            'is_prorated' => $isProrated,
            'due_date' => $dueDate->toDateString(),
            'status' => 'unpaid',
            'notes' => $isProrated ? 'Tagihan awal prorata (Prabayar Fixed)' : 'Tagihan awal full (Prabayar Cycle)',
        ]);
    }

    /**
     * Generate tagihan bulanan otomatis untuk pelanggan aktif/terisolir.
     */
    public function generateMonthlyInvoices(?string $periodLabel = null): int
    {
        $period = $periodLabel ?: now()->locale('id')->translatedFormat('M Y');
        $created = 0;

        $customers = Customer::with('package')
            ->whereIn('status', ['aktif', 'terisolir'])
            ->where('service_type', 'pppoe')
            ->get();

        foreach ($customers as $customer) {
            if ($customer->billing_scheme === 'prabayar_cycle' && $customer->next_due_date && $customer->next_due_date->isFuture()) {
                continue;
            }

            $exists = Invoice::where('customer_id', $customer->id)
                ->where('period_label', $period)
                ->exists();

            if ($exists) {
                continue;
            }

            $package = $customer->package;
            $subtotal = (int) $package->price;
            $ppn = $package->include_ppn ? (int) round($subtotal * ($package->ppn_percent / 100)) : 0;

            if ($customer->billing_scheme === 'prabayar_fixed') {
                $dueDay = max(1, min(28, (int) $customer->billing_day));
                $dueDate = now()->setDay($dueDay);
                if ($dueDate->isPast()) {
                    $dueDate = $dueDate->addMonth();
                }
            } else {
                $dueDate = now()->addDays(30);
            }

            Invoice::create([
                'invoice_number' => 'INV-' . now()->format('Ym') . '-' . str_pad((string) ($customer->id + 1000), 4, '0', STR_PAD_LEFT),
                'customer_id' => $customer->id,
                'package_id' => $package->id,
                'period_label' => $period,
                'subtotal' => $subtotal,
                'ppn_amount' => $ppn,
                'amount' => $subtotal + $ppn,
                'is_prorated' => false,
                'due_date' => $dueDate->toDateString(),
                'status' => 'unpaid',
            ]);

            $customer->update(['next_due_date' => $dueDate]);
            $created++;
        }

        return $created;
    }

    /**
     * Auto-Isolir Engine: cek tagihan melewati jatuh tempo, pindahkan ke group ISOLIR,
     * ubah status ke `terisolir`, dan tembak CoA/Disconnect.
     */
    public function autoIsolateOverdue(): array
    {
        $overdueInvoices = Invoice::with('customer.package')
            ->where('status', 'unpaid')
            ->whereDate('due_date', '<', now()->toDateString())
            ->get();

        $isolated = 0;
        foreach ($overdueInvoices as $invoice) {
            $invoice->update(['status' => 'overdue']);
            $customer = $invoice->customer;

            if ($customer && $customer->status === 'aktif') {
                $customer->update([
                    'status' => 'terisolir',
                    'suspended_at' => now(),
                ]);
                $this->radiusService->syncCustomer($customer);
                $this->radiusService->disconnectUser($customer->username);
                $isolated++;
            }
        }

        return [
            'overdue_marked' => $overdueInvoices->count(),
            'customers_isolated' => $isolated,
        ];
    }

    /**
     * Catat pembayaran manual + Auto-Reaktivasi jika pelanggan terisolir.
     */
    public function markPaid(Invoice $invoice, string $method = 'QRIS', ?string $reference = null, ?string $proofPath = null): array
    {
        $coaResult = null;
        $reconnected = false;

        DB::transaction(function () use ($invoice, $method, $reference, $proofPath, &$coaResult, &$reconnected) {
            if ($invoice->status === 'paid') {
                return;
            }

            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
                'payment_method' => $method,
                'payment_proof' => $proofPath,
            ]);

            Payment::create([
                'invoice_id' => $invoice->id,
                'customer_id' => $invoice->customer_id,
                'amount' => $invoice->amount,
                'method' => $method,
                'reference' => $reference ?: 'TRX-' . strtoupper(substr(md5((string) $invoice->id . now()), 0, 8)),
                'proof_path' => $proofPath,
                'received_by' => auth()->user()?->name ?? 'Admin Billing',
                'paid_at' => now(),
            ]);

            $customer = $invoice->customer;
            if ($customer && $customer->status === 'terisolir') {
                $hasOtherOverdue = Invoice::where('customer_id', $customer->id)
                    ->where('id', '!=', $invoice->id)
                    ->where('status', 'overdue')
                    ->exists();

                if (!$hasOtherOverdue) {
                    $customer->update([
                        'status' => 'aktif',
                        'suspended_at' => null,
                    ]);
                    $this->radiusService->syncCustomer($customer);
                    $coaResult = $this->radiusService->disconnectUser($customer->username);
                    $reconnected = true;
                }
            }
        });

        return [
            'reconnected' => $reconnected,
            'coa' => $coaResult,
        ];
    }

    /**
     * Render pesan WhatsApp dinamis dari template.
     */
    public function renderWhatsappMessage(string $templateKey, Customer $customer, ?Invoice $invoice = null): string
    {
        $tpl = WhatsappTemplate::where('key', $templateKey)->first();
        $body = $tpl?->body ?? 'Halo {nama}, tagihan {paket} sebesar {nominal} jatuh tempo {jatuh_tempo}.';

        $nominal = $invoice
            ? 'Rp ' . number_format($invoice->amount, 0, ',', '.')
            : 'Rp ' . number_format($customer->package?->totalWithPpn() ?? 0, 0, ',', '.');

        $dueDate = $invoice?->due_date?->format('d M Y') ?? ($customer->next_due_date?->format('d M Y') ?? '-');

        return strtr($body, [
            '{nama}' => $customer->name,
            '{paket}' => $customer->package?->name ?? '-',
            '{nominal}' => $nominal,
            '{jatuh_tempo}' => $dueDate,
            '{invoice}' => $invoice?->invoice_number ?? '-',
            '{username}' => $customer->username,
        ]);
    }
}
