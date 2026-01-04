<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller {
    public function index(){
        return view('shop.cart',['cart'=>session('cart',[])]);
    }

    public function add(Request $r){
        $p = Product::findOrFail($r->product_id);
        $cart = session('cart',[]);
        $cart[$p->id] = [
            'name'=>$p->name,
            'price'=>$p->price,
            'qty'=>($cart[$p->id]['qty'] ?? 0)+1
        ];
        session(['cart'=>$cart]);
        return back();
    }

    public function update(Request $r){
        session(['cart'=>$r->qty]);
        return back();
    }

    public function remove($id){
        $cart = session('cart',[]);
        unset($cart[$id]);
        session(['cart'=>$cart]);
        return back();
    }
}
