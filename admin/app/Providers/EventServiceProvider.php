<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use App\Jobs\ProductLiked;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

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
        App::bindMethod(ProductLiked::class. '@handle',  fn($job) => $job->handle());
     
    }
}
