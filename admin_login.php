<?php
/**
 * admin_login.php — Halaman login admin
 * Mengecek username & password dari tabel admin (kolom: id_admin, username, password)
 */
session_start();           // Mulai session untuk menyimpan data login
require __DIR__ . '/config.php';  // Sambungkan ke database

$error = null;  // Pesan error akan diisi jika login gagal

// Cek apakah form login dikirim (method POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');  // Ambil username, buang spasi
    $password = trim($_POST['password'] ?? '');   // Ambil password

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Query: ambil data admin by username (kolom PK = id_admin sesuai struktur DB)
        $stmt = $conn->prepare("SELECT id_admin, username, password FROM admin WHERE username = ?");
        $stmt->bind_param('s', $username);  // 's' = string, aman dari SQL injection
        $stmt->execute();
        $res = $stmt->get_result();
        $admin = $res->fetch_assoc();
        $stmt->close();

        // Cocokkan password (di sini plain text; untuk production pakai password_verify + hash)
        if ($admin && $password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id_admin'];       // Simpan id_admin ke session
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin_dashboard.php');  // Redirect ke dashboard
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include __DIR__ . '/partials_header.php'; ?>
<main>
    <section class="section">
        <div class="container" style="max-width: 420px;">
            <h2>Login Admin</h2>
            <p>Masuk sebagai admin untuk mengelola aspirasi, memberi umpan balik, dan memperbarui status penyelesaian.</p>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Masuk</button>
            </form>
        </div>
    </section>
</main>
<?php include __DIR__ . '/partials_footer.php'; ?>
</body>
</html>
