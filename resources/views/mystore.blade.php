@extends('layout.master')
@section('title', 'My Store')
@section('content')
<style>
    a {
        text-decoration: none;
    }
</style>

    <div class="container">
        <h1 style="margin-top: 80px">My Store</h1>
        <div class="row">
            <div class="col-10"></div>
            <div class="col-2 ml-auto">
                <a href="{{ route('addproduct') }}" class="btn btn-primary">Add Product</a> 
            </div>
        </div>
        <div class="row">
            <div class="col-4">
                <h3>My Products</h3>
            </div>
        </div>
        <div class="row">
            @php
                $productCount = 0;
            @endphp

            @foreach ($products as $product)
                @if ($product->idPengguna == Auth::user()->idPengguna)
                    @php
                        $productCount++;
                    @endphp
                @endif
            @endforeach

            @if ($productCount == 0)
                <center>
                    <h2>Belum ada produk yang dijual</h2>
                </center>
            @endif

            @foreach ($products as $product)
                @if ($product->idPengguna == Auth::user()->idPengguna)
                    <div class="col-10 col-sm-6 col-md-4 col-lg-3">
                        <a href="http://127.0.0.1:8000/produk/{{ $product->idProduk }}" data-category="{{ $product->idKategori }}">
                            <div class="card mb-4">
                                <img src="{{ asset('storage/images/' . $product->imageAsset) }}" alt="{{ $product->namaProduk }}" class="card-img-top">
                                <div class="card-body">
                                    <p class="card-text">{{ $product->namaProduk }}</p>
                                    <h5>Rp. {{ $product->hargaProduk }}</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            @endforeach
        </div>
        
    </div>
@endsection()
