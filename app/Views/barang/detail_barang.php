<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css'); ?>">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs/qrcode.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Dropzone CSS dan JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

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
            border-radius: 5px
        }

        /* Panah Slider Custom */
        .carousel-control-prev, .carousel-control-next {
            width: 40px;
            height: 40px;
            background-color: rgba(0, 0, 0, 0.7); /* lebih gelap dan jelas */
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            top: 50%;
            transform: translateY(-50%);
            position: absolute;
            z-index: 10;
            transition: background-color 0.3s;
            opacity: 1;
        }

        .carousel-control-prev {
            left: 15px;
        }

        .carousel-control-next {
            right: 15px;
        }

        .carousel-control-prev i,
        .carousel-control-next i {
            color: white;
            font-size: 1.2rem;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background-color: rgba(0, 0, 0, 0.9);
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <!-- Bagian Kiri: Gambar dan QR Code -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <?php if (!empty($dokumentasi)) : ?>
                            <div id="fotoCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($dokumentasi as $index => $foto) : ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                            <img src="<?= base_url($foto['file_path']); ?>" class="d-block w-100 img-fluid foto-carousel" alt="Dokumentasi <?= $index + 1 ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <!-- Prev -->
                                <button class="carousel-control-prev" type="button" data-bs-target="#fotoCarousel" data-bs-slide="prev">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <!-- Next -->
                                <button class="carousel-control-next" type="button" data-bs-target="#fotoCarousel" data-bs-slide="next">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        <?php else : ?>
                            <!-- Menampilkan gambar default jika tidak ada dokumentasi -->
                            <img src="<?= base_url('assets/img/default.png'); ?>" class="img-fluid mb-3">
                        <?php endif; ?>
                        
                        <hr>
                        <!-- QR Code -->
                        <div id="qrcode-container" style="display: flex; justify-content: center; align-items: center; height: 150px;">
                            <div id="qrcode"></div>
                        </div>
                        <script>
                            const kodeBarang = "<?= $asset['kode_barang']; ?>";
                            const nup = "<?= $asset['NUP']; ?>";
                            const qrData = kodeBarang + '-' + nup;

                            new QRCode(document.getElementById("qrcode"), {
                                text: qrData,
                                width: 128,
                                height: 128,
                                colorDark: "#000000",
                                colorLight: "#ffffff",
                                correctLevel: QRCode.CorrectLevel.H
                            });
                        </script>
                        <button class="btn btn-sm btn-success mt-2" onclick="downloadQR()">Download QR Code</button>

                        <script>
                            function downloadQR() {
                                const qrCanvas = document.querySelector('#qrcode img') || document.querySelector('#qrcode canvas');
                                const imgData = qrCanvas.src || qrCanvas.toDataURL("image/png");

                                const a = document.createElement('a');
                                a.href = imgData;
                                a.download = 'qrcode.png';
                                a.click();
                            }
                        </script>
                    </div>
                </div>
            </div>

            <!-- Bagian Kanan: Detail Barang -->
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center">
                    <h4>Detail Barang</h4>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditBarang">
                        <i class="fa fa-edit"></i> Edit Barang
                    </button>
                </div>
                <hr>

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

                <div class="row mt-2">
                    <div class="col-md-6">
                        <div class="header">Kategori</div>
                        <div class="info-box"><?= esc($asset['kategori_id'] == 1 ? 'APBN' : 'Internal KPISDA'); ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="header">Kondisi</div>
                        <div class="info-box">
                            <span class="badge bg-<?= ($asset['kondisi'] == 'Baik') ? 'success' : (($asset['kondisi'] == 'Rusak Ringan') ? 'warning' : 'danger') ?>">
                                <?= esc($asset['kondisi']); ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="header">Detail</div>
                    <div class="info-box"><?= esc($asset['detail']); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Barang -->
    <div class="modal fade" id="modalEditBarang" tabindex="-1" aria-labelledby="modalEditBarangLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditBarangLabel">Edit Barang</h5>
                </div>
                <div class="modal-body">
                    <form id="formUpdateBarang" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Kode Barang</label>
                                <input type="text" class="form-control" value="<?= esc($asset['kode_barang']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" class="form-control" value="<?= esc($asset['nama_barang']); ?>" readonly>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Merk</label>
                                <input type="text" class="form-control" name="merk" 
                                    value="<?= esc($asset['merk']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NUP</label>
                                <input type="text" class="form-control" name="NUP" 
                                    value="<?= esc($asset['NUP']); ?>">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Perolehan</label>
                                <input type="date" class="form-control" name="tanggal_perolehan" 
                                    value="<?= esc($asset['tanggal_perolehan']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nilai Perolehan</label>
                                <input type="text" class="form-control" name="nilai_perolehan" 
                                    value="<?= esc($asset['nilai_perolehan']); ?>">
                            </div>
                        </div>

                        <div class="row mt-2">
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select class="form-control" name="kategori_id" readonly disabled>
                                <option value="1" <?= $asset['kategori_id'] == 1 ? 'selected' : ''; ?>>APBN</option>
                                <option value="2" <?= $asset['kategori_id'] == 2 ? 'selected' : ''; ?>>Internal KPISDA</option>
                            </select>
                            <!-- Tetap kirimkan kategori_id melalui hidden input -->
                            <input type="hidden" name="kategori_id" value="<?= $asset['kategori_id'] ?>">
                        </div>

                            <div class="col-md-6">
                                <label class="form-label">Kondisi</label>
                                <select class="form-control" name="kondisi">
                                    <option value="Baik" <?= $asset['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik</option>
                                    <option value="Rusak Ringan" <?= $asset['kondisi'] == 'Rusak Ringan' ? 'selected' : ''; ?>>Rusak Ringan</option>
                                    <option value="Rusak Berat" <?= $asset['kondisi'] == 'Rusak Berat' ? 'selected' : ''; ?>>Rusak Berat</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Detail</label>
                            <textarea class="form-control" name="detail"><?= esc($asset['detail']); ?></textarea>
                        </div>

                        <div class="mt-3">
                            <label class="form-label">Upload Dokumentasi <small>(maks 2 foto, max 500KB/foto)</small></label>
                            <div id="dropzoneEditDokumentasi" class="dropzone border border-secondary rounded" style="min-height: 150px;"></div>
                        </div>

                        <div class="modal-footer mt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- Load Bootstrap JS -->

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>

<script>
Dropzone.autoDiscover = false;

const dropzoneEdit = new Dropzone("#dropzoneEditDokumentasi", {
    url: "<?= base_url('barang/update/' . $asset['id']); ?>",
    maxFiles: 2,
    maxFilesize: 0.5, // dalam MB
    acceptedFiles: "image/jpeg,image/png,image/webp,image/jpg",
    paramName: "dokumentasi[]",
    uploadMultiple: true,
    autoProcessQueue: false,
    parallelUploads: 2,
    addRemoveLinks: true,
    dictDefaultMessage: "Seret & jatuhkan atau klik di sini (maks 2 file, 500KB/foto)",
    init: function () {
        <?php if (!empty($dokumentasi_lama)): ?>
        const existingFiles = <?= json_encode($dokumentasi_lama); ?>;

        existingFiles.forEach(file => {
            let mockFile = {
                name: file.name,
                size: file.size || 123456, // fallback
                accepted: true,
                url: file.url
            };

            this.emit("addedfile", mockFile);
            this.emit("thumbnail", mockFile, file.url);
            this.emit("complete", mockFile);
            this.files.push(mockFile);

            // Tambah badge "Lama"
            const badge = Dropzone.createElement('<span class="badge bg-secondary position-absolute top-0 end-0 m-1">Lama</span>');
            mockFile.previewElement.appendChild(badge);
        });
        <?php endif; ?>
    }
});

// Submit form via AJAX
$('#formUpdateBarang').submit(function(e) {
    e.preventDefault();

    if (dropzoneEdit.getAcceptedFiles().length > 2) {
        alert("Maksimal hanya boleh unggah 2 foto.");
        return;
    }

    const formData = new FormData(this);

    // Tambah file baru ke formData (yang tidak punya .url = file baru)
    dropzoneEdit.getAcceptedFiles().forEach(file => {
        if (!file.url) {
            formData.append('dokumentasi[]', file, file.name);
        }
    });

    $.ajax({
        url: "<?= base_url('barang/update/' . $asset['id']) ?>",
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                alert(response.message);
                $('#modalEditBarang').modal('hide');
                location.reload();
            } else {
                alert(response.message || 'Gagal memperbarui data.');
            }
        },
        error: function(xhr) {
            console.error(xhr.responseText);
            alert('Terjadi kesalahan saat mengupdate.');
        }
    });
});

// Hapus file lama dari server
dropzoneEdit.on("removedfile", function(file) {
    if (file.url) {
        fetch("<?= base_url('barang/hapus_dokumentasi') ?>", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "<?= csrf_hash() ?>"  // Kirimkan token CSRF di sini
            },
            body: JSON.stringify({
                filename: file.name,
                barang_id: <?= $asset['id'] ?>
            })
        })
        .then(res => res.json())
        .then(data => console.log(data.message))
        .catch(err => console.error(err));
    }
});

</script>



</body>
</html>
           
