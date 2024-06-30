@extends('layout.master')
@section('title', 'Edit Profile')

<style>
  .container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
  }
  
  .form-container {
    width: 50%;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #f9f9f9;
  }
</style>

@section('content')
<div class="container">
  <div class="form-container">
    <form action="{{ route('proses-editprofile') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @foreach($errors->all() as $error)
        <div class="alert alert-danger">{{ $error }}</div>
      @endforeach

      <div class="mb-3">
        <label for="emailPengguna" class="form-label">Email Pengguna</label>
        <input type="text" name="emailPengguna" id="emailPengguna" class="form-control" value="{{$pengguna->emailPengguna}}">
      </div>
      <div class="mb-3">
        <label for="namaPengguna" class="form-label">Nama Pengguna</label>
        <input type="text" name="namaPengguna" id="namaPengguna" class="form-control" value="{{$pengguna->namaPengguna}}">
      </div>
      <div class="mb-3">
        <label for="alamatPengguna" class="form-label">Alamat Pengguna</label>
        <input type="text" name="alamatPengguna" id="alamatPengguna" class="form-control" value="{{$pengguna->alamatPengguna}}">
      </div>
      <div class="mb-3">
        <label for="noTelepon" class="form-label">Nomor Telepon</label>
        <input type="text" name="noTelepon" id="noTelepon" class="form-control" value="{{$pengguna->noTelepon}}">
      </div>
      <div class="mb-3">
        <label for="noRekening" class="form-label">Nomor Rekening (opsional)</label>
        <input type="text" name="noRekening" id="noRekening" class="form-control" value="{{$pengguna->noRekening}}">
      </div>

      <input type="text" name="idPengguna" id="idPengguna" value="{{$pengguna->idPengguna}}" hidden>

      <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</div>
@endsection
