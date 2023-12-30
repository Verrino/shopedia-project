@extends('layout.master')
@section('title', 'Checkout')
<style>
    /* Add any additional styling specific to the checkout page */

    .container-checkout {
        background: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 130px;
        padding-bottom: 70px;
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
                    <!-- Add checkout information based on your requirements -->
                    <tr>
                        <td><i class="fa-solid fa-shopping-cart"></i></td>
                        <th>Items in Cart:</th>
                        <td><!-- Add dynamic content here --></td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-credit-card"></i></td>
                        <th>Total Amount:</th>
                        <td><!-- Add dynamic content here --></td>
                    </tr>
                    <!-- Add more checkout details as needed -->
                    <tr>
                        <td colspan="3">
                            <br>
                            <div class="checkout-button">
                                <button class="btn btn-dark btn-sm">Pay</button>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@endsection
