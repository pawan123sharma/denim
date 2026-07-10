<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = auth()->user()->cartItems()->with('product.primaryImage')->get();
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'size' => 'required|string',
            'color' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = auth()->user()->cartItems()
            ->where('product_id', $product->id)
            ->where('size', $request->size)
            ->where('color', $request->color)
            ->first();

        if ($item) {
            $item->increment('quantity', $request->quantity);
        } else {
            auth()->user()->cartItems()->create([
                'product_id' => $product->id,
                'size' => $request->size,
                'color' => $request->color,
                'quantity' => $request->quantity,
            ]);
        }

        if ($request->wantsJson()) {
            $count = auth()->user()->cartItems()->sum('quantity');
            return response()->json(['message' => 'Added to cart', 'cart_count' => $count]);
        }

        return back()->with('success', 'Added to cart!');
    }

    public function update(Request $request, CartItem $item)
    {
        abort_if($item->user_id !== auth()->id(), 403);
        $request->validate(['quantity' => 'required|integer|min:1']);
        $item->update(['quantity' => $request->quantity]);

        if ($request->wantsJson()) {
            $items = auth()->user()->cartItems()->with('product')->get();
            $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
            return response()->json(['total' => number_format($total, 2)]);
        }

        return back();
    }

    public function remove(CartItem $item)
    {
        abort_if($item->user_id !== auth()->id(), 403);
        $item->delete();

        if (request()->wantsJson()) {
            $items = auth()->user()->cartItems()->with('product')->get();
            $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
            return response()->json(['total' => number_format($total, 2)]);
        }

        return back()->with('success', 'Item removed.');
    }
}
