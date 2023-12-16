<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index() {
        $pengguna = Auth::user();
        if ($pengguna) {
            if ($pengguna->rolePengguna = 'penjual') {
                return redirect()->intended('penjual');
            }
            else if ($pengguna->rolePengguna = 'pembeli') {
                return redirect()->intended('pembeli');
            }
        }
        return view('login');
    }

    public function signUp() {
        return view('signup');
    }

}
