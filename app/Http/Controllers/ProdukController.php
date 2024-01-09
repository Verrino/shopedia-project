<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use App\Models\Produk;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        $produk = Produk::where('namaProduk', 'like', '%' . $request['search'] . '%')->get();
        $kategori = Kategori::all();
        return view('produk.halaman_produk', ['produk' => $produk , 'kategori' => $kategori, 'search' => $request['search']]);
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
        if (!$produk) {
            return redirect()->route('mystore');
        }
        $penjual = Pengguna::find($produk->idPengguna);
        return view('produk.detail_produk', compact('produk', 'penjual'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $idProduk)
    {
        $produk = Produk::find($idProduk);
        $categories = Kategori::all();
        return view('edit_product', compact('produk', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $idProduk)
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
        ]);

        $produk = Produk::find($idProduk);
        if ($produk->namaProduk != $request->namaProduk) {
            $produk->namaProduk = $request->namaProduk;
        }
        if ($produk->detailProduk != $request->detailProduk) {
            $produk->detailProduk = $request->detailProduk;
        }
        if ($produk->stock != $request->stock) {
            $produk->stock = $request->stock;
        }
        if ($produk->hargaProduk != $request->hargaProduk) {
            $produk->hargaProduk = $request->hargaProduk;
        }
        if ($produk->idKategori != $request->idKategori) {
            $produk->idKategori = $request->idKategori;
        }

        if ($request->hasFile('imageAsset')) {
            $file = $request->file('imageAsset');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            if ($produk->imageAsset != $filename) {
                if (Storage::exists($produk->idProduk)) {
                    Storage::delete($produk->idProduk);
                }
                $file->move('storage/images/', $filename);
                $produk->imageAsset = $filename;
            }
        }

        $produk->save();
        return redirect()->route('detailproduk', ['idProduk' => $produk->idProduk]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        if ($produk) {
            $produk->delete();
        }
        return redirect()->back();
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
