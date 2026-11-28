<?php
// ============================================================
// ujian_kompetensi/jadwal_tambah.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENAMBAH jadwal baru.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk mengisi dropdown (SELECT).
//   3. Tampilkan form: pilih kapal (dropdown), asal, tujuan, tanggal
//      (type=date), jam_berangkat, jam_tiba (type=time), harga, status.
//   4. Validasi: kapal wajib dipilih, tanggal & jam wajib diisi.
//   5. Saat submit (POST), jalankan INSERT (prepared statement),
//      lalu arahkan kembali ke jadwal.php?status=simpan.
//
// Contoh pola: lihat contoh.php (bagian form tambah + dropdown).
// ============================================================
require_once 'config/database.php';

// Mengambil daftar kapal
$query = mysqli_query($koneksi, "SELECT * FROM kapal ORDER BY nama_kapal ASC");
?>
<?php
require_once 'config/database.php';

// Proses simpan jadwal
if (isset($_POST['simpan'])) {
    $id_kapal = $_POST['id_kapal'];
    $asal = $_POST['asal'];
    $tujuan = $_POST['tujuan'];
    $tanggal = $_POST['tanggal'];
    $jam_berangkat = $_POST['jam_berangkat'];
    $jam_tiba = $_POST['jam_tiba'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO jadwal
    (id_kapal, asal, tujuan, tanggal, jam_berangkat, jam_tiba, harga, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "isssssss",
        $id_kapal, $asal, $tujuan, $tanggal,
        $jam_berangkat, $jam_tiba, $harga, $status
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: jadwal.php?status=simpan");
        exit;
    } else {
        $error = "Gagal menyimpan jadwal!";
    }
}

// Mengambil data kapal
$query = mysqli_query($koneksi, "SELECT * FROM kapal ORDER BY nama_kapal ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal Kapal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
        }

        .container {
            max-width: 600px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: #1e293b;
        }

        .form-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #084298;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #0d6efd;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Jadwal Kapal</h2>

    <div class="form-box">

        <?php if (isset($error)) echo $error; ?>

        <form method="POST">

            <label>Nama Kapal</label>
            <select name="id_kapal" required>
                <option value="">-- Pilih Kapal --</option>
                <?php while ($kapal = mysqli_fetch_assoc($query)) { ?>
                    <option value="<?= $kapal['id_kapal']; ?>">
                        <?= htmlspecialchars($kapal['nama_kapal']); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Asal</label>
            <input type="text" name="asal" required>

            <label>Tujuan</label>
            <input type="text" name="tujuan" required>

            <label>Tanggal</label>
            <input type="date" name="tanggal" required>

            <label>Jam Berangkat</label>
            <input type="time" name="jam_berangkat" required>

            <label>Jam Tiba</label>
            <input type="time" name="jam_tiba" required>

            <label>Harga</label>
            <input type="number" name="harga" min="0" required>

            <label>Status</label>
            <select name="status" required>
                <option value="terjadwal">Terjadwal</option>
                <option value="berangkat">Berangkat</option>
                <option value="selesai">Selesai</option>
                <option value="batal">Batal</option>
            </select>

            <button type="submit" name="simpan">Simpan Jadwal</button>

        </form>

        <a href="jadwal.php" class="kembali">← Kembali ke Penjadwalan</a>

    </div>
</div>

</body>
</html>