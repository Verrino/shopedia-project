@extends('layout.master')
@section('title', 'Detail Produk')
@section('content')

<form action="{{ route('addToCart') }}" method="post">
@csrf
<input type="hidden" name="product_id" value="{{ $produk->idProduk }}" />
<div class="container text-center">
    <div class="row align-items-center">
      <div class="col">
        <img src="{{ asset('storage/images/' . $produk->imageAsset) }}" width="450pt" height="450pt" style="margin: 200px 0px 150px 100px">
      </div>
      <div class="col" style="padding-top: 100px">
        <h1 style=" padding-left: 100px;text-align: start">{{$produk->namaProduk}}</h1>
        <p style="text-align: justify ; padding: 10px 100px 10px 100px">{{$produk->detailProduk}}</p>
        <input type="hidden" name="idProduk" id="idProduk" value="{{$produk->idProduk}}">
        <button type="submit" class="btn btn-success">Add To Cart</button>
      </div>
    </div>
  </div>
</form>

@endsection
