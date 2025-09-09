<?php

namespace App\Http\Controllers;

use App\Jobs\ProductLiked;
use App\Models\Product;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    public function index(){
        return Product::latest()->get();
    }

    public function like(Product $product){
        $response = Http::get('http://host.docker.internal:8000/api/user');

        $user =  $response->json();

        try {
            $like = Like::create([
                'user_id' => $user['id'],
                'product_id' => $product->id
            ]);

            ProductLiked::dispatch($like->toArray())->onQueue('admin_queue');

            return response([
                'message' => 'success'
            ], Response::HTTP_CREATED);
        } catch (\Exception $ex) {
            //throw $th;
            return response([
                'error' => 'You have already liked this product'
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}
