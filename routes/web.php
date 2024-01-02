<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    
    Route::get('/signup', function () {
        return view('signup');
    })->name('register');
});


Route::post('proses-login', [AuthController::class, 'prosesLogin'])->name('proses-login');

Route::post('proses-signup', [AuthController::class, 'prosesSignUp'])->name('proses-signup');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/register-seller', function() {
        return view('register-seller');
    })->name('register-seller');

    Route::post('/proses-register-seller', [PenggunaController::class, 'signSeller'])->name('proses-register-seller');

    Route::get('/cart', function () {
        return view('cart');
    })->name('cart');
    
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    
    Route::get('/mystore', [PenggunaController::class, 'storePage'])->name('mystore');

    Route::get('/addproduct', [ProdukController::class, 'addProduct'])->name('addproduct');

    Route::post('/proses-addproduct', [ProdukController::class, 'store'])->name('proses-addproduct');
});

Route::get('/produk', function(){
    return view('produk.produk');
});

Route::get('/detail_produk', function(){
    return view('produk.detail_produk');
});
// Route::get('/cart', function () {
//     return view('cart');
// })->name('cart');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/cart', [CartController::class, 'showCart'])->name('cart');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk');

Route::get('/produk/{idProduk}', [ProdukController::class, 'show'])->name('detailproduk');

Route::delete('/cart/{cart}', [CartController::class,'destroy'])->name('cart.destroy');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('addToCart');

Route::post('/update-quantity', [CartController::class, 'updateQuantity'])->name('updateQuantity');


