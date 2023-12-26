@extends('layout.master')
@section('title', 'Add Product')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-4"></div>
        <div class="col-4 border rounded pb-3 pt-3 mt-5">
            <form action="{{ route('proses-addproduct') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
                <label for="namaProduk">Nama Produk</label>
                <input type="text" name="namaProduk" id="namaProduk" class="form-control">
                <label for="detailProduk">Detail Produk</label>
                <input type="text" name="detailProduk" id="detailProduk" class="form-control">
                <label for="idKategori">Select Product Category:</label>
                <select name="idKategori" id="idKategori" class="form-control">
                    @foreach ($categories as $category)
                        <option value="{{ $category->idKategori }}">{{ $category->namaKategori }}</option>
                    @endforeach
                </select>
                <label for="hargaProduk">Harga Produk</label>
                <input type="text" name="hargaProduk" id="hargaProduk" class="form-control">
                <label for="stock">Stok Produk</label>
                <input type="text" name="stock" id="stock" class="form-control">
                <label for="imageAsset">Gambar Produk</label>
                <input type="file" name="imageAsset" id="imageAsset" class="form-control">
                <button type="submit" class="btn btn-primary mt-3">Submit</button>
            </form>
        </div>
        <div class="col-4"></div>
    </div>
</div>
@endsection