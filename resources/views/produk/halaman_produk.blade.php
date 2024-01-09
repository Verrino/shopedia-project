@extends('layout.master')
@section('title' , 'Halaman Produk')

<style>
    .produk {
        text-decoration: none;
    }

    .hidden {
        display: none;
    }
</style>
@section('content')

<div class="container" style="padding-top: 100pt">
    <div class="row">
    </div>
    <div class="row">
        <div class="col-4">
            <select id="kategoriSelect" class="form-select" onchange="filterProducts()">
                <option selected value="0">Semua Barang</option>
                @foreach ($kategori as $category)
                <option value="{{$category->idKategori}}">{{$category->namaKategori}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="row" style="padding-top: 20pt">
        @foreach ($produk as $item)
        <a class="produk col-10 col-sm-6 col-md-4 col-lg-3" href="http://127.0.0.1:8000/produk/{{$item->idProduk}}" data-category="{{ $item->idKategori }}">
            <div class="card mb-4">
                <img src="{{ asset('storage/images/' . $item->imageAsset) }}" alt="{{ $item->namaProduk }}" class="card-img-top">
                <div class="card-body">
                    <p class="card-text">{{ $item->namaProduk }}</p>
                    <h5>Rp. {{ $item->hargaProduk }}</h5>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>

<script>

    function filterProducts() {
        const categorySelect = document.getElementById('kategoriSelect');
        const selectedCategory = categorySelect.value;
        const produks = document.querySelectorAll('.produk');

        produks.forEach(produk => {
          const category = produk.getAttribute('data-category');
            const id = produk.getAttribute('data-id');
            const index = produk.getAttribute('data-index');

          if (selectedCategory === '0' || category === selectedCategory) {
            produk.classList.remove('hidden');
            
          }
          else {
            produk.classList.add('hidden');
            
          }
        });
    }
</script>
@endsection()
