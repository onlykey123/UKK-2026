<?php
/**
 * siswa_form.php — Halaman Form Aspirasi Siswa
 * Input disimpan ke: siswa (nis, kelas), input_aspirasi (id_pelaporan, nis, id_kategori, lokasi, ket), aspirasi (id_pelaporan, status, feedback)
 * Struktur DB: input_aspirasi tanpa created_at; aspirasi tanpa updated_at; nis varchar(10)
 */
require __DIR__ . '/config.php';

$success = null;
$error = null;

// Ambil daftar kategori untuk dropdown (tabel kategori: id_kategori, ket_kategori)
$kategori = [];
$qKat = $conn->query("SELECT id_kategori, ket_kategori FROM kategori ORDER BY ket_kategori");
if ($qKat) {
    while ($row = $qKat->fetch_assoc()) {
        $kategori[] = $row;
    }
}

// Proses kirim form (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = trim((string) ($_POST['nis'] ?? ''));      // nis varchar(10) di DB
    $kelas = trim($_POST['kelas'] ?? '');
    $id_kategori = (int) ($_POST['id_kategori'] ?? 0);
    $lokasi = trim($_POST['lokasi'] ?? '');
    $ket = trim($_POST['ket'] ?? '');

    if ($nis === '' || $kelas === '' || $id_kategori === 0 || $lokasi === '' || $ket === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        // Siswa: nis (PK), kelas — ON DUPLICATE KEY update kelas
        $stmtSiswa = $conn->prepare("INSERT INTO siswa (nis, kelas) VALUES (?, ?) ON DUPLICATE KEY UPDATE kelas = VALUES(kelas)");
        $stmtSiswa->bind_param('ss', $nis, $kelas);
        $stmtSiswa->execute();
        $stmtSiswa->close();

        // input_aspirasi: hanya id_pelaporan, nis, id_kategori, lokasi, ket (tanpa created_at)
        $stmt = $conn->prepare("INSERT INTO input_aspirasi (nis, id_kategori, lokasi, ket) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('siss', $nis, $id_kategori, $lokasi, $ket);

        if ($stmt->execute()) {
            $id_pelaporan = $stmt->insert_id;
            $stmt->close();

            // aspirasi: id_pelaporan, status, feedback (feedback boleh NULL; tanpa updated_at)
            $stmt2 = $conn->prepare("INSERT INTO aspirasi (id_pelaporan, status, feedback) VALUES (?, 'Menunggu', NULL)");
            $stmt2->bind_param('i', $id_pelaporan);
            $stmt2->execute();
            $stmt2->close();

            $success = 'Aspirasi berhasil dikirim. Simpan NIS Anda untuk melihat status dan histori.';
        } else {
            $error = 'Terjadi kesalahan saat menyimpan aspirasi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Aspirasi Siswa</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__ . '/partials_header.php'; ?>
<main>
    <section class="section">
        <div class="container dashboard-grid">
            <div>
                <h2>Form Aspirasi Siswa</h2>
                <p>Gunakan form ini untuk menyampaikan pengaduan atau masukan terkait sarana dan prasarana sekolah.</p>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="field">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" name="nis" maxlength="10" placeholder="Contoh: 12345" required>
                    </div>
                    <div class="field">
                        <label for="kelas">Kelas</label>
                        <input type="text" id="kelas" name="kelas" maxlength="10" placeholder="Contoh: XII RPL 1" required>
                    </div>
                    <div class="field">
                        <label for="id_kategori">Kategori Aspirasi</label>
                        <select id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori as $k): ?>
                                <option value="<?php echo (int) $k['id_kategori']; ?>">
                                    <?php echo htmlspecialchars($k['ket_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="lokasi">Lokasi Sarana</label>
                        <input type="text" id="lokasi" name="lokasi" maxlength="50" placeholder="Contoh: Lab Komputer 1" required>
                    </div>
                    <div class="field">
                        <label for="ket">Keterangan</label>
                        <textarea id="ket" name="ket" maxlength="255" placeholder="Tuliskan keluhan atau masukan Anda" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Kirim Aspirasi</button>
                </form>
            </div>

            <div class="card">
                <h3>Histori Aspirasi Anda</h3>
                <p>Masukkan NIS untuk melihat daftar aspirasi beserta status dan umpan balik.</p>
                <form action="siswa_status.php" method="get">
                    <div class="field">
                        <label for="nis_cari">NIS</label>
                        <input type="text" id="nis_cari" name="nis" maxlength="10" required>
                    </div>
                    <button type="submit" class="btn btn-ghost btn-full">Lihat Status &amp; Histori</button>
                </form>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/partials_footer.php'; ?>
</body>
</html>
