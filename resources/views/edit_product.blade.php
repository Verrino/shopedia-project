@extends('layout.master')
@section('title', 'Edit Product')

<style>
  .container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin-top: 5%;
    padding-bottom: 3%;
  }
  
  .form-container {
    width: 70%;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #f9f9f9;
  }
</style>

@section('content')
<div class="container">
  <div class="form-container">
    <form action="{{ route('proses-editproduct', ['idProduk' => $produk->idProduk]) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @foreach($errors->all() as $error)
        <div class="alert alert-danger">{{ $error }}</div>
      @endforeach
      <div class="mb-3">
        <label for="namaProduk" class="form-label">Nama Produk</label>
        <input type="text" name="namaProduk" id="namaProduk" class="form-control" value="{{$produk->namaProduk}}">
      </div>
      <div class="mb-3">
        <label for="detailProduk" class="form-label">Detail Produk</label>
        <textarea name="detailProduk" id="detailProduk" class="form-control" rows="10">{{$produk->detailProduk}}</textarea>
      </div>
      <div class="mb-3">
        <label for="idKategori" class="form-label">Select Product Category:</label>
        <select name="idKategori" id="idKategori" class="form-control">
          @foreach ($categories as $category)
            <option value="{{ $category->idKategori }}" {{ $category->idKategori == $produk->idKategori ? 'selected' : '' }}>{{ $category->namaKategori }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label for="hargaProduk" class="form-label">Harga Produk</label>
        <input type="text" name="hargaProduk" id="hargaProduk" class="form-control" value="{{$produk->hargaProduk}}">
      </div>
      <div class="mb-3">
        <label for="stock" class="form-label">Stok Produk</label>
        <input type="text" name="stock" id="stock" class="form-control" value="{{$produk->stock}}">
      </div>
      <div class="mb-3">
        <label for="imageAsset" class="form-label">Gambar Produk</label><br>
        <img src="{{asset('/storage/images/' . $produk->imageAsset)}}" alt="current-image" width="320px" height="200px" class="mb-3">
        <input type="file" name="imageAsset" id="imageAsset" class="form-control">
      </div>
      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</div>
@endsection
