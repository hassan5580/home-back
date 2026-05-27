<?php

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;
    public function getProducts()
    {
        $products = Product::query()->latest()->active()->paginate(10);
        return $this->apiresponse('Products retrieved successfully', 200, new ProductCollection($products));
    }

    public function getProduct($id)
    {
        $product = Product::query()->active()->find($id);
        if (!$product) {
            return $this->apiresponse('Product not found', 404);
        }
        return $this->apiresponse('Product retrieved successfully', 200,  ProductResource::make($product));
    }

}
