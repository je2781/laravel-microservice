<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Queue;
use App\RabbitMQ\CustomConnector;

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
        // Register your custom RabbitMQ connector
        Queue::addConnector('custom-rabbitmq', function () {
            return new CustomConnector();
        });
    }
}
