<?php
// admin_logout.php — Hapus session admin dan redirect ke halaman login
session_start();
session_destroy();
header('Location: admin_login.php');
exit;
