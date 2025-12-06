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
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::first();
                // Fallback object to prevent errors if table is empty (though seeder handles this)
                if (!$settings) {
                    $settings = new \App\Models\Setting([
                        'site_name' => 'Ghorer Bazar',
                        'currency_symbol' => '$',
                    ]);
                }
                \Illuminate\Support\Facades\View::share('settings', $settings);
            }
        } catch (\Exception $e) {
            // Suppress errors during build/deployment when DB might not be ready
        }
    }
}
