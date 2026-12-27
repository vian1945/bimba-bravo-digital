<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        Paginator::useBootstrapFive();

        View::composer(['layouts.public', 'public.*'], function ($view) {
            $profile = array_replace(config('bimba.profile'), Setting::pluck('value', 'key')->all());
            $number = preg_replace('/\D/', '', $profile['institution_whatsapp'] ?? '');
            if (str_starts_with($number, '0')) {
                $number = '62'.substr($number, 1);
            }
            $view->with('institution', $profile);
            $view->with('contactUrl', $number ? 'https://wa.me/'.$number : 'mailto:'.$profile['institution_email']);
        });
    }
}
