@extends('layout.layout_cart')
@section('title', 'Detail Produk')
<style>

    .form-control {
        width: 350px;
    }

    .img-categori {
        width: 50px;
    }

    .img-categori:hover {
        transform: scale(1.2);
    }

    .row-container {
        background-color: #fff;
        margin: 0px;
    }

    .card:hover {
        border: 2px solid #2d2d2d;
    }

    .row-product {
        background-color: #fff;
        margin: 0;
        padding: 5px;
        padding-top: 100px;
    }

    .img-keranjang {
        width: 70px;
    }

    
</style>

@section('content')

<script>
   document.addEventListener('DOMContentLoaded', function () {
    var updateTombol = document.querySelectorAll('.update-quantity');

    updateTombol.forEach(function (button) {
        button.addEventListener('click', function () {
            var row = this.closest('tr');
            var jumlahElemen = row.querySelector('.quantity');
            var jumlahSekarang = parseInt(jumlahElemen.innerText) || 1;

            if (this.classList.contains('btn-minus') && jumlahSekarang > 1) {
                jumlahSekarang--;
            } else if (this.classList.contains('btn-plus'))) {
                jumlahSekarang++;
            }

            jumlahElemen.innerText = jumlahSekarang;

            var price = parseFloat(row.querySelector('.subtotal').dataset.price) || 0;
            var subtotal = price * jumlahSekarang;

            row.querySelector('.subtotal').innerText = 'Rp ' + subtotal.toFixed(2);

            updateTotalPrice(jumlahSekarang);
        });
    });

    function updateTotalPrice(jumlahTotal) {
        var total = 0;
        var subtotalElements = document.querySelectorAll('.subtotal');

        subtotalElements.forEach(function (subtotalElement) {
            var nilaiSubtotal = parseFloat(subtotalElement.innerText.replace(/[^\d.-]/g, '')) || 0;
            console.log('Subtotal Value:', nilaiSubtotal);
            total += nilaiSubtotal;
        });

        console.log('Total Before Formatting:', total);

        var formatTotal = 'Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 2 });

        console.log('Formatted Total:', formatTotal);

        document.getElementById('totalPrice').innerText = formatTotal;

        document.getElementById('inputTotalHarga').value = total;

        document.getElementById('inputJumlah').value = jumlahTotal;

        // window.location.href = "{{ route('checkout') }}?idCart={{ implode(',', $carts->pluck('idCart')->toArray()) }}&totalPrice=" + total ;
    }
});
</script>


<div class="container">
    <div class="row row-product">
        <div class="column">
            <table class="table">
                <thead class="info-table">
                    <tr>
                        <th scope="col">Produk</th>
                        <th scope="col">Gambar</th>
                        <th scope="col">Harga</th>
                        <th></th>
                        <th scope="col">Jumlah</th>
                        <th></th>
                        <th scope="col">Subtotal</th>
                        <th scope="col">Hapus</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @for ($i = 0; $i < count($carts); $i++)
                    <tr>
                        <td>{{ $carts[$i]->namaProduk }}</td>
                        <td><img src="{{ asset('storage/images/' . $carts[$i]->gambar) }}" alt="Gambar Produk" style="width: 100px;"></td>
                        <td>Rp {{ number_format($carts[$i]->hargaProduk, 2) }}</td>
                        
                        <td>
                            <form style="margin-top: 20px" action="{{ route('cart.sub', ['idCart' => $carts[$i]->idCart]) }}" method="post">
                                @csrf
                                <button class="btn btn-danger btn-sm btn-minus" type="submit"><i class="fas fa-minus"></i></button>
                            </form>
                        </td>
                        
                        <td class="text-left" style="padding-left: 20px">
                            <span class="mx-2 quantity">{{ $carts[$i]->jumlah }}</span>
                            </td>
                            
                            <td >
                                <form style="margin-top: 20px" action="{{ route('cart.add', ['idCart' => $carts[$i]->idCart, 'stock' => $produks[$i]->stock]) }}" method="post">
                                    @csrf
                                    <button class="btn btn-success btn-sm btn-plus" ><i class="fas fa-plus"></i></button>
                                </form>
                            </td>
                            
                            <td class="subtotal" data-price="{{ $carts[$i]->hargaProduk }}">Rp {{ number_format($carts[$i]->subtotal, 2) }}</td>
                            
                            <td>
                                <form style="margin-top: 20px; margin-left: 10px" action="{{ route('cart.destroy', ['cart' => $carts[$i]->idCart]) }}" method="POST">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="fa-solid fa-trash-can"></button>
                                </form>
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
                @if (count($carts) == 0)
                    <h1>Keranjang Belanja kosong</h1>
                @endif
            </div>
    </div>
</div>

    
<form action="{{route('checkout')}}" method="POST">
    @csrf
    <div class="row">
        <div class="column">
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col" colspan="2">Kurir</th>
                    <td>
                        <select class="form-select" name="idKurir" id="idKurir"  style="width: 50vh; height: 4vh;" >
                            @foreach ($kurirs as $kurir)
                                <option value="{{ $kurir->idKurir }}">{{ $kurir->namaKurir }}</option>
                            @endforeach
                        </select>    
                    </td>
                </tr>
            </thead>
        </table>
    </div>
</div>
<div class="row">
    <div class="column">
        <table class="table">
            
            <tbody>
                <tr>
                    <td class="fw-bold">Total Harga</td>
                    <td id="totalPrice">Rp {{ number_format($carts->sum('subtotal'), 2) }}</td>
                    <td>
                        <div class="btn-checkout">
                            <input type="text" id="inputIdCart" name="inputIdCart" hidden value="{{ implode(',', $carts->pluck('idCart')->toArray()) }}">
                            <input type="text" name="inputJumlah" id="inputJumlah" hidden>
                            <button type="submit" class="btn btn-success btn-sm" @if ($carts->count() == 0) disabled @endif>Checkout</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</form>


@endsection