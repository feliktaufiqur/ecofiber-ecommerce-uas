<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function upload(Request $r, $invoice)
    {
        $order = Order::where('invoice', $invoice)->firstOrFail();

        $path = $r->file('proof')->store('payments', 'public');

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'proof'  => $path,
                'status' => 'waiting',
            ]
        );

        return back();
    }
}
