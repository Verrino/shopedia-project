<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TyController;
use App\Http\Controllers\HistoryController;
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

Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/ty', function () {
    return view('ty');
})->name('ty');

Route::get('/produk', [ProdukController::class, 'index'])->name('produk');


Route::get('/produk/{idProduk}', [ProdukController::class, 'show'])->name('detailproduk');

Route::post('/produk', [ProdukController::class, 'index'])->name('search');



Route::middleware('auth')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/register-seller', function() {
        return view('register-seller');
    })->name('register-seller');

    Route::post('/proses-register-seller', [PenggunaController::class, 'signSeller'])->name('proses-register-seller');

    Route::get('/profile', [PenggunaController::class, 'profilePage'])->name('profile');

    Route::get('/edit-profile', [PenggunaController::class, 'editPage'])->name('edit-profile');

    Route::post('/edit-profile', [PenggunaController::class, 'update'])->name('proses-editprofile');
    
    Route::get('/mystore', [PenggunaController::class, 'storePage'])->name('mystore');

    Route::get('/addproduct', [ProdukController::class, 'addProduct'])->name('addproduct');

    Route::post('/proses-addproduct', [ProdukController::class, 'store'])->name('proses-addproduct');

    Route::get('/cart', [CartController::class, 'showCart'])->name('cart');

    Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('addToCart');

    Route::post('/cart/increment/{idCart}/{stock}', [CartController::class, 'addIncrement'])->name('cart.add');

    Route::post('/cart/decrement/{idCart}', [CartController::class, 'addDecrement'])->name('cart.sub');

    Route::delete('/cart/{cart}', [CartController::class,'destroy'])->name('cart.destroy');

    Route::get('/produk/edit/{idProduk}', [ProdukController::class, 'edit'])->name('edit-produk');

    Route::post('/produk/edit/{idProduk}', [ProdukController::class, 'update'])->name('proses-editproduct');

    Route::delete('/produk/delete/{produk}', [ProdukController::class, 'destroy'])->name('proses-deleteproduct');

    Route::post('/checkout', [CheckoutController::class, 'index'])->name('checkout');

    Route::post('/checkout/proses', [CheckoutController::class, 'proses'])->name('proses-checkout');

    Route::get('/history', [HistoryController::class, 'index'])->name('history');
});

