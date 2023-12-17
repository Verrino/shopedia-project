<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-4"></div>
            <div class="col-4 border rounded pb-3 pt-3 mt-5">
                <form action="{{ route('proses-signup') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" name="emailPengguna" id="email" class="form-control" aria-describedby="emailHelp">
                        <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="passwordPengguna" id="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="cpassword" class="form-label">Konfirmasi Password</label>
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
                        <input type="checkbox" name="cekRobot" id="cekRobot" class="form-check-input">
                        <label for="cekRobot" class="form-check-label">Saya bukan robot</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
            <div class="col-4"></div>
        </div>
    </div>
</body>
</html>