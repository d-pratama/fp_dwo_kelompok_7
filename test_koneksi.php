<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dwobtm";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("❌ Koneksi gagal: " . mysqli_connect_error());
} else {
    echo "✅ Koneksi berhasil ke database: " . $db;
}
