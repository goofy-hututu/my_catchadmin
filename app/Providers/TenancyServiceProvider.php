<?php

namespace App\Providers;

use App\Tenancy\Commands\CreateTenantCommand;
use App\Tenancy\Commands\ListTenantsCommand;
use App\Tenancy\Commands\MigrateTenantsCommand;
use App\Tenancy\TenancyManager;
use Illuminate\Support\ServiceProvider;

class TenancyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenancyManager::class, function () {
            return new TenancyManager();
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateTenantCommand::class,
                ListTenantsCommand::class,
                MigrateTenantsCommand::class,
            ]);
        }
    }
}
