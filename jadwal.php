<?php
//menghubungkan dengan file database
require_once 'config/database.php';

$query = "SELECT 
            jadwal.id_jadwal,
            kapal.nama_kapal,
            jadwal.tanggal,
            jadwal.asal,
            jadwal.tujuan,
            jadwal.jam_berangkat,
            jadwal.jam_tiba,
            jadwal.harga,
            jadwal.status
          FROM jadwal
          JOIN kapal ON jadwal.id_kapal = kapal.id_kapal
          ORDER BY jadwal.tanggal DESC";
          //join kapan on itu menggambungkan 2 table

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query gagal: " . htmlspecialchars(mysqli_error($koneksi)));
}

require_once 'partials/header.php';
?>

<div class="container mt-4">

    <h2>Daftar Jadwal Kapal</h2>

    <a href="jadwal_tambah.php" class="btn btn-primary mb-3">
        + Tambah Jadwal
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">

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
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                //menampilkan data / mengulang data dari db sampai semuanya di tampilkan.
                while ($data = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['nama_kapal']); ?></td>
                        <td><?= htmlspecialchars($data['tanggal']); ?></td>
                        <td><?= htmlspecialchars($data['asal']); ?></td>
                        <td><?= htmlspecialchars($data['tujuan']); ?></td>
                        <td><?= htmlspecialchars($data['jam_berangkat']); ?></td>
                        <td><?= htmlspecialchars($data['jam_tiba']); ?></td>
                        <td>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars($data['status']); ?></td>
                        <td>
                            <a href="jadwal_detail.php?id=<?= (int)$data['id_jadwal']; ?>"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                <?php if (mysqli_num_rows($result) == 0) { ?>
                    <tr>
                        <td colspan="10" class="text-center">
                            Belum ada data jadwal.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

</div>

<?php require_once 'partials/footer.php'; ?>
