@extends('layout.master')
@section('title' , 'Halaman Produk')

@section('content')
<style>
    .produk{
        display: block;
    }
</style>
<script>
    function filterProducts() {
        const categorySelect = document.getElementById('idKategori');
        const selectedCategory = categorySelect.value;
        const produks = document.querySelectorAll('.produk');

        produks.forEach(produk => {
          const produkKategori = produk.getAttribute('value');
          if (selectedCategory === '0' || selectedCategory == produkKategori) {
            produk.style.display = 'none';
          } else if(selectedCategory == '1'){
            produk.style.display == 'none';
          }
        });
      }
      document.getElementById('idKategori').addEventListener('change', filterProducts);
      
</script>

<div class="container" style="padding-top: 100pt">
    <div class="row">
    </div>
    <div class="row">
        <div class="col-4">
            
            <select id="idKategori" class="form-select" >
                <option selected value="0">Semua Barang</option>
                @foreach ($kategori as $category)
                <option value="{{$category->idKategori}}">{{$category->namaKategori}}</option>
                @endforeach
              </select>
              
              

        </div>
    </div>
    <div class="row" style="padding-top: 20pt">
        
        @foreach ($produk as $item)
        <div class="col-10 col-sm-6 col-md-4 col-lg-3">
            <a class="produk" href="http://127.0.0.1:8000/produk/{{ $item->idProduk }}">
                <div class="card mb-4">
                    <img src="{{ asset('storage/images/' . $item->imageAsset) }}" alt="{{ $item->namaProduk }}" class="card-img-top">
                    <div class="card-body">
                        <p class="card-text">{{ $item->namaProduk }}</p>
                        <h5>Rp. {{ $item->hargaProduk }}</h5>
                    </div>
                </div>
            </a>
        </div>
        @endforeach

    </div>
    
</div>
@endsection()
