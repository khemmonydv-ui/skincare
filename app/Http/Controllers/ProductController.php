<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    // Homepage: Get 4 featured products
    public function home()
    {
        $featuredProducts = Product::where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact('featuredProducts'));
    }

    // Product page: Get all products with pagination
    public function index()
    {
        $products = Product::latest()->paginate(8);

        return view('products.index', compact('products'));
    }
}