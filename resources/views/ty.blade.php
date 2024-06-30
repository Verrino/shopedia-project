@extends('layout.master')
@section('title', 'Profil')
@section('content')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    tr{
        margin: 20px;
    }

    .container-profile {
        background: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh; /* Mengatur tinggi menjadi 100% dari tinggi viewport */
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

    .btn-custom {
        font-weight: bold;
        font-size: 18px;
    }

    .nav-link-custom {
        color: white !important;
        margin: 5px;
        text-decoration: none;
    }

    .btn-dark {
        padding: 10px 20px;
    }
</style>

<script>
    function redirectToHome() {
        var countdown = 10;
        var countdownElement = document.getElementById('countdown');

        var interval = setInterval(function() {
            countdown--;
            countdownElement.textContent = countdown;

            if (countdown <= 0) {
                clearInterval(interval);
                window.location.href = "{{ route('home') }}";
            }
        }, 1000);
    }

    // Memastikan fungsi redirectToHome dipanggil saat halaman dimuat
    window.onload = redirectToHome;
</script>

<div class="container-profile">
    <table>
        <tr>
            <td>
                <center>
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/4c/Emoji_u1f64f.svg" alt="">
                </center>
            </td>
        </tr>
        <tr>
            <td>
                <center>
                    <h2>PEMBAYARAN BERHASIL</h2>
                </center>
            </td>
        </tr>
        <tr>
            <td>
                <center>
                    <h3>Terima Kasih Telah Berbelanja Di Shopedia</h3>
                </center>
            </td>
        </tr>
        <tr>
            <td>
                <center>
                    <button class="btn btn-dark btn-sm btn-custom" type="button">
                        <a class="nav-link nav-link-custom mx-lg-2" aria-current="page" href="{{ route('home') }}">Back To Home.... <span id="countdown">10</span>s</a>
                    </button>
                </center>
            </td>
        </tr>
    </table>
</div>

@endsection
