<?php
// partials_header.php — Bagian header yang sama di semua halaman (include dari index, siswa_form, siswa_status, admin_login, admin_dashboard)
if (!isset($noLayout)) {
?>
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
<?php
}
