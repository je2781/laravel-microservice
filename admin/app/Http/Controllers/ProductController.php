<?php

namespace App\Http\Controllers;

use App\Jobs\ProductCreated;
use App\Jobs\ProductDeleted;
use App\Jobs\ProductUpdated;
use Illuminate\Http\Request;
use App\Models\Product;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function index(){
        return Product::latest()->get();
    }

    public function show(Product $product){
        return Product::find($product->id);
    }

    public function store(Request $request){
  
        $product = Product::create($request->only('title', 'image'));

        ProductCreated::dispatch($product->toArray())->onQueue('main_queue');

        return response($product, Response::HTTP_CREATED);
    }

    public function update(Product $product, Request $request){
        $extracted_product = Product::whereId($product->id);
        
        if(!$extracted_product){
            return response([
                'message' => 'product not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $extracted_product->update($request->only('title', 'image'));

        ProductUpdated::dispatch($extracted_product->toArray())->onQueue('main_queue');

        return response($extracted_product, Response::HTTP_ACCEPTED);

    }

    public function destroy(Product $product, Request $request){
        Product::destroy($product->id);
      
        ProductDeleted::dispatch($product->id)->onQueue('main_queue');

        return response([
            'message' => 'product deleted'
        ], Response::HTTP_NO_CONTENT);

    }
}
