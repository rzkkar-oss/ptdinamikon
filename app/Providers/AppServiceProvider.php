<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        // Pagination memakai tampilan Bootstrap 5.
        Paginator::useBootstrapFive();

        View::composer('*', function (): void {
            try {
                if (! Schema::hasTable('company_profiles')) {
                    return;
                }

                $profile = CompanyProfile::first();
            } catch (\Throwable) {
                // Jangan biarkan masalah database merusak halaman, termasuk halaman error.
                return;
            }

            if (! $profile) {
                return;
            }

            config([
                'company.name' => $profile->name,
                'company.tagline' => $profile->tagline ?: config('company.tagline'),
                'company.description' => $profile->description ?: config('company.description'),
                'company.address' => $profile->address ?: config('company.address'),
                'company.phone' => $profile->phone ?: config('company.phone'),
                'company.email' => $profile->email ?: config('company.email'),
                'company.whatsapp' => $profile->whatsapp ?: config('company.whatsapp'),
                'company.vision' => $profile->vision ?: config('company.vision'),
                'company.missions' => $profile->mission ? preg_split('/\r\n|\r|\n/', $profile->mission, -1, PREG_SPLIT_NO_EMPTY) : config('company.missions'),
            ]);
        });
    }
}