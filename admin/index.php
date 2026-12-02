<?php
session_start();

// Jika belum login → pindah ke login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Jika sudah login → langsung ke dashboard
header("Location: dashboard.php");
exit;
