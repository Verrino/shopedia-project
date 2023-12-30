@extends('layout.master')
@section('title', 'Detail Produk')
@section('content')

<form action="">
@csrf
<div class="container">
    <div class="row align-items-center">
      <div class="col">
        <img src="{{ asset('storage/images/' . $produk->imageAsset) }}" width="450pt" height="450pt" style="margin: 200px 0px 150px 100px">
      </div>
      <div class="col" style="padding-top: 100px">
        <h1 style=" padding-left: 100px;text-align: start">{{$produk->namaProduk}}</h1>
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12 text-left">
                <h4 class="card-title">{{ $penjual->namaPengguna }}</h4>
                <p class="card-text">
                  <strong>Alamat:</strong> {{ $penjual->alamatPengguna }}
                  <br>
                  <strong>Berjualan dari:</strong> {{ $penjual->updated_at->format('d M Y') }}
                </p>
              </div>
            </div>
          </div>
        </div>
      
        <p style="text-align: justify ; padding: 10px 100px 10px 100px">{{$produk->detailProduk}}</p>
        <button type="submit" class="btn btn-success">Add To Cart</button>
      </div>
    </div>
  </div>
</form>


@endsection()
