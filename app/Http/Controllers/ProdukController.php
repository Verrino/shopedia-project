<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        
        $produk = Produk::all();
        $kategori = Kategori::all();
        return view('produk.halaman_produk', ['produk' => $produk , 'kategori' => $kategori]);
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
        if (Auth()->user()->rolePengguna == 'pembeli') {
            return redirect('/home');
        }

        $validator = $request->validate([
            'namaProduk' => 'required|max:255',
            'detailProduk' => 'required',
            'stock' => 'required',
            'hargaProduk' => 'required',
            'idKategori' => 'required',
            'imageAsset' => 'required',
        ]);

        $produk = new Produk();
        $produk->namaProduk = $request->namaProduk;
        $produk->detailProduk = $request->detailProduk;
        $produk->stock = $request->stock;
        $produk->hargaProduk = $request->hargaProduk;
        $produk->idPengguna = Auth()->user()->idPengguna;
        $produk->idKategori = $request->idKategori;

        if ($request->hasFile('imageAsset')) {
            $file = $request->file('imageAsset');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move('storage/images/', $filename);
            $produk->imageAsset = $filename;
        }
        $produk->save();

        return redirect()->route('mystore');
    }

    /**
     * Display the specified resource.
     */
    public function show(String $idProduk)
    {
        $produk = Produk::find($idProduk);
        $penjual = Pengguna::find($produk->idPengguna);
        return view('produk.detail_produk', compact('produk', 'penjual'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $idProduk)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $idProduk)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $idProduk)
    {
        //
    }

    public function addProduct()
    {
        if (Auth()->user()->rolePengguna == 'pembeli') {
            return redirect('/home');
        }
        $categories = Kategori::all();
        return view('addproduct', compact('categories'));
    }
}
