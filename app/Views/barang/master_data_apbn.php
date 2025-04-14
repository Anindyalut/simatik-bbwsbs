<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title>Master Data Aset APBN</title>

    <!-- Bootstrap & Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Dropzone CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css">

    <!-- Dropzone JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>

</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Data Barang APBN</h3>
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
                    <td colspan="9" class="text-center">Tidak ada data aset APBN.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="modalTambahBarang" tabindex="-1" aria-labelledby="modalTambahBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Perubahan ukuran modal agar lebih panjang -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang APBN</h5>
            </div>
            <div class="modal-body">
                <form id="formTambahBarang" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row">
                        <!-- Kode Barang di kiri -->
                        <div class="col-md-6">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <select name="kode_barang" class="form-control" id="kode_barang">
                                <option value="">Pilih Kode Barang</option>
                                <?php foreach ($kode_barang_list as $kb): ?>
                                    <?php if (isset($kb['kategori_id']) && $kb['kategori_id'] == 1): ?>
                                        <option value="<?= $kb['id'] ?>" data-nama="<?= esc($kb['nama_barang']) ?>">
                                            <?= esc($kb['kode_barang']) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Nama Barang di kanan -->
                        <div class="col-md-6">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" class="form-control" readonly>
                        </div>
                    </div>

                    <!-- Sisanya tetap -->
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="merk" class="form-label">Merk</label>
                            <input type="text" id="merk" name="merk" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="nup" class="form-label">NUP</label>
                            <input type="text" id="nup" name="nup" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                            <input type="date" id="tanggal_perolehan" name="tanggal_perolehan" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label for="nilai_perolehan" class="form-label">Nilai Perolehan</label>
                            <input type="number" id="nilai_perolehan" name="nilai_perolehan" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-md-6">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" id="kategori" name="kategori" class="form-control" value="APBN" readonly>
                        </div>
                        <div class="col-md-6">
                            <label for="kondisi" class="form-label">Kondisi</label>
                            <select id="kondisi" name="kondisi" class="form-select">
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label for="detail" class="form-label">Detail</label>
                        <textarea id="detail" name="detail" class="form-control"></textarea>
                    </div>

                    <div class="mt-3">
                        <label for="dokumentasi" class="form-label">Dokumentasi</label>
                        <div id="dropzoneDokumentasi" class="dropzone"></div>
                    </div>

                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="btnSimpan">Simpan</button>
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
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: new URLSearchParams({ "<?= csrf_token() ?>": "<?= csrf_hash() ?>" })
            })
            .then(response => response.json())
            .then(result => {
                alert(result.message);
                if (result.status === 'success') {
                    location.reload(); // Refresh halaman setelah delete berhasil
                }
            })
            .catch(error => console.error("Error deleting data:", error));
        }
    }

    $(document).ready(function() {
        // Inisialisasi CSRF
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Auto-isi nama barang berdasarkan pilihan kode barang
        $('#kode_barang').change(function() {
            var selectedOption = $(this).find(':selected');
            var namaBarang = selectedOption.data('nama') || '';
            $('#nama_barang').val(namaBarang);
        });
    });
</script>

<!-- Bootstrap Bundle JS -->
<!-- Bootstrap Bundle JS -->
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script>
Dropzone.autoDiscover = false;

const dokumentasiDropzone = new Dropzone("#dropzoneDokumentasi", {
    url: "/masterdata/tambahBarangApbn",
    maxFiles: 2,
    maxFilesize: 0.5, // MB
    acceptedFiles: "image/jpeg,image/png,image/webp",
    paramName: "dokumentasi[]",
    uploadMultiple: true,
    parallelUploads: 2,
    autoProcessQueue: false,
    addRemoveLinks: true,
    dictDefaultMessage: "Seret dan jatuhkan file di sini atau klik untuk memilih (max 2 foto, max 500KB)",
});

// Cegah upload lebih dari jumlah maksimal
dokumentasiDropzone.on("maxfilesexceeded", function (file) {
    this.removeFile(file);
    alert("Maksimal hanya bisa unggah 2 foto.");
});

// Coba ulang file yang ditolak saat ada penghapusan file
dokumentasiDropzone.on("removedfile", function () {
    const files = [...dokumentasiDropzone.files]; // Salin array biar aman

    if (files.length <= dokumentasiDropzone.options.maxFiles) {
        files.forEach(file => {
            if (file.status === "error") {
                dokumentasiDropzone.removeFile(file);
                dokumentasiDropzone.addFile(file);
            }
        });
    }
});

document.getElementById("btnSimpan").addEventListener("click", function (e) {
    e.preventDefault();

    const form = document.getElementById("formTambahBarang");
    const formData = new FormData(form);

    const acceptedFiles = dokumentasiDropzone.getAcceptedFiles();
    if (acceptedFiles.length > 2) {
        alert("Maksimal hanya bisa unggah 2 foto.");
        return;
    }

    acceptedFiles.forEach((file) => {
        formData.append("dokumentasi[]", file, file.name);
    });

    fetch("/masterdata/tambahBarangApbn", {
        method: "POST",
        body: formData,
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            alert("Barang berhasil ditambahkan!");
            document.getElementById("modalTambahBarang").classList.remove("show");
            document.body.classList.remove("modal-open");
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Terjadi kesalahan.");
    });
});
</script>


</body>
</html>