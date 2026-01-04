<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function form()
    {
        abort_if(empty(session('cart')), 404);
        return view('shop.checkout');
    }

    public function store(Request $r)
    {
        $cart = session('cart');
        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);

        $order = Order::create([
            'invoice'       => 'ECO-' . time(),
            'customer_name' => $r->name,
            'phone'         => $r->phone,
            'address'       => $r->address,
            'subtotal'      => $subtotal,
            'total'         => $subtotal + 10000,
            'status'        => 'pending',
        ]);

        foreach ($cart as $id => $item) {

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $id,
                'price'      => $item['price'],
                'qty'        => $item['qty'],
                'subtotal'   => $item['price'] * $item['qty'],
            ]);

          
            Product::where('id', $id)->decrement('stock', $item['qty']);
        }

        session()->forget('cart');
        return redirect('/invoice/' . $order->invoice);
    }

    public function invoice($invoice)
    {
        $order = Order::where('invoice', $invoice)->firstOrFail();
        return view('shop.invoice', compact('order'));
    }
}
