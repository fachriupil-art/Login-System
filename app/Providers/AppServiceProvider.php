<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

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
            if (Schema::hasTable('settings')) {
                $shop_settings = Setting::pluck('value', 'key')->all();
                View::share('shop_settings', $shop_settings);

                // Share cart count globally
                View::composer('*', function ($view) {
                    if (auth()->check()) {
                        $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('jumlah');
                        $view->with('cartCount', $cartCount);
                    } else {
                        $view->with('cartCount', 0);
                    }
                });
            }
        } catch (\Exception $e) {
            // Abaikan jika DB belum siap
        }
    }
}
