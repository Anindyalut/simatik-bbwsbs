<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Data Kode Barang</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container mt-4">
    <h3 class="mb-3">Master Data Kode Barang</h3>
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahKode">
        + Tambah Kode Barang
    </button>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th> 
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="kodeBarangTableBody">
            <tr>
                <td colspan="4" class="text-center">Memuat data...</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Modal Tambah Kode Barang -->
<div class="modal fade" id="modalTambahKode" tabindex="-1" aria-labelledby="modalLabelTambah" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabelTambah">Tambah Kode Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formTambahKode">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>"> <!-- CSRF Token -->
                    <div class="mb-3">
                        <label for="kodeBarang" class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" id="kodeBarang" name="kode_barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="namaBarang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="namaBarang" name="nama_barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategoriList as $kategori): ?>
                                <option value="<?= $kategori['id'] ?>"><?= $kategori['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Modal Edit Kode Barang -->
<div class="modal fade" id="modalEditKode" tabindex="-1" aria-labelledby="modalLabelEdit" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabelEdit">Edit Kode Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditKode">
                    <input type="hidden" id="editId">
                    <div class="mb-3">
                        <label for="editKodeBarang" class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" id="editKodeBarang" name="kode_barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="editNamaBarang" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="editNamaBarang" name="nama_barang" required>
                    </div>
            
                    <div class="mb-3">
                        <label for="editKategori" class="form-label">Kategori</label>
                        <select id="editKategori" name="kategori_id" class="form-select" required>
                            <?php foreach ($kategoriList as $kategori): ?>
                                <option value="<?= $kategori['id'] ?>"><?= $kategori['nama'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    loadKodeBarang();
    document.getElementById("formTambahKode").addEventListener("submit", tambahKodeBarang);
});

function loadKodeBarang() {
    fetch("<?= base_url('api/kode-barang') ?>")
        .then(response => response.json())
        .then(data => {
            console.log(data); 
            let tableBody = document.getElementById("kodeBarangTableBody");
            tableBody.innerHTML = "";

            if (!Array.isArray(data) || data.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>`;
                return;
            }

            data.forEach(item => {
                let row = `
                    <tr id="row-${item.id}">
                        <td>${item.kode_barang}</td>
                        <td>${item.nama_barang}</td>
                        <td>${item.nama_kategori}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="showEditModal(${item.id}, '${item.kode_barang}', '${item.nama_barang}', ${item.id_kategori})">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteKode(${item.id})">
                                <i class="fa fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        })
        .catch(error => console.error("Error fetching data:", error));
}

function showEditModal(id, kode_barang, nama_barang, kategori_id) {
    document.getElementById("editId").value = id;
    document.getElementById("editKodeBarang").value = kode_barang;
    document.getElementById("editNamaBarang").value = nama_barang;
    document.getElementById("editKategori").value = kategori_id; 

    let modal = new bootstrap.Modal(document.getElementById("modalEditKode"));
    modal.show();
}

document.getElementById("formEditKode").addEventListener("submit", function(event) {
    event.preventDefault();

    let id = document.getElementById("editId").value;
    let data = {
        kode_barang: document.getElementById("editKodeBarang").value,
        nama_barang: document.getElementById("editNamaBarang").value,
        kategori_id: document.getElementById("editKategori").value
    };

    fetch(`<?= base_url('api/kode-barang/update/') ?>${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        alert(result.message);
        if (result.status === "success") {
            loadKodeBarang();

            // Perbaikan untuk menutup modal dengan aman
            let modalElement = document.getElementById("modalEditKode");
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) {
                modalInstance.hide();
            } else {
                let newModalInstance = new bootstrap.Modal(modalElement);
                newModalInstance.hide();
            }
        }
    })
    .catch(error => console.error("Error updating data:", error));
});

function tambahKodeBarang(event) {
    event.preventDefault();
    
    let form = document.getElementById("formTambahKode");
    let formData = new FormData(form);
    formData.append("kategori_id", document.getElementById("kategori").value);

    fetch("<?= base_url('api/kode-barang/add') ?>", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(result => {
        alert(result.message);
        if (result.status === 'success') {
            loadKodeBarang();
            form.reset();

            // Menutup modal dengan benar
            let modalElement = document.getElementById('modalTambahKode');
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (!modalInstance) {
                modalInstance = new bootstrap.Modal(modalElement);
            }
            modalInstance.hide();

            // Hapus backdrop jika masih ada
            modalElement.addEventListener('hidden.bs.modal', function () {
                document.body.classList.remove('modal-open');
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            });
        }
    })
    .catch(error => console.error("Error adding code:", error));
}

function deleteKode(id) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        fetch(`<?= base_url('api/kode-barang') ?>/${id}`, {
            method: "DELETE",
            headers: { "Content-Type": "application/json" }
        })
        .then(response => response.json())
        .then(result => {
            alert(result.message);
            if (result.status === "success") {
                document.getElementById(`row-${id}`).remove();
            }
        })
        .catch(error => console.error("Error deleting data:", error));
    }
}
</script>
</body>
</html>
