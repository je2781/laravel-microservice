<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Product;
class ProductUpdated implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public $product_data)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $extracted_product = Product::find($this->product_data['id']);

        $extracted_product->update([
            'title' => $this->product_data['title'],
            'image' => $this->product_data['image'],
            'created_at' => $this->product_data['created_at'],
            'updated_at' => $this->product_data['updated_at']
        ]);
    }
}
