<?php

use App\Services\OrderService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('orders:expire-overdue', function (OrderService $orderService) {
    $expired = $orderService->expireOverdueOrders();

    $this->info($expired.' pesanan kedaluwarsa diproses.');
})->purpose('Expire unpaid orders whose invoice passed its due date');

Schedule::command('orders:expire-overdue')->everyFifteenMinutes();
