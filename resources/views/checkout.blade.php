@extends('layout.master')
@section('title', 'Checkout')
<style>
    /* Add any additional styling specific to the checkout page */

    .container-checkout {
        background: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
    }

    .checkout {
        width: 800px;
        min-height: 400px;
        overflow: hidden;
        border-radius: 5px;
        background: #222;
        display: flex;
        box-shadow: 15px 5px 30px rgba(0, 0, 0, 0.3);
    }

    .checkout-content {
        flex-basis: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        background: #fff;
    }

    .checkout-content img {
        width: 100%;
    }

    .checkout-info {
        flex-basis: 50%;
        background: #F0FEFF;
        font-family: roboto;
        padding: 25px;
        padding-top: 70px;
    }

    .checkout-info table {
        width: 100%;
    }

    .checkout-info td {
        padding-top: 15px;
        font-size: 1rem;
    }

    .checkout-info th {
        padding-top: 20px;
        font-size: 1rem;
    }

    .checkout-button {
        text-align: center;
        margin-top: 20px;
    }

    .checkout-button button {
        width: 300px;
    }
</style>

@section('content')
    <div class="container-checkout">
        <div class="checkout">
            <div class="checkout-content">
                <img src="https://img.freepik.com/free-vector/shopping-payment-online-process-computer-smartphone-tablet_1150-65523.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.2.137370369.1698152034&semt=sph" alt="Checkout Image">
            </div>
            <div class="checkout-info">
                <table>
                    <tr>
                        <td><h2><i class="fa-solid fa-bag-shopping"></i></h2></td>
                        <td><h2>Checkout</h2></td>
                    </tr>

                    <tr>
                        <td><i class="fa-solid fa-shopping-cart"></i></td>
                        <th>Items in Cart :</th>
                        <td>{{ $carts->count() }}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-credit-card"></i></td>
                        <th>Total Amount :</th>
                        <td>Rp {{ number_format($totalPrice, 2) }}</td>
                    </tr>
                    
                    <tr>
                        <td colspan="3">
                            <br>
                            <div class="checkout-button">
                                <button class="btn btn-dark btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#paymentModal">Pay</button>
                            </div>
                            <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="payModalLabel">Payment</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('proses-checkout') }}" method="post">
                                            @csrf
                                            @php
                                                $idCarts = '';
                                                $index = 0;
                                            @endphp
                                            @foreach ($carts as $cart)
                                                @php
                                                    $index++;
                                                    if ($index == $carts->count()) {
                                                        $idCarts = $idCarts . $cart->idCart;
                                                    }
                                                    else {
                                                        $idCarts = $idCarts . $cart->idCart . ',';
                                                    }
                                                @endphp
                                            @endforeach
                                            <input type="text" name="idCarts" id="idCarts" value="{{ $idCarts }}" hidden>
                                            <input type="text" name="idKurir" id="idKurir" value="{{ $idKurir }}" hidden>
                                            <div class="modal-body">
                                                <h3>Transfer Virtual Account: 8{{ str_pad(Auth::user()->noTelepon, 15, '0', STR_PAD_LEFT) }}</h3>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Pay</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@endsection
