<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== auth()->id(), 403);
        $order->load('items.product');
        return view('orders.show', compact('order'));
    }

    public function checkout()
    {
        $items = auth()->user()->cartItems()->with('product')->get();
        abort_if($items->isEmpty(), 302, redirect()->route('cart.index'));
        $total = $items->sum(fn($i) => $i->product->price * $i->quantity);
        return view('orders.checkout', compact('items', 'total'));
    }

    public function place(Request $request)
    {
        $request->validate(['shipping_address' => 'required|string|max:500']);

        $items = auth()->user()->cartItems()->with('product')->get();
        abort_if($items->isEmpty(), 422);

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

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully!');
    }
}
