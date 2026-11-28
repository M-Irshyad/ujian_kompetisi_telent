
<?php
// ============================================================
// LAPORAN JADWAL KAPAL
// ============================================================

// 1. KONEKSI DATABASE
require __DIR__ . '/config/database.php';

// 2. FILTER KAPAL
$filterId = (int) ($_GET['id_kapal'] ?? 0);

// 3. SELECT DAFTAR KAPAL UNTUK DROPDOWN
$kapal = [];

$queryKapal = mysqli_query($koneksi,
    "SELECT id_kapal, nama_kapal
     FROM kapal
     ORDER BY nama_kapal ASC"
);

if ($queryKapal) {
    while ($b = mysqli_fetch_assoc($queryKapal)) {
        $kapal[] = $b;
    }
}

// 4. SELECT JADWAL + JOIN KAPAL
if ($filterId > 0) {

    $stmt = mysqli_prepare($koneksi,
        "SELECT j.*, k.nama_kapal
         FROM jadwal j
         JOIN kapal k ON j.id_kapal = k.id_kapal
         WHERE j.id_kapal = ?
         ORDER BY j.tanggal ASC"
    );

    mysqli_stmt_bind_param($stmt, 'i', $filterId);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

} else {

    $hasil = mysqli_query($koneksi,
        "SELECT j.*, k.nama_kapal
         FROM jadwal j
         JOIN kapal k ON j.id_kapal = k.id_kapal
         ORDER BY j.tanggal ASC"
    );
}

// 5. SIMPAN DATA JADWAL
$daftar = [];

if ($hasil) {
    while ($b = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $b;
    }
}

// 6. HITUNG TOTAL PENDAPATAN DENGAN SUM
if ($filterId > 0) {

    $stmtTotal = mysqli_prepare($koneksi,
        "SELECT SUM(harga) AS total
         FROM jadwal
         WHERE id_kapal = ?"
    );

    mysqli_stmt_bind_param($stmtTotal, 'i', $filterId);
    mysqli_stmt_execute($stmtTotal);
    $hasilTotal = mysqli_stmt_get_result($stmtTotal);

} else {

    $hasilTotal = mysqli_query($koneksi,
        "SELECT SUM(harga) AS total FROM jadwal"
    );
}

$dataTotal = mysqli_fetch_assoc($hasilTotal);
$total = (int) ($dataTotal['total'] ?? 0);

// 7. HEADER
$judul = 'Laporan Jadwal Kapal';
$halaman = 'laporan';

require __DIR__ . '/partials/header.php';
?>

<!-- JUDUL DAN TOMBOL CETAK -->
<div class="d-print-none d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="h3">Laporan Jadwal Kapal</h1>
        <p class="text-secondary mb-0">
            Laporan seluruh jadwal perjalanan kapal
        </p>
    </div>

    <button class="btn btn-primary" onclick="window.print()">
        Cetak Laporan
    </button>

</div>

<!-- FILTER KAPAL -->
<div class="card mb-4 d-print-none">

    <div class="card-body">

        <form method="GET" action="laporan_jadwal.php"
              class="row g-3 align-items-end">

            <div class="col-md-6">

                <label for="id_kapal" class="form-label">
                    Filter Nama Kapal
                </label>

                <select name="id_kapal" id="id_kapal"
                        class="form-select">

                    <option value="">-- Semua Kapal --</option>

                    <?php foreach ($kapal as $k): ?>

                        <option value="<?= (int) $k['id_kapal'] ?>"
                            <?= $filterId === (int) $k['id_kapal'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($k['nama_kapal']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-6 d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    Tampilkan
                </button>

                <a href="laporan_jadwal.php"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </form>

    </div>

</div>

<!-- TABEL LAPORAN -->
<div class="card">

    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Data Laporan Perjalanan Kapal</h5>
    </div>

    <div class="table-responsive">

        <table class="table table-bordered table-hover mb-0">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Nama Kapal</th>
                    <th>Tanggal</th>
                    <th>Asal</th>
                    <th>Tujuan</th>
                    <th>Jam Berangkat</th>
                    <th>Jam Tiba</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <?php if (count($daftar) === 0): ?>

                    <tr>
                        <td colspan="9" class="text-center py-4">
                            Belum ada data jadwal kapal.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php $no = 1; ?>

                    <?php foreach ($daftar as $b): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($b['nama_kapal']) ?>
                            </td>

                            <td>
                                <?= date('d-m-Y', strtotime($b['tanggal'])) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($b['asal']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($b['tujuan']) ?>
                            </td>

                            <td><?= htmlspecialchars($b['jam_berangkat']) ?></td>

                            <td><?= htmlspecialchars($b['jam_tiba']) ?></td>

                            <td>
                                Rp <?= number_format((int) $b['harga'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($b['status']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

            <tfoot class="table-light">

                <tr>
                    <th colspan="7" class="text-end">
                        TOTAL PENDAPATAN
                    </th>

                    <th colspan="2">
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </th>
                </tr>

            </tfoot>

        </table>

    </div>

</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

