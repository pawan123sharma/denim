<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('primaryImage')->active();
      

        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('category', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        if ($request->filled('size')) {
            $query->whereJsonContains('sizes', $request->size);
        }
        if ($request->filled('color')) {
            $query->whereJsonContains('colors', $request->color);
        }

        match ($request->sort) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default      => $query->latest(),
        };

        $products        = $query->paginate(12)->withQueryString();
        $categories      = ['Jeans', 'Jackets', 'Shirts', 'Shorts', 'Skirts', 'Other'];
        $totalProducts   = Product::active()->count();
        $totalCategories = Product::active()->distinct('category')->count('category');

        return view('shop.index', compact('products', 'categories', 'totalProducts', 'totalCategories'));
    }

    public function show(Product $product)
    {
        abort_if(!$product->is_active, 404);
        $product->load('images');
        return view('shop.show', compact('product'));
    }
}
