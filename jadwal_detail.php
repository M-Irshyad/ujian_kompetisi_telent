<?php
require_once __DIR__ . '/config/database.php';

// Ambil ID jadwal dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil detail jadwal dan nama kapal
$detail = null;

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "
        SELECT j.*, k.nama_kapal
        FROM jadwal j
        JOIN kapal k ON j.id_kapal = k.id_kapal
        WHERE j.id_jadwal = ?
    ");

    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $detail = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}

$judul = 'Detail Jadwal Kapal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Detail Jadwal Kapal</h4>
        </div>

        <div class="card-body">

            <?php if ($detail): ?>

                <table class="table table-bordered">
                    <tr>
                        <th>ID Jadwal</th>
                        <td><?= htmlspecialchars($detail['id_jadwal']) ?></td>
                    </tr>

                    <tr>
                        <th>ID Kapal</th>
                        <td><?= htmlspecialchars($detail['id_kapal']) ?></td>
                    </tr>

                    <tr>
                        <th>Nama Kapal</th>
                        <td><?= htmlspecialchars($detail['nama_kapal']) ?></td>
                    </tr>

                    <tr>
                        <th>Asal</th>
                        <td><?= htmlspecialchars($detail['asal']) ?></td>
                    </tr>

                    <tr>
                        <th>Tujuan</th>
                        <td><?= htmlspecialchars($detail['tujuan']) ?></td>
                    </tr>

                    <tr>
                        <th>Tanggal</th>
                        <td><?= htmlspecialchars($detail['tanggal']) ?></td>
                    </tr>

                    <tr>
                        <th>Jam Berangkat</th>
                        <td><?= htmlspecialchars($detail['jam_berangkat']) ?></td>
                    </tr>

                    <tr>
                        <th>Jam Tiba</th>
                        <td><?= htmlspecialchars($detail['jam_tiba']) ?></td>
                    </tr>

                    <tr>
                        <th>Harga</th>
                        <td>Rp <?= number_format((float) $detail['harga'], 0, ',', '.') ?></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td><?= htmlspecialchars($detail['status']) ?></td>
                    </tr>
                </table>

            <?php else: ?>

                <div class="alert alert-warning">
                    Data jadwal tidak ditemukan.
                </div>

            <?php endif; ?>

            <a href="jadwal.php" class="btn btn-secondary">
                &larr; Kembali
            </a>

        </div>
    </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>