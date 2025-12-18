<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

$username_benar = "admin";
$password_benar = "admin";

if ($username == $username_benar && $password == $password_benar) {

    // Simpan ke session agar bisa dipakai di dashboard
    $_SESSION['username'] = $username;

    echo "<script>
            alert('Login Berhasil!');
            document.location.href = 'index.php';
          </script>";

} else {

    echo "<script>
            alert('Login Gagal! Username/Password salah.');
            document.location.href = 'login.html';
          </script>";
}
?>
