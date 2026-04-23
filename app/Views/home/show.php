<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['judul']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .currency-input { font-weight: bold; border: 1px solid #ced4da !important; padding: 5px 10px !important; border-radius: 5px !important; background: white !important; }
        .currency-input[readonly] { border: none !important; background: transparent !important; padding: 0 !important; cursor: default; }
        /* Fix for potential click issues on mobile */
        .btn, a {
            touch-action: manipulation;
        }
    </style>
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
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= BASEURL; ?>/home/index" class="text-decoration-none">Daftar Pekerjaan</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail Proyek</li>
      </ol>
    </nav>

    <div class="row">
        <!-- Detail Utama Proyek -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><?= $data['p']['nama_pekerjaan']; ?> (<?= $data['p']['kode_pekerjaan']; ?>)</h5>
                </div>
                <div class="card-body">
                    <?php 
                        $nilai_kontrak = (int)$data['p']['modal_awal'];
                        $is_confirmed = isset($data['p']['pajak_dikonfirmasi']);

                        if ($is_confirmed) {
                            $dpp = (int)$data['p']['dpp'];
                            $ppn = (int)$data['p']['ppn'];
                        } else {
                            $dpp = round($nilai_kontrak * 100 / 111);
                            $ppn = $nilai_kontrak - $dpp;
                        }

                        $total_pengeluaran = $data['p']['total_pengeluaran'] ?? 0;
                        $profit = $dpp - $total_pengeluaran;
                    ?>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nilai Kontrak</div>
                        <div class="col-sm-8 fw-bold text-success">Rp <?= number_format($nilai_kontrak, 0, ',', '.'); ?></div>
                    </div>

                    <!-- FORM KONFIRMASI PAJAK -->
                    <form action="<?= BASEURL; ?>/index.php?url=home/konfirmasi_pajak/<?= $data['id']; ?>" method="POST" id="formPajak">
                        <div class="row mb-3 align-items-center">
                            <div class="col-sm-4 text-muted">Dpp (Tanpa Pajak)</div>
                            <div class="col-sm-8 d-flex align-items-center">
                                <span class="me-1 fw-bold">Rp</span>
                                <input type="text" id="display_dpp" class="form-control currency-input w-100" 
                                    value="<?= number_format($dpp, 0, ',', '.'); ?>" <?= $is_confirmed ? 'readonly' : ''; ?> onkeyup="formatCurrency(this, 'real_dpp')">
                                <input type="hidden" name="dpp" id="real_dpp" value="<?= $dpp; ?>">
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <div class="col-sm-4 text-muted">PPN (Pajak)</div>
                            <div class="col-sm-8 d-flex align-items-center">
                                <span class="me-1 fw-bold">Rp</span>
                                <input type="text" id="display_ppn" class="form-control currency-input w-100" 
                                    value="<?= number_format($ppn, 0, ',', '.'); ?>" <?= $is_confirmed ? 'readonly' : ''; ?> onkeyup="formatCurrency(this, 'real_ppn')">
                                <input type="hidden" name="ppn" id="real_ppn" value="<?= $ppn; ?>">
                            </div>
                        </div>
                        
                        <?php if (!$is_confirmed): ?>
                        <div class="row mb-3">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-8">
                                <button type="submit" class="btn btn-warning btn-sm fw-bold">
                                    <i class="bi bi-check-circle"></i> Konfirmasi Pajak & Profit
                                </button>
                                <a href="<?= BASEURL; ?>/index.php?url=export/preview/<?= $data['id']; ?>" target="_blank" class="btn btn-outline-primary btn-sm ms-md-2 mt-2 mt-md-0">
                                    <i class="bi bi-eye"></i> Preview Report
                                </a>
                                <p class="small text-muted mt-1">Angka di atas bisa diubah manual jika Non-PPN.</p>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="row mb-3">
                            <div class="col-sm-4"></div>
                            <div class="col-sm-8">
                                <a href="<?= BASEURL; ?>/index.php?url=export/preview/<?= $data['id']; ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye"></i> Preview Report
                                </a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Total Pengeluaran</div>
                        <div class="col-sm-8 fw-bold text-danger">Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4 text-muted">Estimasi Profit Bersih</div>
                        <div class="col-sm-8 fw-bold fs-5 <?= $profit < 0 ? 'text-danger' : 'text-primary' ?>">
                            Rp <?= number_format($profit, 0, ',', '.'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Input Pengeluaran Baru -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Input Pengeluaran Baru</h6>
                    <form action="<?= BASEURL; ?>/index.php?url=home/tambah_pengeluaran/<?= $data['id']; ?>" method="POST" class="row g-2">
                        <div class="col-md-7">
                            <input type="text" name="keterangan" class="form-control" placeholder="Keterangan (Contoh: Beli Semen)" required>
                        </div>
                        <div class="col-md-3">
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" class="form-control fw-bold" placeholder="Nominal" required onkeyup="formatCurrency(this, 'real_nominal')">
                                <input type="hidden" name="nominal" id="real_nominal">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-danger w-100 fw-bold">+ Catat</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Riwayat Transaksi</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($data['transaksi']): ?>
                                    <?php foreach($data['transaksi'] as $t): ?>
                                    <tr>
                                        <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                                        <td><?= $t['keterangan']; ?></td>
                                        <td class="text-end fw-bold text-danger">Rp <?= number_format($t['nominal'], 0, ',', '.'); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted italic">Belum ada catatan transaksi pengeluaran.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Status -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 position-sticky" style="top: 20px;">
                <div class="card-body text-center py-4">
                    <h6 class="text-muted mb-3">Status Anggaran</h6>
                    <?php 
                        $total_exp = $data['p']['total_pengeluaran'] ?? 0;
                        $persen = ($dpp > 0) ? ($total_exp / $dpp) * 100 : 0;
                    ?>
                    <div class="progress mb-3" style="height: 30px; border-radius: 15px;">
                      <div class="progress-bar <?= $persen > 90 ? 'bg-danger' : 'bg-primary' ?> progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= min($persen, 100); ?>%;" aria-valuenow="<?= $persen; ?>" aria-valuemin="0" aria-valuemax="100"><?= round($persen); ?>%</div>
                    </div>
                    <p class="small text-muted mb-0">Terpakai: Rp <?= number_format($total_exp, 0, ',', '.'); ?></p>
                    <p class="small text-muted">Dari DPP: Rp <?= number_format($dpp, 0, ',', '.'); ?></p>
                    
                    <hr>
                    
                    <div class="alert <?= $profit < 0 ? 'alert-danger' : 'alert-success' ?> py-2 small mb-0">
                        <strong><?= $profit < 0 ? 'OVER BUDGET' : 'DALAM BUDGET' ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function formatCurrency(input, targetId) {
        // Hilangkan semua karakter kecuali angka
        let value = input.value.replace(/[^0-9]/g, '');
        
        // Simpan angka murni ke input hidden untuk dikirim ke PHP
        document.getElementById(targetId).value = value;

        // Tampilkan format rupiah (titik ribuan) di input display
        if (value !== "") {
            input.value = new Intl.NumberFormat('id-ID').format(value);
        } else {
            input.value = "";
        }
    }
</script>

</body>
</html>
