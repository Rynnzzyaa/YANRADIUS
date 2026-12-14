<?php

namespace App\Providers;

use App\Models\NocIncident;
use App\Models\Pop;
use App\Models\PsbRegistration;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            if (!Schema::hasTable('pops')) {
                return;
            }

            $view->with([
                'globalPops' => Pop::orderBy('id')->get(),
                'activeIncidents' => NocIncident::with('pop')->where('status', 'active')->latest('started_at')->get(),
                'openTicketCount' => Ticket::whereIn('status', ['open', 'in_progress'])->count(),
                'psbPendingCount' => PsbRegistration::where('status', '!=', 'aktif')->count(),
                'currentOperator' => auth()->user() ?? User::first(),
            ]);
        });
    }
}
