<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Aset APBN</title>

    <!-- Bootstrap & Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<<<<<<< HEAD
                                <td>
                                    <a href="#" class="text-primary me-2"><i class="fas fa-eye"></i></a>
                                    <a href="#" class="text-warning me-2"><i class="fas fa-edit"></i></a>
                                    <a href="#" class="text-danger"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data aset APBN.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

=======
<div class="container mt-4">
    <h3 class="mb-3">Data Barang APBN</h3>
    <button class="btn btn-primary mb-3" id="btnTambahBarang">+ Tambah Barang</button>

    <table class="table table-bordered table-striped text-center">
        <thead class="thead-dark">
            <tr>
                <th>QR Code</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Merk</th>
                <th>Kondisi</th>
                <th>Nilai Perolehan</th>
                <th>Tanggal Perolehan</th>
                <th>Detail</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($assets)) : ?>
                <?php foreach ($assets as $asset) : ?>
                    <tr>
                        <td>
                            <img src="<?= base_url('uploads/qrcodes/' . $asset['qr_code'] . '.png') ?>" alt="QR Code" width="100">
                        </td>
                        <td><?= esc($asset['kode_barang']) ?></td>
                        <td><?= esc($asset['nama_barang']) ?></td>
                        <td><?= esc($asset['merk']) ?></td>
                        <td>
                            <span class="badge bg-<?= ($asset['kondisi'] == 'Baik') ? 'success' : (($asset['kondisi'] == 'Rusak Ringan') ? 'warning' : 'danger') ?>">
                                <?= esc($asset['kondisi']) ?>
                            </span>
                        </td>
                        <td><?= esc($asset['nilai_perolehan']) ?></td>
                        <td><?= esc($asset['tanggal_perolehan']) ?></td>
                        <td><?= esc($asset['detail']) ?></td>
                        <td>
                            <a href="#" class="text-primary me-2"><i class="fas fa-eye"></i></a>
                            <a href="#" class="text-warning me-2"><i class="fas fa-edit"></i></a>
                            <a href="#" class="text-danger"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data aset APBN.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahBarang" enctype="multipart/form-data">
                
                    <div class="mb-3">
                        <label for="kode_barang" class="form-label">Kode Barang</label>
                        <select id="kode_barang" name="kode_barang" class="form-select">
                            <option value="">Pilih Kode Barang</option>
                            <?php foreach ($kode_barang_list as $kode): ?>
                                <option value="<?= $kode['kode_barang'] ?>" data-nama="<?= $kode['nama_barang'] ?>">
                                    <?= $kode['kode_barang'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang</label>
                        <input type="text" id="nama_barang" name="nama_barang" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="nup" class="form-label">NUP</label>
                        <input type="text" id="nup" name="nup" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="merk" class="form-label">Merk</label>
                        <input type="text" id="merk" name="merk" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input type="text" id="kategori" name="kategori" class="form-control" value="APBN" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="nilai_perolehan" class="form-label">Nilai Perolehan</label>
                        <input type="number" id="nilai_perolehan" name="nilai_perolehan" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                        <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="kondisi" class="form-label">Kondisi</label>
                        <select id="kondisi" name="kondisi" class="form-select">
                            <option value="Baik">Baik</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="detail" class="form-label">Detail</label>
                        <textarea id="detail" name="detail" class="form-control"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="dokumentasi" class="form-label">Dokumentasi</label>
                        <input type="file" id="dokumentasi" name="dokumentasi[]" multiple class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
>>>>>>> 6be20b5 (Menambahkan file DokumentasiModel.php dan fitur tambah data)
        </div>
    </div>
</div>

<!-- jQuery & Script Tambahan -->
<script>
$(document).ready(function () {
    // Tampilkan modal tambah barang
    $("#btnTambahBarang").click(function () {
        $("#modalTambahBarang").modal("show");
    });

    // Update nama barang berdasarkan kode barang yang dipilih
    $("#kode_barang").change(function () {
        var selectedOption = $(this).find(":selected");
        $("#nama_barang").val(selectedOption.data("nama"));
    });

    // Handle form submit dengan FormData agar bisa upload file
    $("#formTambahBarang").submit(function (e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: "<?= base_url('masterdata/tambahBarang') ?>",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                alert("Data berhasil ditambahkan!");
                location.reload();
            },
            error: function (xhr, status, error) {
                console.log(xhr.responseText);
                alert("Terjadi kesalahan: " + error);
            }
        });
    });
});
</script>

<!-- Bootstrap Bundle JS -->
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
