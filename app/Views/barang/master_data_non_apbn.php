<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title>Master Data Aset KPISDA</title>

    <!-- Bootstrap & Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Data Barang Internal KPISDA</h3>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahBarang">
    + Tambah Barang</button>

    <table class="table table-bordered table-striped text-center">
        <thead class="thead-dark">
            <tr>
                <th>Nama Barang</th>
                <th>Merk</th>
                <th>Kondisi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($assets)) : ?>
                <?php foreach ($assets as $asset) : ?>
                    <tr>
                        <td><?= esc($asset['nama_barang']) ?></td>
                        <td><?= esc($asset['merk']) ?></td>
                        <td>
                            <span class="badge bg-<?= ($asset['kondisi'] == 'Baik') ? 'success' : (($asset['kondisi'] == 'Rusak Ringan') ? 'warning' : 'danger') ?>">
                                <?= esc($asset['kondisi']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= base_url('barang/detail_barang/' . $asset['id']); ?>" class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a> 
                            <a href="javascript:void(0);" class="btn btn-danger btn-sm" onclick="deleteBarang(<?= $asset['id'] ?>)"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data aset Non-APBN.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang Internal KPISDA</h5>
            </div>
            <div class="modal-body">
                <form id="formTambahBarang" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-6">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <select name="kode_barang" class="form-control" id="kode_barang" required>
                                <option value="">Pilih Kode Barang</option>
                                <?php foreach ($kode_barang_list as $kb): ?>
                                    <option value="<?= esc($kb['id']) ?>" data-nama="<?= esc($kb['nama_barang']) ?>">
                                        <?= esc($kb['kode_barang']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="merk" class="form-label">Merk</label>
                            <input type="text" id="merk" name="merk" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nup" class="form-label">NUP</label>
                            <input type="text" id="nup" name="nup" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                            <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nilai_perolehan" class="form-label">Nilai Perolehan</label>
                            <input type="number" id="nilai_perolehan" name="nilai_perolehan" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <input type="hidden" id="kategori" name="kategori" value="Internal KPISDA">
                            <label class="form-label">Kategori</label>
                            <input type="text" class="form-control" value="Internal KPISDA" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="kondisi" class="form-label">Kondisi</label>
                            <select id="kondisi" name="kondisi" class="form-select" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label for="detail" class="form-label">Detail</label>
                        <textarea id="detail" name="detail" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mt-3">
                        <label for="dokumentasi" class="form-label">Dokumentasi</label>
                        <input type="file" id="dokumentasi" name="dokumentasi[]" multiple class="form-control">
                    </div>

                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function deleteBarang(id) {
        if (confirm('Apakah Anda yakin ingin menghapus barang ini?')) {
            fetch("<?= base_url('hapus_barang/') ?>" + id, {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded",
                    "X-CSRF-TOKEN": "<?= csrf_hash() ?>" // lebih eksplisit
                },
                body: new URLSearchParams({ "<?= csrf_token() ?>": "<?= csrf_hash() ?>" })
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    alert(result.message);
                    location.reload();
                } else {
                    alert("Gagal menghapus: " + result.message);
                }
            })
            .catch(error => {
                console.error("Error deleting data:", error);
                alert("Terjadi kesalahan saat menghapus data.");
            });
        }
    }

    $(document).ready(function () {
        // Auto-fill nama barang saat kode dipilih
        $('#kode_barang').on('change', function () {
            var nama = $(this).find(':selected').data('nama') || '';
            $('#nama_barang').val(nama);
        });

        // Submit form tambah barang
        $('#formTambahBarang').on('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                url: "<?= base_url('masterdata/tambahBarangKPISDA') ?>",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                beforeSend: function () {
                    // Optional: tambahkan indikator loading
                    $('#formTambahBarang button[type="submit"]').prop('disabled', true).text('Menyimpan...');
                },
                success: function (response) {
                    alert("Barang berhasil ditambahkan!");
                    location.reload();
                },
                error: function (xhr) {
                    console.error("Gagal:", xhr);
                    alert("Terjadi kesalahan: " + xhr.responseText);
                },
                complete: function () {
                    $('#formTambahBarang button[type="submit"]').prop('disabled', false).text('Simpan');
                }
            });
        });
    });
</script>


<!-- Bootstrap Bundle JS -->
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
