@extends('layout.master')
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
    var updateButtons = document.querySelectorAll('.update-quantity');

    updateButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var row = this.closest('tr');
            var quantityElement = row.querySelector('.quantity');
            var currentQuantity = parseInt(quantityElement.innerText) || 1;

            if (this.classList.contains('btn-minus') && currentQuantity > 1) {
                currentQuantity--;
            } else if (this.classList.contains('btn-plus')) {
                currentQuantity++;
            }

            quantityElement.innerText = currentQuantity;

            var price = parseFloat(row.querySelector('.subtotal').dataset.price) || 0;
            var subtotal = price * currentQuantity;

            row.querySelector('.subtotal').innerText = 'Rp ' + subtotal.toFixed(2);

            updateTotalPrice();
        });
    });

    function updateTotalPrice() {
        var total = 0;
        var subtotalElements = document.querySelectorAll('.subtotal');

        subtotalElements.forEach(function (subtotalElement) {
            var subtotalValue = parseFloat(subtotalElement.innerText.replace('Rp ', '').replace(',', '')) || 0;
            console.log('Subtotal Value:', subtotalValue);
            total += subtotalValue;
        });

        console.log('Total Before Formatting:', total);

        // Format the total as Indonesian Rupiah with commas
        var formattedTotal = 'Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 2 });

        console.log('Formatted Total:', formattedTotal);

        document.getElementById('totalPrice').innerText = formattedTotal;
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
                        <th scope="col">Jumlah</th>
                        <th scope="col">Subtotal</th>
                        <th scope="col">Hapus</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @foreach ($carts as $cart)
                        <tr>
                            <td>{{ $cart->namaProduk }}</td>
                            <td><img src="{{ asset($cart->gambar) }}" alt="Gambar Produk" style="width: 100px;"></td>
                            <td>Rp {{ number_format($cart->hargaProduk, 2) }}</td>

                            <td>
                                <button class="btn btn-dark btn-sm update-quantity btn-minus"><i class="fas fa-minus"></i></button>
                                <span class="mx-2 quantity">{{ $cart->jumlah }}</span>
                                <button class="btn btn-dark btn-sm update-quantity btn-plus"><i class="fas fa-plus"></i></button>
                            </td>

                            <td class="subtotal" data-price="{{ $cart->hargaProduk }}">Rp {{ number_format($cart->subtotal, 2) }}</td>
                            
                            <td>
                                <form action="{{ route('cart.destroy', ['cart' => $cart->idCart]) }}" method="POST">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="fa-solid fa-trash-can"></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row">
        <div class="column">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" colspan="2">Kurir</th>
                        <td>
                            <select name="kurir" id="kurir" style="width: 50vh;">
                                <option value="volvo">SiCepat</option>
                                <option value="saab">JNE</option>
                                <option value="mercedes">JNT</option>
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
                <thead>
                    <tr>
                        <th scope="col" colspan="2">Total Keranjang Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold">Total Harga</td>
                        <td id="totalPrice">Rp {{ number_format($carts->sum('subtotal'), 2) }}</td>
                        <td>
                            <div class="btn-checkout">
                                <a href="{{ route('checkout') }}" class="btn btn-dark btn-sm">Checkout</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection
