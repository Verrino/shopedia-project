@extends('layout.master')
@section('title', 'History')

<style>

    table {
        border: 1px solid black;
        width: 100%;
    }

    td, th {
        padding: 8px;
    }

    img {
        max-width: 300px;
        max-height: 300px;
    }
</style>

@section('content')
<div class="container">
    <h4 style="margin-top: 100px">Order History</h4>
    <table>
        <thead>
            <tr style="border: 1px solid black">
                <th>
                    ID Penjualan
                </th>
                <th>
                    Tanggal Pembelian
                </th>
                <th>
                    Foto Produk
                </th>
                <th>
                    Nama Produk
                </th>
                <th>
                    Kurir
                </th>
                <th>
                    Jumlah
                </th>
                <th>
                    Total Harga
                </th>
            </tr>
        </thead>
        <tbody>
            @for ($i = 0; $i < count($allPenjualan); $i++)
                <tr>
                    <td>{{$allPenjualan[$i]->idPenjualan}}</td>
                    <td>{{$allPenjualan[$i]->created_at}}</td>
                    <td><img src="{{ asset('storage/images/' . $produks[$i]->imageAsset) }}" alt="{{  $produks[$i]->namaProduk }}" class="card-img-top"></td>
                    <td>{{$produks[$i]->namaProduk}}</td>
                    <td>{{$kurirs[$i]->namaKurir}}</td>
                    <td>{{$allPenjualan[$i]->jumlah}}</td>
                    <td>Rp. {{ number_format($allPenjualan[$i]->totalHarga, 0, ',', '.') }}</td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
@endsection