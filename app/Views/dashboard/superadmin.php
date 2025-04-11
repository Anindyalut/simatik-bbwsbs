<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .primary-bg {
            background-color: #1D2185 !important;
        }
        .primary-text {
            color: #1D2185 !important;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            transition: all 0.3s;
        }
        .topbar {
            background-color:rgb(243, 244, 249); /* Warna yang sama dengan sidebar */
            color: white;
            padding: 15px 20px;
            width: 100%;
            display: flex;
            align-items: center;
            height: 60px; /* Tinggi navbar */
            margin-left: -15px; /* Biar lebih rata */
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 5px;
        }
        .nav-link:hover, .nav-link.active {
            background-color: #1D2185;
            color: white !important;
        }
        .menu-title {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            color: #6c757d;
            margin: 10px 0 5px 10px; /* Lebih rapat ke atas */
        }
        .submenu {
            list-style: none;
            padding-left: 20px;
            display: none;
        }
        .submenu .nav-link {
            font-size: 14px;
            padding: 8px 15px;
        }
        .content {
            display: none;
        }
        .content.active {
            display: block;
        }  
        .chart-header {
            position: relative;
            z-index: 10;
        }
        #pieChart {
            max-width: 500px;
            max-height: 400px;
            width: 100%;
            height: 100%;
            margin: 0 auto;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-light sidebar d-flex flex-column p-3">
        <div class="text-center mb-2">
            <img src="<?= base_url('assets/images/logo.png') ?>" alt="Logo" style="width: 100px;">
            <h2 class="mt-2 primary-text fw-bold">E-MASTIK</h2>
            <p class="primary-text fw">Elektronik Manajemen Aset TIK</p>
         </div>

        <p class="menu-title">Main Menu</p>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#" data-target="dashboard">
                    <i class="bi bi-grid"></i> Dashboard
                </a>
            </li>

            <p class="menu-title">Master Data</p>
            <li class="nav-item">
                <a class="nav-link" href="#" id="masterDataToggle">
                    <i class="bi bi-database"></i> Master Data <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="submenu">
                    <li>
                        <a class="nav-link" href="#" data-target="master-data">
                            <i class="bi bi-box-seam"></i> Master Data Aset
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="#" data-target="master-user">
                            <i class="bi bi-person-lines-fill"></i> Master Data User
                        </a>
                    </li>
                    <li>
                        <a class="nav-link" href="#" data-target="master-kode">
                            <i class="bi bi-key"></i> Master Kode
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

        <!-- Tombol Logout di Bawah -->
        <div class="mt-auto">
            <button class="btn btn-danger w-100" id="logoutBtn">
                <a href="<?= base_url('logout') ?>" class="btn btn-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <nav class="topbar">
            <h4 class="primary-text fw-bold fs-3">Selamat Datang di Dashboard Super Admin</h4>
        </nav>


        <!-- Dashboard Content -->
        <div id="dashboard" class="content active mt-5">
            <div class="row">

                <!-- Semua Aset -->
                <div class="col-md-4">
                    <div class="card shadow-sm p-3">
                        <h5 class="fw-bold primary-text"><?= $total_aset ?></h5>
                        <p class="text-muted">Semua Aset</p>
                        <div class="primary-bg text-white p-2 rounded">
                            <span>Aset TIK: Semua</span>
                            <span class="float-end">100%</span>
                        </div>
                    </div>
                </div>

                <!-- Aset APBN -->
                <div class="col-md-4">
                    <div class="card shadow-sm p-3">
                        <h5 class="fw-bold primary-text"><?= $jumlah_apbn ?></h5>
                        <p class="text-muted">Aset APBN</p>
                        <div class="primary-bg text-white p-2 rounded">
                            <span>Aset TIK: APBN</span>
                            <span class="float-end"><?= $persen_apbn ?>%</span>
                        </div>
                    </div>
                </div>

                <!-- Aset Internal KPISDA -->
                <div class="col-md-4">
                    <div class="card shadow-sm p-3">
                        <h5 class="fw-bold primary-text"><?= $jumlah_kpisda ?></h5>
                        <p class="text-muted">Aset Internal KPISDA</p>
                        <div class="primary-bg text-white p-2 rounded">
                            <span>Aset TIK: Internal KPISDA</span>
                            <span class="float-end"><?= $persen_kpisda ?>%</span>
                        </div>
                    </div>
                </div>
                <!-- Chart Container -->
                <div class="row mt-4">
                    <div class="col-md-6 offset-md-3">
                        <canvas id="pieChart" style="display: none;"></canvas>
                    </div>
                </div>
                <div class="chart-header text-center my-3">
                    <button onclick="tampilkanChart('apbn')" class="btn btn-primary">Tampilkan Pie Chart APBN</button>
                    <button onclick="tampilkanChart('kpisda')" class="btn btn-secondary">Tampilkan Pie Chart KPISDA</button>
                </div>

                <!-- Tempat Pie Chart -->
                <div id="chartContainer" class="text-center my-3">
                    <canvas id="pieChart" width="400" height="400" style="display:none;"></canvas>
                </div>
            </div>
        </div>

       <!-- Master Data Content -->
        <div id="master-data" class="content mt-4">
            <h4 class="mb-3">Master Data Aset</h4>
            <div class="row">
                <div class="col-md-4">
                    <div class="card shadow-sm p-3 text-center">
                        <img src="<?= base_url('assets/images/apbn-image.png') ?>" alt="APBN" 
                            class="img-fluid d-block mx-auto" style="width: 120px;">
                        <a href="<?= base_url('barang/master_data_apbn') ?>" class="btn w-100 mt-3 text-white" 
                            style="background-color: #1D2185; border-color: #1D2185;">
                            Semua Aset TIK APBN
                        </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm p-3 text-center">
                        <img src="<?= base_url('assets/images/apbn-image.png') ?>" alt="Internal KPISDA" 
                            class="img-fluid d-block mx-auto" style="width: 120px;">
                        <a href="<?= base_url('barang/master_data_non_apbn') ?>" class="btn w-100 mt-3 text-white" 
                            style="background-color: #1D2185; border-color: #1D2185;">
                            Semua Aset TIK Internal KPISDA
                        </a>
                    </div>
                </div>
            </div>
        </div>


        <!-- Master User Content -->
        <div id="master-user" class="content">
            <?php echo view('admin/master_user'); ?>
        </div>

        <!-- Master Kode Content -->
        <div id="master-kode" class="content">
            <?php echo view('kode/master_kode'); ?>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    // Toggle Dropdown untuk Master Data
    document.getElementById("masterDataToggle").addEventListener("click", function(event) {
        event.preventDefault();
        let submenu = this.nextElementSibling;
        if (submenu.style.display === "block") {
            submenu.style.display = "none";
        } else {
            submenu.style.display = "block";
        }
    });

    // Sidebar Navigation
    document.querySelectorAll(".nav-link[data-target]").forEach(item => {
        item.addEventListener("click", function(event) {
            event.preventDefault(); // Mencegah reload

            // Menghapus kelas active dari semua link
            document.querySelectorAll(".nav-link").forEach(link => link.classList.remove("active"));

            // Menambahkan kelas active ke yang diklik
            this.classList.add("active");

            // Mengatur tampilan konten
            document.querySelectorAll(".content").forEach(content => content.classList.remove("active"));
            document.getElementById(this.dataset.target).classList.add("active");
        });
    });

