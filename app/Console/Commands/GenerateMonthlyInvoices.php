<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class GenerateMonthlyInvoices extends Command
{
    protected $signature = 'billing:generate-invoices {--period= : Label periode, misal "Des 2026"}';
    protected $description = 'Generate tagihan bulanan untuk pelanggan PPPoE aktif/suspended';

    public function handle(BillingService $billing): int
    {
        $count = $billing->generateMonthlyInvoices($this->option('period'));
        $this->info("Berhasil membuat {$count} invoice baru.");

        return self::SUCCESS;
    }
}
