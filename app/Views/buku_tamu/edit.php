<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<h3 class="fw-bold mb-3">Edit Data Tamu</h3>

<form action="/update/<?= $tamu['id']; ?>" method="post">

<input name="nama_tamu" class="form-control mb-2" value="<?= $tamu['nama_tamu']; ?>" required>
<input name="instansi" class="form-control mb-2" value="<?= $tamu['instansi']; ?>" required>

<textarea name="keperluan" class="form-control mb-2" required><?= $tamu['keperluan']; ?></textarea>

<input type="date" name="tanggal_kunjungan" class="form-control mb-2" value="<?= $tamu['tanggal_kunjungan']; ?>" required>

<input type="time" name="jam_kunjungan" class="form-control mb-3" value="<?= $tamu['jam_kunjungan']; ?>" required>


<button class="btn btn-dark w-100">Update</button>
<a href="/" class="btn btn-light w-100 mt-2">Kembali</a>

</form>

</div>

</body>
</html>