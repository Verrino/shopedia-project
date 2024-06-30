<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Kurir;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index() {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        $idPengguna = Auth::user()->idPengguna;

        $allPenjualan = Penjualan::where('idPengguna', $idPengguna)->get();

        $produks = [];
        $kurirs = [];

        foreach($allPenjualan as $penjualan) {
            $produk = Produk::find($penjualan->idProduk);
            $kurir = Kurir::find($penjualan->idKurir);

            array_push($produks, $produk);
            array_push($kurirs, $kurir);
        }

        return view('history', compact('allPenjualan', 'produks', 'kurirs'));
    }
}
