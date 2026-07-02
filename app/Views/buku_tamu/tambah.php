<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<h3 class="fw-bold mb-3">Tambah Data Tamu</h3>

<?php if (session()->getFlashdata('error')) : ?>
<div class="alert alert-danger">
    <?= session()->getFlashdata('error'); ?>
</div>
<?php endif; ?>

<form action="/simpan" method="post">

<label>Nama *</label>
<input name="nama_tamu" class="form-control mb-2" required>

<label>Instansi *</label>
<input name="instansi" class="form-control mb-2" required>

<label>Keperluan *</label>
<textarea name="keperluan" class="form-control mb-2" required></textarea>

<label>Tanggal *</label>
<input type="date" name="tanggal_kunjungan" class="form-control mb-2" required>

<label>Jam *</label>
<input type="time" name="jam_kunjungan" class="form-control mb-3" required>

<div class="text-danger mb-2">
    * wajib diisi
</div>

<button class="btn btn-dark w-100">Simpan</button>
<a href="/" class="btn btn-light w-100 mt-2">Kembali</a>

</form>

</div>

</body>
</html>