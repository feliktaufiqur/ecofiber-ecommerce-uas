<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    /**
     * HOME / BERANDA
     * url: /
     */
    public function index()
    {
        $products = Product::where('is_active', 1)->get();
        return view('shop.home', compact('products'));
    }

    /**
     * DETAIL PRODUK
     * url: /product/{id}
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('shop.show', compact('product'));
    }

    /**
     * DAFTAR PESANAN USER
     * url: /orders
     */
    public function orders()
    {
        // kalau pakai login
        if (Auth::check()) {
            $orders = Order::where('user_id', Auth::id())
                ->latest()
                ->get();
        } else {
            // fallback kalau belum login
            $orders = Order::latest()->get();
        }

        return view('shop.orders', compact('orders'));
    }
}
