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
        $totalPrice = $request->input('inputTotalHarga') ?? $carts->sum('subtotal');
        $totalJumlah = $request->input('inputJumlah');
        
        return view('checkout', ['carts' => $carts, 'totalPrice' => $totalPrice , 'totalJumlah' => $totalJumlah]);
    }
    
}