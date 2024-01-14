@extends('layout.master')
@section('title' , 'Halaman Sign Up')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-4"></div>
            <div class="col-4 border rounded pb-3 pt-3 mt-5">
                <form action="{{ route('proses-signup') }}" method="post">
                    @csrf
                    <h3 class="text-center">Register</h3>
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <li>{{ $errors->first() }}</li>
                    </div>
                    @endif
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" name="emailPengguna" id="email" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" >
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                        <input type="password" name="confirmPassword" id="confirmPassword" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="namaPengguna" class="form-label">Nama Lengkap</label>
                        <input type="text" name="namaPengguna" id="namaPengguna" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamatPengguna" class="form-label">Alamat</label>
                        <input type="text" name="alamatPengguna" id="alamatPengguna" class="form-control">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenisKelamin" id="jenisKelamin" class="form-select">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="cekRobot" id="cekRobot" class="form-check-input" onchange="toggleSubmitButton()">
                        <label for="cekRobot" class="form-check-label">Saya bukan robot</label>
                    </div>
                    <button type="submit" class="btn btn-primary" id="submitButton" disabled>Submit</button>
                </form>
            </div>
            <script>
                function toggleSubmitButton() {
                    var checkbox = document.getElementById('cekRobot');
                    var submitButton = document.getElementById('submitButton');
            
                    submitButton.disabled = !checkbox.checked;
                }
            </script>
            <div class="col-4"></div>
        </div>
    </div>
@endsection