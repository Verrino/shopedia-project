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
                                <button class="btn btn-dark btn-sm"><i class="fas fa-minus"></i></button>
                                <span class="mx-2">1</span>
                                <button class="btn btn-dark btn-sm"><i class="fas fa-plus"></i></button>
                            </td>

                            <td>Rp {{ number_format($cart->subtotal, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', ['cart' => $cart->id])}}" method="POST">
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
                        <td>Rp {{ number_format($carts->sum('subtotal'), 2) }}</td>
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
