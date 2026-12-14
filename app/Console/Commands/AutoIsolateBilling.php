<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class AutoIsolateBilling extends Command
{
    protected $signature = 'billing:auto-isolate';
    protected $description = 'Cek tagihan melewati jatuh tempo, pindahkan radusergroup ke ISOLIR, dan kirim CoA Disconnect ke MikroTik';

    public function handle(BillingService $billing): int
    {
        $result = $billing->autoIsolateOverdue();
        $this->info("Invoice overdue: {$result['overdue_marked']}, Pelanggan terisolir: {$result['customers_isolated']}");

        return self::SUCCESS;
    }
}
