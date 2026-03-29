<?php
/**
 * config.php — Koneksi ke database pengaduan_sarana
 * Digunakan di semua halaman yang butuh akses DB (siswa_form, siswa_status, admin_login, admin_dashboard)
 */

$host = 'localhost';   // Server MySQL (biasanya localhost di XAMPP)
$user = 'root';        // User MySQL default XAMPP
$pass = '';            // Password MySQL (kosong default XAMPP)
$db   = 'pengaduan_sarana';  // Nama database sesuai struktur di phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');  // Agar teks Indonesia (UTF-8) terbaca benar
