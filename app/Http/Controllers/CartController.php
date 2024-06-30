<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Kurir;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function showCart()
    {
        $user = Auth::user();
        if ($user) {
            $carts = Cart::where('idPengguna', $user->idPengguna)->get();
            $produks = [];

            foreach ($carts as $cart) {
                $produk = Produk::find($cart->idProduk);

                array_push($produks, $produk);
            }
            $kurirs = Kurir::all();
    
            return view('cart', compact('carts', 'kurirs', 'produks'));
        }
    
        return redirect()->route('login')->with('error', 'Please log in to view your cart.');
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->back()->with("info", "Product $cart->idCart deleted successfully");
    }

    public function addToCart(Request $request)
    {
        $idProduk = $request->input('idProduk');
        $produk = Produk::find($idProduk);
        $idPengguna = Auth::user()->idPengguna;

        if (!$produk) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $existingCartItem = Cart::where('idPengguna', $idPengguna)
            ->where('idProduk', $idProduk)
            ->first();

        if ($existingCartItem) {
            if ($existingCartItem->jumlah < $produk->stock) {
                $existingCartItem->increment('jumlah');
                $existingCartItem->update(['subtotal' => $existingCartItem->hargaProduk * $existingCartItem->jumlah]);
            }
        } else {
            Cart::create([
                'namaProduk' => $produk->namaProduk,
                'idPengguna' => $idPengguna,
                'idProduk' => $idProduk,    
                'jumlah' => 1,
                'gambar' => $produk->imageAsset,
                'hargaProduk' => $produk->hargaProduk,
                'subtotal' => $produk->hargaProduk,
            ]);
        }

        $totalPrice = Cart::where('idPengguna', $idPengguna)->sum('subtotal');
        $lastCartEntry = Cart::where('idPengguna', $idPengguna)->latest()->first();
        $lastCartEntry->update(['totalPrice' => $totalPrice]);

        return redirect()->route('cart')->with('success', 'Product added to cart successfully.');
    }

    public function addIncrement(String $idCart, int $stock)
    {
        $cart = Cart::find($idCart);

        if ($cart->jumlah < $stock) {
            $cart->increment('jumlah');
    
            $cart->update(['subtotal' => $cart->hargaProduk * $cart->jumlah]);
    
            $totalPrice = Cart::where('idPengguna', $cart->idPengguna)->sum('subtotal');
    
            $cart->update(['totalPrice' => $totalPrice]);

        }

        return redirect()->route('cart');
    }

    public function addDecrement(String $idCart)
    {
        $cart = Cart::find($idCart);

        if ($cart) {
            $cart->jumlah--;

            if ($cart->jumlah <= 0) {
                $cart->delete();
            } else {
                $this->updateCart($cart);
            }
        }

        return redirect()->route('cart');
    }

    private function updateCart(Cart $cart)
    {
        $cart->update([
            'subtotal' => $cart->hargaProduk * $cart->jumlah,
            'totalPrice' => Cart::where('idPengguna', $cart->idPengguna)->sum('subtotal')
        ]);
    }
}
