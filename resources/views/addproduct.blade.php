@extends('layout.master')
@section('title', 'Add Product')

<style>
    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    
    .form-container {
      width: 50%;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      background-color: #f9f9f9;
    }
  </style>

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12 border rounded">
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
    </div>
</div>
@endsection