<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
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
    return view('home');
});

Route::middleware('auth')->group(function () {
    Route::get('/penjual', function () {
        return view('home');
    });
    Route::get('/pembeli', function () {
        return view('home');
    }); 
});

Route::get('signup', [AuthController::class, 'signUp'])->name('signup');
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('proses-signup', [AuthController::class, 'prosesSignUp'])->name('proses-signup');
Route::post('proses-login', [AuthController::class, 'prosesLogin'])->name('proses-login');
