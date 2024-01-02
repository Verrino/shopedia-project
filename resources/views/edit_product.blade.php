@extends('layout.master')
@section('title', 'Edit Product')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-4"></div>
        <div class="col-4 border rounded pb-3 pt-3 mt-5">
            <form action="{{ route('proses-editproduct', ['idProduk' => $produk->idProduk]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
                <label for="namaProduk">Nama Produk</label>
                <input type="text" name="namaProduk" id="namaProduk" class="form-control" value="{{$produk->namaProduk}}">
                <label for="detailProduk">Detail Produk</label>
                <input type="text" name="detailProduk" id="detailProduk" class="form-control" value="{{$produk->detailProduk}}">
                <label for="idKategori">Select Product Category:</label>
                <select name="idKategori" id="idKategori" class="form-control">
                    @foreach ($categories as $category)
                        @if ($category->idKategori == $produk->idKategori)
                        <option value="{{ $category->idKategori }}" selected>{{ $category->namaKategori }}</option>
                        @else
                        <option value="{{ $category->idKategori }}">{{ $category->namaKategori }}</option>
                        @endif
                    @endforeach
                </select>
                <label for="hargaProduk">Harga Produk</label>
                <input type="text" name="hargaProduk" id="hargaProduk" class="form-control" value="{{$produk->hargaProduk}}">
                <label for="stock">Stok Produk</label>
                <input type="text" name="stock" id="stock" class="form-control" value="{{$produk->stock}}">
                <label for="imageAsset">Gambar Produk</label><br>
                <img src="{{asset('/storage/images/' . $produk->imageAsset)}}" alt="current-image" class="w-100">
                <input type="file" name="imageAsset" id="imageAsset" class="form-control">
                <button type="submit" class="btn btn-primary mt-3">Submit</button>
            </form>
        </div>
        <div class="col-4"></div>
    </div>
</div>
@endsection