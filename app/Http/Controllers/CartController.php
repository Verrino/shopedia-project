<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function showCart()
    {
        $user = Auth::user();

        // Check if the user is authenticated
        if ($user) {
            // Get the user's cart items
            $carts = Cart::where('idPengguna', $user->idPengguna)->get();
    
            return view('cart', compact('carts'));
        }
    
        // If the user is not authenticated, you may want to handle it accordingly
        // For example, redirect them to the login page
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

        // Check if the product is already in the user's cart
        $existingCartItem = Cart::where('idPengguna', $idPengguna)
            ->where('idProduk', $idProduk)
            ->first();

        if ($existingCartItem) {
            // If the product is already in the cart, update the quantity
            $existingCartItem->increment('jumlah');
            $existingCartItem->update(['subtotal' => $existingCartItem->hargaProduk * $existingCartItem->jumlah]);
        } else {
            // If the product is not in the cart, add it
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

        // Update the total price for the user's cart
        $totalPrice = Cart::where('idPengguna', $idPengguna)->sum('subtotal');
        $lastCartEntry = Cart::where('idPengguna', $idPengguna)->latest()->first();
        $lastCartEntry->update(['totalPrice' => $totalPrice]);

        return redirect()->route('cart')->with('success', 'Product added to cart successfully.');
    }
}
