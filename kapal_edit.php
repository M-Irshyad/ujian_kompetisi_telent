<?php
require_once 'config/database.php';

$error = '';

// 1. Ambil id dari URL (GET) atau form (POST)
$id = $_GET['id'] ?? ($_POST['id_kapal'] ?? '');

if (!ctype_digit($id)) {
    header('Location: kapal.php');
    exit;
}

// 2. Ambil data kapal dari database
$stmt = mysqli_prepare($koneksi, "SELECT * FROM kapal WHERE id_kapal = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$kapal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$kapal) {
    header('Location: kapal.php');
    exit;
}

// 3. Proses saat form disubmit (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_kapal = trim($_POST['kode_kapal'] ?? '');
    $nama_kapal = trim($_POST['nama_kapal'] ?? '');
    $jenis      = trim($_POST['jenis'] ?? '');
    $kapasitas  = (int) ($_POST['kapasitas'] ?? 0);
    $status     = $_POST['status'] ?? 'aktif';

    // Tampilkan kembali isian pengguna kalau ada error
    $kapal['kode_kapal'] = $kode_kapal;
    $kapal['nama_kapal'] = $nama_kapal;
    $kapal['jenis']      = $jenis;
    $kapal['kapasitas']  = $kapasitas;
    $kapal['status']     = $status;

    // Validasi
    if ($kode_kapal === '' || $nama_kapal === '') {
        $error = 'Kode kapal dan nama kapal wajib diisi.';
    } elseif (!in_array($status, ['aktif', 'perbaikan', 'nonaktif'])) {
        $error = 'Status tidak valid.';
    } elseif ($kapasitas < 0) {
        $error = 'Kapasitas tidak boleh negatif.';
    } else {
        // Cek kode_kapal tidak dipakai kapal lain (kolom ini unik)
        $cek = mysqli_prepare($koneksi,
            "SELECT COUNT(*) FROM kapal WHERE kode_kapal = ? AND id_kapal <> ?");
        mysqli_stmt_bind_param($cek, 'si', $kode_kapal, $id);
        mysqli_stmt_execute($cek);
        mysqli_stmt_bind_result($cek, $jumlah);
        mysqli_stmt_fetch($cek);
        mysqli_stmt_close($cek);

        if ($jumlah > 0) {
            $error = 'Kode kapal sudah dipakai kapal lain.';
        } else {
            // 4. UPDATE dengan prepared statement
            $update = mysqli_prepare($koneksi,
                "UPDATE kapal
                 SET kode_kapal = ?, nama_kapal = ?, jenis = ?, kapasitas = ?, status = ?
                 WHERE id_kapal = ?");
            mysqli_stmt_bind_param($update, 'sssisi',
                $kode_kapal, $nama_kapal, $jenis, $kapasitas, $status, $id);

            if (mysqli_stmt_execute($update)) {
                header('Location: kapal.php?status=simpan');
                exit;
            }
            $error = 'Gagal menyimpan perubahan.';
        }
    }
}
?>

<?php include 'partials/header.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Edit Kapal</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form method="POST">
                <input type="hidden" name="id_kapal" value="<?= (int) $kapal['id_kapal'] ?>">

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Kode Kapal</label>
                        <input type="text" name="kode_kapal" maxlength="10" class="form-control"
                               value="<?= htmlspecialchars($kapal['kode_kapal']) ?>">
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Nama Kapal</label>
                        <input type="text" name="nama_kapal" maxlength="50" class="form-control"
                               value="<?= htmlspecialchars($kapal['nama_kapal']) ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Jenis</label>
                        <input type="text" name="jenis" maxlength="20" class="form-control"
                               value="<?= htmlspecialchars($kapal['jenis']) ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Kapasitas</label>
                        <input type="number" name="kapasitas" min="0" class="form-control"
                               value="<?= (int) $kapal['kapasitas'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['aktif', 'perbaikan', 'nonaktif'] as $s): ?>
                                <option value="<?= $s ?>" <?= $kapal['status'] === $s ? 'selected' : '' ?>>
                                    <?= $s ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="kapal.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>