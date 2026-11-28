<?php
require_once __DIR__ . '/config/database.php';

// Menghitung jumlah kapal
$queryKapal = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kapal");
$totalKapal = mysqli_fetch_assoc($queryKapal)['total'];

// Menghitung jumlah jadwal
$queryJadwal = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM jadwal");
$totalJadwal = mysqli_fetch_assoc($queryJadwal)['total'];

// Menghitung jadwal aktif
$queryAktif = mysqli_query($koneksi, "
    SELECT COUNT(*) AS total
    FROM jadwal
    WHERE status = 'aktif'
");
$totalAktif = mysqli_fetch_assoc($queryAktif)['total'];

$judul = 'Dashboard';
$halaman = 'dashboard';
require __DIR__ . '/partials/header.php';
?>

<div class="container">

    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Penjadwalan Kapal CEO boy</h2>
        <p class="text-secondary">
            Welcome to wathsap bro di aplikasi penjadwalan kapal.
        </p>
    </div>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="text-primary">Total Kapal</h5>
                    <h2><?= (int) $totalKapal ?></h2>
                    <a href="kapal.php" class="btn btn-primary btn-sm">
                        Lihat Kapal
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="text-success">Total Jadwal</h5>
                    <h2><?= (int) $totalJadwal ?></h2>
                    <a href="jadwal.php" class="btn btn-success btn-sm">
                        Lihat Jadwal
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-warning">
                <div class="card-body">
                    <h5 class="text-warning">Jadwal Aktif</h5>
                    <h2><?= (int) $totalAktif ?></h2>
                    <a href="jadwal.php" class="btn btn-warning btn-sm">
                        Lihat Jadwal
                    </a>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="fw-bold">Menu Aplikasi</h5>
            <p>Silakan pilih menu untuk mengelola data.</p>

            <a href="kapal.php" class="btn btn-primary me-2">
                Data Kapal
            </a>

            <a href="jadwal.php" class="btn btn-success">
                Data Jadwal
            </a>
        </div>
    </div>

</div>

<?php require __DIR__ . '/partials/footer.php'; ?>