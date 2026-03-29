<?php
/**
 * index.php — Halaman beranda aplikasi Pengaduan Sarana Sekolah
 * Menampilkan judul tugas, deskripsi singkat, dan link ke Form Aspirasi Siswa serta Halaman Admin
 */
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Sarana Sekolah</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            <div class="logo-badge">PS</div>
            <div class="logo-text">
                <span>Pengaduan Sarana Sekolah</span>
                <span>Aplikasi Aspirasi &amp; Umpan Balik</span>
            </div>
        </div>
        <nav class="nav">
            <a href="index.php">Beranda</a>
            <a href="siswa_form.php">Form Aspirasi Siswa</a>
            <a href="siswa_status.php">Status Aspirasi Siswa</a>
            <a href="admin_login.php">Halaman Admin</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero">
        <div class="container hero-inner">
            <div>
                <div class="pill">Judul Tugas: <strong>Pengembangan Aplikasi Pengaduan Sarana Sekolah</strong></div>
                <h1>Aspirasi siswa tersimpan rapi, progres perbaikan terlihat jelas.</h1>
                <p>
                    Aplikasi ini mendukung proses <strong>input</strong> dan <strong>output</strong> pengaduan sarana sekolah:
                    <strong>Form Aspirasi Siswa</strong> dan <strong>Umpan Balik Aspirasi</strong> untuk admin.
                </p>
                <div class="hero-actions">
                    <a href="siswa_form.php" class="btn btn-primary">Isi Form Aspirasi Siswa</a>
                    <a href="admin_login.php" class="btn btn-ghost">Masuk sebagai Admin</a>
                </div>
            </div>
            <aside class="hero-card">
                <h2>Hasil yang Diharapkan</h2>
                <ul>
                    <li>Admin: list aspirasi (per status, siswa, kategori).</li>
                    <li>Admin: ubah status dan beri umpan balik.</li>
                    <li>Siswa: lihat status dan histori aspirasi.</li>
                    <li>Siswa: pantau progres perbaikan.</li>
                </ul>
            </aside>
        </div>
    </section>

    <section class="section">
        <div class="container grid two-cols">
            <div class="card">
                <h3>Form Aspirasi Siswa</h3>
                <p>Halaman untuk siswa mengirim pengaduan/masukan sarana sekolah (NIS, kelas, kategori, lokasi, keterangan).</p>
                <ul>
                    <li>Input NIS &amp; kelas.</li>
                    <li>Pilih kategori aspirasi.</li>
                    <li>Lokasi dan keterangan.</li>
                </ul>
            </div>
            <div class="card">
                <h3>Halaman Umpan Balik Admin</h3>
                <p>Admin meninjau aspirasi, mengubah status (Menunggu/Proses/Selesai), dan memberi umpan balik.</p>
                <ul>
                    <li>Filter per status, kategori, NIS.</li>
                    <li>Update status dan feedback.</li>
                    <li>Histori per siswa.</li>
                </ul>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> Pengaduan Sarana Sekolah &mdash; Tugas P3 SPK RPL.</p>
    </div>
</footer>
</body>
</html>
