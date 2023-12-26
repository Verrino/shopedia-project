<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Pengguna::where('idPengguna', $id)->update(['rolePengguna' => 'penjual']);

        return redirect()->route('home');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) 
    {
        //
    }

    public function signSeller() {
        $pengguna = Auth::user();
        $pengguna->update(['rolePengguna' => 'penjual']);

        return redirect()->route('home');
    }

    public function storePage() {
        $products = Produk::all();
        return view('mystore', compact('products'));
    }
}
