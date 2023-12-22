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
                    <tr>
                        <td>Smartphone</td>
                        <td><img src="https://img.freepik.com/free-photo/phone-screen-with-abstract-marble-aesthetic_53876-145553.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="" class="img-keranjang"></td>
                        <td>Rp 3.999.999</td>
                        <td>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-minus"></i></button>
                            <span class="mx-2">1</span>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-plus"></i></button>
                        </td>
                        <td>Rp 3.999.999</td>
                        <th scope="row"><a href=""><i class="fa-solid fa-trash-can"></i></a></th>
                    </tr>
                    <tr>
                        <td>Laptop</td>
                        <td><img src="https://img.freepik.com/premium-psd/laptop-screen-mockup-psd-desk-retro-home-office-zone_53876-109298.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="" class="img-keranjang"></td>
                        <td>Rp 11.999.999</td>
                        <td>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-minus"></i></button>
                            <span class="mx-2">1</span>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-plus"></i></button>
                        </td>
                        <td>Rp 11.999.999</td>
                        <th scope="row"><a href=""><i class="fa-solid fa-trash-can"></i></a></th>
                    </tr>
                    <tr>
                        <td>Bebek</td>
                        <td><img src="https://img.freepik.com/free-photo/closeup-rubber-duck_53876-32073.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="" class="img-keranjang"></td>
                        <td>Rp 999.999</td>
                        <td>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-minus"></i></button>
                            <span class="mx-2">1</span>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-plus"></i></button>
                        </td>
                        <td>Rp 999.999</td>
                        <th scope="row"><a href=""><i class="fa-solid fa-trash-can"></i></a></th>
                    </tr>
                    <tr>
                        <td>Bebek</td>
                        <td><img src="https://img.freepik.com/free-photo/closeup-rubber-duck_53876-32073.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="" class="img-keranjang"></td>
                        <td>Rp 999.999</td>
                        <td>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-minus"></i></button>
                            <span class="mx-2">1</span>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-plus"></i></button>
                        </td>
                        <td>Rp 999.999</td>
                        <th scope="row"><a href=""><i class="fa-solid fa-trash-can"></i></a></th>
                    </tr>
                    <tr>
                        <td>Bebek</td>
                        <td><img src="https://img.freepik.com/free-photo/closeup-rubber-duck_53876-32073.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="" class="img-keranjang"></td>
                        <td>Rp 999.999</td>
                        <td>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-minus"></i></button>
                            <span class="mx-2">1</span>
                            <button class="btn btn-dark btn-sm"><i class="fas fa-plus"></i></button>
                        </td>
                        <td>Rp 999.999</td>
                        <th scope="row"><a href=""><i class="fa-solid fa-trash-can"></i></a></th>
                    </tr>
                </tbody>
            </table>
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
                        <td>Rp 20.000.000</td>
                        <td>
                            <div class="btn-checkout">
                                <button class="btn btn-dark btn-sm">Checkout</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection()
