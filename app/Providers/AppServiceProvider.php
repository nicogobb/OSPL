<?php

namespace App\Providers;

use App\Auth\Md5UserProvider;
use App\Models\Tenant;
use App\Tenancy\TenantManager;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('tenancy', fn() => new TenantManager());
    }

    public function boot(): void
    {
        Auth::provider('md5-eloquent', function ($app, array $config) {
            return new Md5UserProvider($app['hash'], $config['model']);
        });

        // Tenant route model binding usa conexión landlord
        Route::bind('tenant', fn($value) => Tenant::on('landlord')->findOrFail($value));
    }
}
