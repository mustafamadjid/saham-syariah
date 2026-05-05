<?php

namespace App\Providers;

use App\Contracts\ShariaStockInterface;
use App\Services\ShariaStockService;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;


class ShariaStockProvider extends ServiceProvider implements DeferrableProvider
{
    public function provides() {
        return [ShariaStockInterface::class];
    }

    /**
     * Register services.
     */
    public function register(): void
    {
        //
        $this->app->bind(ShariaStockInterface::class, ShariaStockService::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
