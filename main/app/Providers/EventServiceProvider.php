<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Jobs\ProductCreated;
use App\Jobs\ProductDeleted;
use App\Jobs\ProductUpdated;
use App\Jobs\TestJob;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        App::bindMethod(TestJob::class. '@handle',  fn($job) => $job->handle());
        App::bindMethod(ProductCreated::class. '@handle',  fn($job) => $job->handle());
        App::bindMethod(ProductUpdated::class. '@handle',  fn($job) => $job->handle());
        App::bindMethod(ProductDeleted::class. '@handle',  fn($job) => $job->handle());

    }
}
