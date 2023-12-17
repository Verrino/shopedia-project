<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index() {
        $pengguna = Auth::user();
        dump($pengguna);
        if ($pengguna) {
            if ($pengguna->rolePengguna = 'penjual') {
                return redirect()->intended('penjual');
            }
            else if ($pengguna->rolePengguna = 'pembeli') {
                return redirect()->intended('pembeli');
            }
        }
        // return view('login');
    }

    public function signUp() {
        return view('signup');
    }

    public function login() {
        return view('login');
    }

    public function prosesSignUp(Request $request) {
        $request->validate([
            'emailPengguna' => 'required',
            'passwordPengguna' => 'required',
        ]);
        
        $pengguna = Pengguna::create([
            'emailPengguna' => $request->emailPengguna,
            'passwordPengguna' => $request->passwordPengguna,
            'rolePengguna' => 'pembeli',
        ]);
        return redirect('login');
    }

    public function prosesLogin(Request $request) {
        $credentials = $request->only('emailPengguna', 'passwordPengguna');

        $validator = Validator::make($credentials, [
            'emailPengguna' => 'required|email',
            'passwordPengguna' => 'required',
        ]);

        $credentials['password'] = $credentials['passwordPengguna'];

        if ($validator->fails()) {
            return redirect('login')->withErrors($validator)->withInput();
        }
        $pengguna = Pengguna::where('emailPengguna', $request->emailPengguna)->first();
        
        if (Auth::attempt($credentials)) {
    
            if ($pengguna) {
                if ($pengguna->rolePengguna == 'penjual') {
                    return redirect()->intended('penjual');
                } else if ($pengguna->rolePengguna == 'pembeli') {
                    dump($pengguna);
                    return redirect()->intended('pembeli');
                }
            }
        }
        // return redirect('login');
    }
}