</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = {
        apbn: {
            labels: ['Baik', 'Rusak Ringan', 'Rusak Berat'],
            data: [<?= $apbn_baik ?? 0 ?>, <?= $apbn_ringan ?? 0 ?>, <?= $apbn_berat ?? 0 ?>],
            colors: ['#4CAF50', '#FFC107', '#F44336']
        },
        kpisda: {
            labels: ['Baik', 'Rusak Ringan', 'Rusak Berat'],
            data: [<?= $kpisda_baik ?? 0 ?>, <?= $kpisda_ringan ?? 0 ?>, <?= $kpisda_berat ?? 0 ?>],
            colors: ['#4CAF50', '#FFC107', '#F44336']
        }
    };

    let pieChart;

    function tampilkanChart(kategori) {
        const canvas = document.getElementById('pieChart');
        canvas.style.display = 'block'; // Tampilkan chart

        const ctx = canvas.getContext('2d');

        if (pieChart) {
            pieChart.destroy(); // Hapus chart lama
        }

        pieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: chartData[kategori].labels,
                datasets: [{
                    data: chartData[kategori].data,
                    backgroundColor: chartData[kategori].colors
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    title: {
                        display: true,
                        text: 'Kondisi Aset TIK ' + (kategori === 'apbn' ? 'APBN' : 'Internal KPISDA')
                    }
                }
            }
        });
    }
</script>

</body>
</html>
