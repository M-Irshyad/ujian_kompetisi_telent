<?php
require_once 'config/database.php';

$error = '';

// ---------- PROSES POST (saat tombol "Ya, Hapus" ditekan) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_kapal'] ?? '';

    if (!ctype_digit($id)) {
        header('Location: kapal.php');
        exit;
    }

    // 3. Cek dulu apakah kapal sudah dipakai di jadwal
    $cek = mysqli_prepare($koneksi, "SELECT COUNT(*) FROM jadwal WHERE id_kapal = ?");
    mysqli_stmt_bind_param($cek, 'i', $id);
    mysqli_stmt_execute($cek);
    mysqli_stmt_bind_result($cek, $jumlah);
    mysqli_stmt_fetch($cek);
    mysqli_stmt_close($cek);

    if ($jumlah > 0) {
        // 4. Tolak
        $error = 'Kapal tidak bisa dihapus karena sudah dipakai di ' . $jumlah . ' jadwal.';
    } else {
        // 5. Baru DELETE
        $hapus = mysqli_prepare($koneksi, "DELETE FROM kapal WHERE id_kapal = ?");
        mysqli_stmt_bind_param($hapus, 'i', $id);

        if (mysqli_stmt_execute($hapus)) {
            header('Location: kapal.php?status=simpan');
            exit;
        }
        $error = 'Gagal menghapus data.';
    }
} else {
    // ---------- 1. Ambil id dari $_GET['id'] ----------
    $id = $_GET['id'] ?? '';
    if (!ctype_digit($id)) {
        header('Location: kapal.php');
        exit;
    }
}

// Ambil data kapal untuk ditampilkan di konfirmasi
$stmt = mysqli_prepare($koneksi, "SELECT * FROM kapal WHERE id_kapal = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$kapal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$kapal) {
    header('Location: kapal.php');
    exit;
}
?>

<?php include 'partials/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Hapus Kapal</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <!-- 2. Konfirmasi -->
            <p class="fs-5">
                Yakin hapus kapal
                <strong><?= htmlspecialchars($kapal['nama_kapal']) ?></strong>?
            </p>

          <?php if (!$error): ?>
    <form method="POST">
        <input type="hidden" name="id_kapal" value="<?= (int) $kapal['id_kapal'] ?>">
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        <a href="kapal.php" class="btn btn-secondary">Batal</a>
    </form>
<?php else: ?>
    <a href="kapal.php" class="btn btn-secondary">Kembali</a>
<?php endif; ?>

<?php include 'partials/footer.php'; ?>