@extends('layout.master')
@section('title', 'Profil')
<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.container-profile {
    background: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
    width: 100%;
}

.profile {
    width: 800px;
    min-height: 400px;
    overflow: hidden;
    border-radius: 5px;
    background: #222;
    display: flex;
    box-shadow: 15px 5px 30px rgba(0, 0, 0, 0.3);
}

.content {
    flex-basis: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    background: #fff;
}

.content img {
    width: 100%;
}

.profile-info {
    flex-basis: 50%;
    background: #F0FEFF;
    font-family: roboto;
    padding: 25px;
}


.profile-info td {
    padding-top: 15px;
    font-size: 1rem;
}

.profile-info th {
    padding-top: 20px;
    font-size: 1rem;
}

</style>
@section('content')
    <div class="container-profile">
        <div class="profile">
            <div class="content">
                <img src="https://img.freepik.com/free-vector/shopping-payment-online-process-computer-smartphone-tablet_1150-65523.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.2.137370369.1698152034&semt=sph" alt="">
            </div>
            <div class="profile-info">
                <table>
                    <tr>
                        <td><h2><i class="fa-solid fa-circle-user"></i></h2></td>
                        <td><h2>Profile</h2></td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-user"></i></td>
                        <th>Nama</th>
                        <th>:</th>
                        <td>{{$pengguna->namaPengguna}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-envelope"></i></td>
                        <th>Email</th>
                        <th>:</th>
                        <td>{{$pengguna->emailPengguna}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-home"></i></td>
                        <th>Alamat</th>
                        <th>:</th>
                        <td>{{$pengguna->alamatPengguna}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-address-book"></i></td>
                        <th>No. Telepon</th>
                        <th>:</th>
                        <td>{{$pengguna->noTelepon}}</td>
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-university"></i></td>
                        <th>No. Rekening</th>
                        <th>:</th>
                        <td>{{$pengguna->noRekening == null ? 'Belum ada rekening' : $pengguna->noRekening}}</td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <br>
                            <form action="{{ route('edit-profile') }}" method="get">
                                <button class="btn btn-dark btn-sm" style="width:300px;">Edit Profile</button>
                            </form>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

@endsection()
