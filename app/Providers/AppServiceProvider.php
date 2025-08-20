<?php

namespace App\Providers;

use App\Models\Expense;
use App\Models\ClientPayment;
use App\Observers\ExpenseObserver;
use Illuminate\Support\ServiceProvider;
use App\Observers\ClientPaymentObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ClientPayment::observe(ClientPaymentObserver::class);
        Expense::observe(ExpenseObserver::class);
        ClientPayment::observe(ClientPaymentObserver::class);
    }
}
