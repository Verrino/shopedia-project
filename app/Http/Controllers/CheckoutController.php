<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    //
    public function index(Request $request) {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        if ($request->input('inputTotalHarga') == 0) {
            return redirect()->route('cart');
        }
        $idCarts = explode(',', $request->input('inputIdCart'));
        $carts = Cart::whereIn('idCart', $idCarts)->get();
        $totalPrice = $request->input('inputTotalHarga') ?? $carts->sum('subtotal');
    
        foreach ($carts as $cart) {
            $cart->totalPrice = $totalPrice;
            $cart->save();
        }
    
        return view('checkout', ['carts' => $carts, 'totalPrice' => $totalPrice, 'idKurir' => $request['idKurir']]);
    }

    public function proses(Request $request) {
        $idCarts = explode(',', $request['idCarts']);
        
        foreach ($idCarts as $idCart) {
            $cart = Cart::find($idCart);
            $penjualan = Penjualan::create([
                'idPengguna' => $cart->idPengguna,
                'idProduk' => $cart->idProduk,
                'idKurir' => $request['idKurir'],
                'jumlah' => $cart->jumlah,
                'totalHarga' => $cart->subtotal
            ]);
            $cart->delete();
        }

        return redirect()->route('home');
    }
}