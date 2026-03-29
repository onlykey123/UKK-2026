<?php
/**
 * siswa_status.php — Halaman Status & Histori Aspirasi Siswa
 * Menampilkan aspirasi per NIS dari: input_aspirasi + aspirasi + kategori
 * DB: input_aspirasi tanpa created_at; aspirasi tanpa updated_at; nis varchar(10)
 */
require __DIR__ . '/config.php';

$nis = trim((string) ($_GET['nis'] ?? ''));
$data = [];
$siswa = null;

if ($nis !== '') {
    // Cek apakah siswa ada di tabel siswa (nis, kelas)
    $stmtS = $conn->prepare("SELECT nis, kelas FROM siswa WHERE nis = ?");
    $stmtS->bind_param('s', $nis);
    $stmtS->execute();
    $siswa = $stmtS->get_result()->fetch_assoc();
    $stmtS->close();

    // Ambil semua aspirasi siswa ini: join input_aspirasi, aspirasi, kategori (tanpa created_at/updated_at)
    $stmt = $conn->prepare("
        SELECT ia.id_pelaporan, ia.lokasi, ia.ket,
               a.status, a.feedback,
               k.ket_kategori
        FROM input_aspirasi ia
        JOIN aspirasi a ON a.id_pelaporan = ia.id_pelaporan
        JOIN kategori k ON k.id_kategori = ia.id_kategori
        WHERE ia.nis = ?
        ORDER BY ia.id_pelaporan DESC
    ");
    $stmt->bind_param('s', $nis);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Aspirasi Siswa</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__ . '/partials_header.php'; ?>
<main>
    <section class="section">
        <div class="container">
            <h2>Status &amp; Histori Aspirasi Siswa</h2>
            <p>Masukkan NIS untuk melihat daftar aspirasi, status penyelesaian, dan umpan balik.</p>

            <form method="get" style="max-width: 320px; margin-bottom: 1rem;">
                <div class="field">
                    <label for="nis">NIS</label>
                    <input type="text" id="nis" name="nis" maxlength="10" value="<?php echo htmlspecialchars($nis); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Tampilkan Histori</button>
            </form>

            <?php if ($nis !== '' && !$siswa): ?>
                <div class="alert alert-error">Data siswa dengan NIS tersebut belum ditemukan.</div>
            <?php endif; ?>

            <?php if ($siswa): ?>
                <div class="card" style="margin-bottom: 1rem;">
                    <h3>Identitas Siswa</h3>
                    <p>NIS: <strong><?php echo htmlspecialchars($siswa['nis']); ?></strong><br>
                       Kelas: <strong><?php echo htmlspecialchars($siswa['kelas']); ?></strong></p>
                </div>
            <?php endif; ?>

            <?php if ($data): ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Aspirasi</th>
                            <th>Status</th>
                            <th>Umpan Balik</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($data as $row): ?>
                            <?php
                            $statusClass = 'status-menunggu';
                            if ($row['status'] === 'Proses') $statusClass = 'status-proses';
                            elseif ($row['status'] === 'Selesai') $statusClass = 'status-selesai';
                            $fb = $row['feedback'] ?? '';
                            ?>
                            <tr>
                                <td><?php echo (int) $row['id_pelaporan']; ?></td>
                                <td><?php echo htmlspecialchars($row['ket_kategori']); ?></td>
                                <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                <td><?php echo htmlspecialchars($row['ket']); ?></td>
                                <td><span class="badge-status <?php echo $statusClass; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                <td><?php echo ($fb !== '' && $fb !== null) ? htmlspecialchars($fb) : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($nis !== '' && $siswa): ?>
                <div class="card">
                    <p>Belum ada aspirasi yang dikirim oleh siswa ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/partials_footer.php'; ?>
</body>
</html>
