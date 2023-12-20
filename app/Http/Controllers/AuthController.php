<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'emailPengguna' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('emailPengguna', 'password');

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('home');
        }

        return back()->withErrors([
            'emailPengguna' => 'The provided credentials do not match our records.',
        ]);
    }

    public function prosesSignUp(Request $request)
    {
        $request->validate([
            'emailPengguna' => 'required',
            'password' => 'required',
        ]);

        $request['password'] = bcrypt($request->password);

        Pengguna::create($request->all());

        return redirect()->route('login');
    }

    public function logout()
    {
        auth()->logout();

        return redirect()->route('login');
    }
}
