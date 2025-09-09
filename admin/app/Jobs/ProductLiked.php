<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Product;
class ProductLiked implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


   
    public function __construct(public $like_data)
    {
      
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
       $extracted_product =  Product::find($this->like_data['product_id']);

       $extracted_product->likes++;
       $extracted_product->save();
    }
}
