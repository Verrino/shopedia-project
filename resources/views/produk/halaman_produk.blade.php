@extends('layout.master')
@section('title', 'Halaman Produk')

<style>
  .produk {
    text-decoration: none;
    color: #333; /* Set a base text color */
    transition: transform 0.2s ease-in-out, color 0.2s ease-in-out;
  }

  .produk:hover {
    transform: scale(1.02);
    color: #007bff; /* Change color on hover for better feedback */
  }

  .produk .card-body {
    padding: 1rem;
  }

  .produk .card-title {
    margin-bottom: 0.5rem;
    font-weight: bold; /* Add slight boldness for emphasis */
  }

  .produk .card-text {
    color: #6c757d; /* Subdued text color for price */
  }

  .hidden {
    display: none;
  }
</style>

@section('content')

<div class="container" style="margin-top: 100px">
  <div class="row mb-3">
    <div class="col-md-4">
      <label for="kategoriSelect" class="form-label">Filter by Category</label>
      <select id="kategoriSelect" class="form-select" aria-label="Filter by Category" onchange="filterProducts()">
        <option value="0">Semua Kategori</option>
        @foreach ($kategori as $category)
          <option value="{{ $category->idKategori }}">{{ $category->namaKategori }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach ($produk as $item)
      <a class="produk col text-decoration-none" href="http://127.0.0.1:8000/produk/{{$item->idProduk}}" data-category="{{ $item->idKategori }}">
        <div class="card h-100 shadow-sm"> <img src="{{ asset('storage/images/' . $item->imageAsset) }}" alt="{{ $item->namaProduk }}" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">{{ $item->namaProduk }}</h5>
            <p class="card-text">Rp. {{ number_format($item->hargaProduk, 0, ',', '.') }}</p>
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
    if (selectedCategory === '0' || category === selectedCategory) {
      produk.classList.remove('hidden');
    } else {
      produk.classList.add('hidden');
    }
  });
}
</script>
@endsection