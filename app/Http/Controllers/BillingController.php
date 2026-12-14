<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\SystemSetting;
use App\Services\BillingService;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function __construct(protected BillingService $billingService) {}

    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $invoices = Invoice::with(['customer.pop', 'package'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest('due_date')
            ->get()
            ->map(function (Invoice $inv) {
                $tplKey = $inv->status === 'paid'
                    ? 'payment_confirmed'
                    : ($inv->status === 'overdue' ? 'isolated_notice' : 'invoice_created');
                $msg = $inv->customer ? $this->billingService->renderWhatsappMessage($tplKey, $inv->customer, $inv) : '';
                $inv->wa_url = $inv->customer ? $inv->customer->whatsappUrl($msg) : '#';
                return $inv;
            });

        $summary = [
            'paid_total' => Invoice::where('status', 'paid')->sum('amount'),
            'unpaid_total' => Invoice::where('status', 'unpaid')->sum('amount'),
            'overdue_total' => Invoice::where('status', 'overdue')->sum('amount'),
            'overdue_count' => Invoice::where('status', 'overdue')->count(),
        ];

        $recentPayments = Payment::with('customer')->latest('paid_at')->limit(6)->get();

        return view('billing.index', [
            'pageTitle' => 'Billing, Invoicing & Auto-Isolir',
            'invoices' => $invoices,
            'summary' => $summary,
            'recentPayments' => $recentPayments,
            'status' => $status,
        ]);
    }

    public function generate()
    {
        $count = $this->billingService->generateMonthlyInvoices();
        return back()->with('success', "Berhasil menerbitkan {$count} invoice bulanan baru.");
    }

    public function autoIsolate()
    {
        $res = $this->billingService->autoIsolateOverdue();
        return back()->with('success', "Auto-Isolir selesai: {$res['overdue_marked']} invoice jatuh tempo, {$res['customers_isolated']} pelanggan dipindahkan ke ISOLIR & CoA dikirim.");
    }

    public function pay(Request $request, Invoice $invoice)
    {
        $data = $request->validate([
            'method' => ['required', 'string', 'max:40'],
            'reference' => ['nullable', 'string', 'max:80'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $file = $request->file('proof');
            $filename = $invoice->invoice_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/proofs'), $filename);
            $proofPath = 'uploads/proofs/' . $filename;
        }

        $result = $this->billingService->markPaid($invoice, $data['method'], $data['reference'] ?? null, $proofPath);
        $extra = $result['reconnected'] ? ' Koneksi pelanggan otomatis dibuka isolirnya & CoA Disconnect dikirim!' : '';

        return back()->with('success', "Invoice {$invoice->invoice_number} ditandai LUNAS ({$data['method']}).{$extra}");
    }

    public function printInvoice(Invoice $invoice)
    {
        $invoice->load(['customer.pop', 'package', 'payments']);

        $company = [
            'name' => SystemSetting::getValue('company_name', 'PT NusaLink Telematika Indonesia'),
            'phone' => SystemSetting::getValue('company_phone', '021-5098-1122'),
            'address' => SystemSetting::getValue('company_address', 'Jl. Kemang Raya No. 88, Jakarta Selatan'),
        ];

        $msg = $invoice->customer
            ? $this->billingService->renderWhatsappMessage($invoice->status === 'paid' ? 'payment_confirmed' : 'invoice_created', $invoice->customer, $invoice)
            : '';

        return view('billing.invoice-print', [
            'invoice' => $invoice,
            'company' => $company,
            'waUrl' => $invoice->customer?->whatsappUrl($msg) ?? '#',
        ]);
    }
}
