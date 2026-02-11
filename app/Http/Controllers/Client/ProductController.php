<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // DB se products
        $products = Product::where('status', 1)->get();

        return view('client.products.index', compact('products'));
    }
}
