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
        $user = auth()->user();

        // Check if the user is authenticated
        if ($user) {
            // Get the user's cart items
            $carts = Cart::where('idPengguna', $user->id)->get();
    
            return view('cart', compact('carts'));
        }
    
        // If the user is not authenticated, you may want to handle it accordingly
        // For example, redirect them to the login page
        return redirect()->route('login')->with('error', 'Please log in to view your cart.');
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->route('cart')->with("info", "Product $cart->id deleted successfully");
    }

    public function addToCart(Request $request)
    {
        $productId = $request->input('produk_id');
        $product = Produk::find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $userId = auth()->user()->id;

        // Check if the product is already in the user's cart
        $existingCartItem = Cart::where('idPengguna', $userId)
            ->where('idProduk', $productId)
            ->first();

        if ($existingCartItem) {
            // If the product is already in the cart, update the quantity
            $existingCartItem->increment('jumlah');
            $existingCartItem->update(['subtotal' => $existingCartItem->hargaProduk * $existingCartItem->jumlah]);
        } else {
            // If the product is not in the cart, add it
            Cart::create([
                'namaProduk' => $product->namaProduk,
                'idPengguna' => $userId,
                'idProduk' => $productId,
                'gambar' => $product->imageAsset,
                'hargaProduk' => $product->hargaProduk,
                'subtotal' => $product->hargaProduk,
            ]);
        }

        // Update the total price for the user's cart
        $totalPrice = Cart::where('idPengguna', $userId)->sum('subtotal');
        $lastCartEntry = Cart::where('idPengguna', $userId)->latest()->first();
        $lastCartEntry->update(['totalPrice' => $totalPrice]);

        return redirect()->route('cart')->with('success', 'Product added to cart successfully.');
    }
}
