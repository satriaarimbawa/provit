<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penghitungan Profit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASEURL; ?>">
            <!-- Logo akan diedit di sini -->
            LOGO
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">Daftar Pekerjaan</h2>
                <button class="btn btn-primary" onclick="toggleForm()">+ Tambah Proyek</button>
            </div>

            <div id="formTambah" class="d-none mb-4 p-4 bg-light border rounded">
                <h5 class="mb-3">Input Proyek Baru</h5>
                <form action="<?= BASEURL; ?>/index.php?url=home/tambah" method="POST" class="row g-3">

                    <div class="col-md-3">
                        <input type="text" name="kode_pekerjaan" class="form-control" placeholder="Kode (Contoh: PRJ-001)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="nama_pekerjaan" class="form-control" placeholder="Nama Proyek" required>
                    </div>



                    <div class="col-md-3">
                        <input type="number" name="modal_awal" class="form-control" placeholder="Nilai Kontrak" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Proyek</button>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Kode</th>
                            <th>Nama Proyek</th>
                            <th class="d-none d-md-table-cell">Budget Usage</th>
                            <th class="d-none d-md-table-cell">Profit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($data['pekerjaans']): ?>
                        <?php foreach($data['pekerjaans'] as $id => $p): 
                            $persentase = ($p['modal_awal'] > 0) ? ($p['total_pengeluaran'] / $p['modal_awal']) * 100 : 0;
                            $profit = $p['modal_awal'] - $p['total_pengeluaran'];
                        ?>
                        <tr>
                            <td>
                                <span class="badge <?= $profit < 0 ? 'bg-danger' : 'bg-success' ?>">
                                    <?= $profit < 0 ? 'Over' : 'Aman' ?>
                                </span>
                            </td>
                            <td class="fw-bold text-primary">
                                <a href="<?= BASEURL; ?>/index.php?url=home/show/<?= $id ?>" class="text-decoration-none">
                                    <?= $p['kode_pekerjaan'] ?>
                                </a>
                            </td>
                            <td><?= $p['nama_pekerjaan'] ?></td>
                            <td class="d-none d-md-table-cell" style="width: 20%">
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar" style="width: <?= min($persentase, 100) ?>%"></div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">Rp <?= number_format($profit, 0, ',', '.') ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="<?= BASEURL; ?>/index.php?url=home/show/<?= $id ?>" class="btn btn-sm btn-info text-white px-3">
                                        <i class="bi bi-eye"></i> Show
                                    </a>
                                    <a href="<?= BASEURL; ?>/index.php?url=export/excel/<?= $id ?>" class="btn btn-sm btn-outline-success">
                                        Excel
                                    </a>
                                </div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleForm() {
        const form = document.getElementById('formTambah');
        form.classList.toggle('d-none');
    }
</script>

</body>
</html>