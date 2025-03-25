<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
    <style>
        .header {
            background-color: #1A237E; 
            color: white;
            padding: 10px;
            text-align: center;
            font-weight: bold;
        }
        .info-box {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        .badge-custom {
            font-size: 1rem;
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <a href="<?= base_url('barang/master_data_apbn'); ?>" class="btn btn-secondary mb-3"><< Kembali</a>

        <div class="row">
            <!-- Bagian Kiri: Gambar dan QR Code -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <img src="<?= isset($gambarUtama['file_path']) ? base_url($gambarUtama['file_path']) : base_url('assets/img/default.png'); ?>" class="img-fluid mb-2">
                        <hr>
                        <img src="<?= base_url('uploads/qrcodes/' . $asset['qr_code']); ?>" width="150">
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Detail Barang -->
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6">
                        <div class="header">Nama Barang</div>
                        <input type="text" class="form-control info-box" value="<?= esc($asset['nama_barang']); ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <div class="header">Kode Barang</div>
                        <input type="text" class="form-control info-box" value="<?= esc($asset['kode_barang']); ?>" readonly>
                    </div>
                </div>
                
                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="header">Merk</div>
                        <input type="text" class="form-control info-box" value="<?= esc($asset['merk']); ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <div class="header">NUP</div>
                        <input type="text" class="form-control info-box" value="<?= esc($asset['NUP']); ?>" readonly>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="header">Tanggal Perolehan</div>
                        <input type="text" class="form-control info-box" value="<?= esc($asset['tanggal_perolehan']); ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <div class="header">Nilai Perolehan</div>
                        <input type="text" class="form-control info-box" value="Rp <?= number_format($asset['nilai_perolehan'], 0, ',', '.'); ?>" readonly>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="header">Detail</div>
                    <div class="info-box"><?= esc($asset['detail']); ?></div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="header">Kategori</div>
                        <div class="info-box"><?= esc($asset['kategori_id'] == 1 ? 'APBN' : 'Internal KPISDA'); ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="header">Kondisi</div>
                        <div class="info-box">
                            <span class="badge badge-custom bg-<?= ($asset['kondisi'] == 'Baik') ? 'success' : (($asset['kondisi'] == 'Rusak Ringan') ? 'warning' : 'danger') ?>">
                                <?= esc($asset['kondisi']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>
