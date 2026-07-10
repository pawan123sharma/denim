<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function products(Request $request)
    {
        $query = Product::with('primaryImage')->active();

        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('search')) $query->where('name', 'like', '%' . $request->search . '%');
        if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
        if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);
        if ($request->filled('size')) $query->whereJsonContains('sizes', $request->size);
        if ($request->filled('color')) $query->whereJsonContains('colors', $request->color);

        return response()->json($query->paginate(12));
    }

    public function placeOrder(Request $request)
    {
        $request->validate(['shipping_address' => 'required|string']);

        $items = auth()->user()->cartItems()->with('product')->get();
        if ($items->isEmpty()) {
            return response()->json(['error' => 'Cart is empty'], 422);
        }

        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        $order = auth()->user()->orders()->create([
            'total' => $total,
            'status' => 'Pending',
            'shipping_address' => $request->shipping_address,
        ]);

        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'size' => $item->size,
                'color' => $item->color,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
            $item->product->decrement('stock', $item->quantity);
        }

        auth()->user()->cartItems()->delete();

        return response()->json(['message' => 'Order placed', 'order_id' => $order->id], 201);
    }

    public function myOrders()
    {
        return response()->json(
            auth()->user()->orders()->with('items.product')->latest()->get()
        );
    }
}
