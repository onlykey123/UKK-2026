<?php
/**
 * admin_dashboard.php — Dashboard admin: list aspirasi, filter, update status & feedback
 * Tabel: input_aspirasi (tanpa created_at), aspirasi (tanpa updated_at), siswa, kategori
 * Primary key admin = id_admin (session admin_id menyimpan id_admin)
 */
session_start();
require __DIR__ . '/config.php';

// Hanya yang sudah login (session admin_id = id_admin dari tabel admin) yang boleh akses
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

$success = null;
$error = null;

// ——— Proses update status & feedback (POST) ———
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_pelaporan'])) {
    $id_pelaporan = (int) $_POST['id_pelaporan'];
    $status = $_POST['status'] ?? 'Menunggu';
    $feedback = trim($_POST['feedback'] ?? '');

    if (!in_array($status, ['Menunggu', 'Proses', 'Selesai'], true)) {
        $status = 'Menunggu';
    }

    // Tabel aspirasi: hanya kolom status dan feedback (tanpa updated_at sesuai struktur DB)
    $stmt = $conn->prepare("UPDATE aspirasi SET status = ?, feedback = ? WHERE id_pelaporan = ?");
    $stmt->bind_param('ssi', $status, $feedback, $id_pelaporan);

    if ($stmt->execute()) {
        $success = 'Status dan umpan balik berhasil diperbarui.';
    } else {
        $error = 'Gagal memperbarui data.';
    }
    $stmt->close();
}

// ——— Filter (GET) ———
$statusFilter = $_GET['status'] ?? '';
$kategoriFilter = (int) ($_GET['id_kategori'] ?? 0);
$nisFilter = trim($_GET['nis'] ?? '');

// Ambil daftar kategori untuk dropdown filter
$kategoriList = [];
$qKat = $conn->query("SELECT id_kategori, ket_kategori FROM kategori ORDER BY ket_kategori");
while ($row = $qKat->fetch_assoc()) {
    $kategoriList[] = $row;
}

// Query list aspirasi: input_aspirasi tidak punya created_at, aspirasi tidak punya updated_at
$sql = "
    SELECT ia.id_pelaporan, ia.nis, ia.lokasi, ia.ket,
           s.kelas,
           a.status, a.feedback,
           k.ket_kategori
    FROM input_aspirasi ia
    JOIN siswa s ON s.nis = ia.nis
    JOIN aspirasi a ON a.id_pelaporan = ia.id_pelaporan
    JOIN kategori k ON k.id_kategori = ia.id_kategori
    WHERE 1=1
";
$params = [];
$types = '';

if ($statusFilter !== '') {
    $sql .= " AND a.status = ? ";
    $types .= 's';
    $params[] = $statusFilter;
}
if ($kategoriFilter > 0) {
    $sql .= " AND ia.id_kategori = ? ";
    $types .= 'i';
    $params[] = $kategoriFilter;
}
if ($nisFilter !== '') {
    $sql .= " AND ia.nis = ? ";
    $types .= 's';  // nis varchar(10) di DB
    $params[] = $nisFilter;
}

$sql .= " ORDER BY ia.id_pelaporan DESC";

if ($types !== '') {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pengaduan Sarana</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__ . '/partials_header.php'; ?>
<main>
    <section class="section">
        <div class="container">
            <h2>Dashboard Admin</h2>
            <p>Lihat list aspirasi, ubah status penyelesaian, dan berikan umpan balik. Filter per status, kategori, atau NIS siswa.</p>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php elseif ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="card" style="margin-bottom: 1rem;">
                <h3>Filter Aspirasi</h3>
                <form method="get" class="grid two-cols">
                    <div>
                        <div class="field">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="">Semua</option>
                                <option value="Menunggu" <?php if ($statusFilter === 'Menunggu') echo 'selected'; ?>>Menunggu</option>
                                <option value="Proses" <?php if ($statusFilter === 'Proses') echo 'selected'; ?>>Proses</option>
                                <option value="Selesai" <?php if ($statusFilter === 'Selesai') echo 'selected'; ?>>Selesai</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="id_kategori">Kategori</label>
                            <select id="id_kategori" name="id_kategori">
                                <option value="0">Semua</option>
                                <?php foreach ($kategoriList as $k): ?>
                                    <option value="<?php echo (int) $k['id_kategori']; ?>"
                                        <?php if ($kategoriFilter === (int) $k['id_kategori']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($k['ket_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div>
                        <div class="field">
                            <label for="nis">NIS Siswa</label>
                            <input type="text" id="nis" name="nis" value="<?php echo htmlspecialchars($nisFilter); ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">Terapkan Filter</button>
                    </div>
                </form>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIS / Kelas</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Aspirasi</th>
                        <th>Status</th>
                        <th>Umpan Balik</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <?php
                            $statusClass = 'status-menunggu';
                            if ($row['status'] === 'Proses') $statusClass = 'status-proses';
                            elseif ($row['status'] === 'Selesai') $statusClass = 'status-selesai';
                            $fb = $row['feedback'] ?? '';
                            ?>
                            <tr>
                                <td><?php echo (int) $row['id_pelaporan']; ?></td>
                                <td><?php echo htmlspecialchars($row['nis']) . ' / ' . htmlspecialchars($row['kelas']); ?></td>
                                <td><?php echo htmlspecialchars($row['ket_kategori']); ?></td>
                                <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                <td><?php echo htmlspecialchars($row['ket']); ?></td>
                                <td><span class="badge-status <?php echo $statusClass; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                <td><?php echo $fb !== '' && $fb !== null ? htmlspecialchars($fb) : '-'; ?></td>
                                <td>
                                    <form method="post" style="min-width: 200px;">
                                        <input type="hidden" name="id_pelaporan" value="<?php echo (int) $row['id_pelaporan']; ?>">
                                        <div class="field">
                                            <label>Status</label>
                                            <select name="status">
                                                <option value="Menunggu" <?php if ($row['status'] === 'Menunggu') echo 'selected'; ?>>Menunggu</option>
                                                <option value="Proses" <?php if ($row['status'] === 'Proses') echo 'selected'; ?>>Proses</option>
                                                <option value="Selesai" <?php if ($row['status'] === 'Selesai') echo 'selected'; ?>>Selesai</option>
                                            </select>
                                        </div>
                                        <div class="field">
                                            <label>Umpan Balik</label>
                                            <textarea name="feedback"><?php echo htmlspecialchars($fb ?? ''); ?></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-ghost btn-full">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">Belum ada data aspirasi.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <p style="margin-top: 0.75rem; font-size: 0.85rem; color: var(--muted);">
                <a href="admin_logout.php">Keluar dari akun admin</a>
            </p>
        </div>
    </section>
</main>
<?php include __DIR__ . '/partials_footer.php'; ?>
</body>
</html>
