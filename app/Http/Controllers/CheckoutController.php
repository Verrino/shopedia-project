<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    //
    public function index(Request $request) {
        $idCart = explode(',', $request->input('idCart'));
        $carts = Cart::whereIn('idCart', $idCart)->get();
        $totalPrice = $request->input('totalPrice') ?? $carts->sum('subtotal');
        
        return view('checkout', ['carts' => $carts, 'totalPrice' => $totalPrice]);
    }
    
}