@extends('layout.master')
@section('title', $penjual->namaPengguna . " - " . $produk->namaProduk)

<style>
  .container {
      display: flex;
      justify-content: center;
      height: 100%;
      width: 100%;
      margin-top: 100px;
  }
</style>

@section('content')
  <div class="container">
    <div class="row">
      <div class="col">
          <img src="{{ asset('storage/images/' . $produk->imageAsset) }}" width="450pt" height="450pt" style="margin: 50px 0px 150px 100px">
        
      </div>
      

      <div class="col">
        <div class="row">
          <div class="col-md-10"></div>
          @if (Auth::user())
            @if (Auth::user()->idPengguna == $penjual->idPengguna)
            <div class="col-md-1">
              <form method="GET" action="{{ route('edit-produk', ['idProduk' => $produk->idProduk]) }}">
                @csrf
                <button type="submit" style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer;">Edit</button>
            </form>   
            </div>
            <div class="col-md-1">
              <form method="POST" action="{{ route('proses-deleteproduct', ['produk' => $produk]) }}" onsubmit="return confirm('Apakah anda yakin ingin membatalkan penjualan produk ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" style="background: none; border: none; color: blue; text-decoration: underline; cursor: pointer;">Batalkan</button>
              </form>     
            </div>      
            @endif
          @endif
        </div>
        <h1 style="text-align: start mt-3">{{$produk->namaProduk}}</h1>
        <h4>Rp. {{ number_format($produk->hargaProduk, 0, ',', '.') }}</h4>
        <p>Stock: {{ $produk->stock }}</p>
        <div class="card mb-4 mt-4" style="background: linear-gradient(white, pink)">
          <div class="card-body">
            <div class="row">
              <div class="col-md-12 text-left">
                <h4 class="card-title" >{{ $penjual->namaPengguna }}</h4>
                <p class="card-text" >
                <strong>Aktif dari:</strong> {{ $penjual->updated_at->format('d M Y') }}
                  <br>

                  <strong>Alamat:</strong> {{ $penjual->alamatPengguna }}
                </p>
              </div>
            </div>
          </div>
        </div>
      
        <h4>Detail Produk</h4>
        <p style="text-align: justify ; padding: 0px 0px 10px 0px">{{$produk->detailProduk}}</p>
        @if ($produk->stock == 0)
          <button type="button" class="btn btn-success" disabled>Habis</button>
        @else
        <form action="{{ route('addToCart') }}" method="post">
          @csrf
          <input type="hidden" name="idProduk" id="idProduk" value="{{$produk->idProduk}}">
          <button type="submit" class="btn btn-success">Add To Cart</button>
        </form>
        @endif
      </div>
    </div>
  </div>
@endsection()
