<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('billing:generate-invoices')->monthlyOn(1, '01:00');
Schedule::command('billing:auto-isolate')->dailyAt('02:00');
