<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    <title>Checkout</title>
</head>
<body>
<div class="mb-3">
  <label for="formFile" class="form-label">Checkout</label>
</div>
<hr>
<div class="mb-3">
  <label for="formFileMultiple" class="form-label">Multiple files input example</label>
  <input class="form-control" type="file" id="formFileMultiple" multiple>
</div>
<hr>
<div class="mb-3">
  <label for="formFileDisabled" class="form-label">Opsi Pengiriman</label>
  <select class="form-select" aria-label="Default select example">
  <option selected>Pilih Tipe Pengiriman</option>
  <option value="1">JNE</option>
  <option value="2">Si Cepat</option>
  <option value="3">...</option>
</select>
</div>
<div>
  <label for="formFileLg" class="form-label">Pesan</label>
  <input class="form-control form-control-lg" id="formFileLg" type="text" placeholder="Masukkan pesan anda ...">
</div>
<div class="mb-3">
  <label for="formFileSm" class="form-label">Total Pesanan anda:</label>
  <input class="form-control form-control-sm" id="formFileSm" type="file">
</div>
</body>
</html>