<?php

namespace App\Http\Controllers\Api\Home;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaHomeResource;
use App\Http\Resources\ProductResource;
use App\Models\MediaHome;
use App\Models\Product;
use App\Traits\ApiResponse;

class HomeController extends Controller
{
    use ApiResponse;

    public function getHomeData()
    {
        $homeMedia = MediaHome::query()->active()->first();
        $products = Product::query()->latest()->limit(4)->active()->get();
        $data = [
            'home-media' => MediaHomeResource::make($homeMedia),
            'products' => ProductResource::collection($products)
        ];
        return $this->apiresponse('Home data retrieved successfully', 200, $data);

    }
}
