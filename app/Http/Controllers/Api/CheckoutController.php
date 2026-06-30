<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $cartItems = $request->user()->cartItems()->with('product')->get();
        abort_if($cartItems->isEmpty(), 422, 'Cart is empty.');

        return DB::transaction(function () use ($request, $data, $cartItems) {
            $subtotal = $cartItems->sum(fn ($item) => $item->quantity * $item->product->price);
            $shipping = $subtotal >= 100 ? 0 : 5;

            $order = Order::create($data + [
                'user_id' => $request->user()->id,
                'order_number' => 'ORD-'.now()->format('YmdHis').'-'.$request->user()->id,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            foreach ($cartItems as $item) {
                abort_if($item->quantity > $item->product->stock, 422, "{$item->product->name} does not have enough stock.");

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'total' => $item->quantity * $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $request->user()->cartItems()->delete();

            return response()->json($order->load('items'), 201);
        });
    }
}
