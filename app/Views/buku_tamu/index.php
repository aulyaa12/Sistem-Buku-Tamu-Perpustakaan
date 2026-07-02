<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buku Tamu</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<!-- ALERT -->
<?php if (session()->getFlashdata('success')) : ?>
<div class="alert alert-success">
    <?= session()->getFlashdata('success'); ?>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
<div class="alert alert-danger">
    <?= session()->getFlashdata('error'); ?>
</div>
<?php endif; ?>

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
    <div>
        <h3 class="fw-bold mb-0">
            <i class="bi bi-book me-2"></i>
            Sistem Buku Tamu
        </h3>
        <small class="text-uppercase text-muted fw-semibold">
            Lumina Library Management
        </small>
    </div>

    <a href="/tambah" class="btn btn-dark">
        <i class="bi bi-plus-lg"></i> Entry
    </a>
</div>

<!-- CARD WRAPPER -->
<div class="card border-0 shadow-sm">

    <!-- TOP BAR -->
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="fw-bold text-uppercase small">
            Total Data: <?= count($buku_tamu ?? []); ?>
        </div>

        <i class="bi bi-arrow-clockwise text-secondary"></i>
    </div>

    <!-- TABLE -->
    <div class="card-body p-0">
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>Keperluan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php if (!empty($buku_tamu)) : ?>
                <?php $no = 1; foreach ($buku_tamu as $tamu) : ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-semibold"><?= esc($tamu['nama_tamu']); ?></td>
                        <td><?= esc($tamu['instansi']); ?></td>
                        <td><?= esc($tamu['keperluan']); ?></td>
                        <td><?= esc($tamu['tanggal_kunjungan']); ?></td>
                        <td><?= esc(substr($tamu['jam_kunjungan'],0,5)); ?></td>
                        <td>
                            <a href="/edit/<?= $tamu['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <a href="/hapus/<?= $tamu['id']; ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Hapus data?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</div>
</body>
</html>