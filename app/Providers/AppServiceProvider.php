<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
        $this->loadMigrationsFrom([
            module_path('Core', 'database/migrations/01_laravel'),
            module_path('Catalog', 'database/migrations/01_master'),
            module_path('Catalog', 'database/migrations/02_book'),
            module_path('Membership', 'database/migrations/01_master'),
            module_path('Circulation', 'database/migrations/01_transactions'),
        ]);
    }
}
