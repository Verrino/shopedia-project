@extends('layout.master')
@section('title' , 'Register Seller')

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-4"></div>
            <div class="col-4 border rounded pb-3 pt-3 mt-5">
                <form action="{{ route('proses-register-seller') }}" method="POST">
                    @csrf
                    <h3 class="text-center">Register Seller</h3>

                    <label for="fotoKtp">Foto KTP</label>
                    <input type="file" name="fotoKtp" id="fotoKtp" class="form-control" onchange="toggleSubmitButton()">
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="cekSeller" id="cekSeller" class="form-check-input" onchange="toggleSubmitButton()">
                        <label for="cekSeller" class="form-check-label">Anda yakin ingin menjadi Penjual?</label>
                    </div>
                    <button type="submit" class="btn btn-primary" id="submitButton" disabled>Submit</button>

                    <script>
                        function toggleSubmitButton() {
                            var checkbox = document.getElementById('cekSeller');
                            var submitButton = document.getElementById('submitButton');
                    
                            if (document.getElementById('fotoKtp').files[0]) {
                                submitButton.disabled = !checkbox.checked;
                            }
                        }
                    </script>
                </form>
            </div>
            <div class="col-4"></div>
        </div>
    </div>
@endsection