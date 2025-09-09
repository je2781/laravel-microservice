<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\ProductCreated;

class FireEvent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fire-event';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        ProductCreated::dispatch();
    }
}
