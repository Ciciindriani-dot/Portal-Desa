<?php
$host = 'localhost';
$user = 'root'; // sesuaikan
$pass = '';     // sesuaikan
$db   = 'portal_berita'; // sesuaikan

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("conn gagal: " . $conn->connect_error);
}
