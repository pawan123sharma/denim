<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $newArrivals   = Product::with('primaryImage')->active()->latest()->take(8)->get();
        $featured      = Product::with('primaryImage')->active()->where('stock', '>', 0)->inRandomOrder()->take(4)->get();
        $categories    = ['Jeans', 'Jackets', 'Shirts', 'Shorts', 'Skirts', 'Other'];
        $totalProducts = Product::active()->count();
        $totalCategories = Product::active()->distinct('category')->count('category');

        return view('home', compact('newArrivals', 'featured', 'categories', 'totalProducts', 'totalCategories'));
    }
}
