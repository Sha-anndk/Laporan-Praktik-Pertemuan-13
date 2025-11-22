<?php
include_once 'koneksi.php';
$dbb = new database();

$username = $_POST['username'];
$password = $_POST['password'];

// Panggil method login()
if ($dbb->login($username, $password)) {
    // Login berhasil, arahkan ke halaman cari data

    header("location:cari_data.php?pesan=Selamat%20Datang"); // Sesuai dengan URL target di slide 
} else {
    // Login gagal
    header("location:index.php?pesan=gagal");
}
// Tidak perlu mysqli_close() karena koneksi ditutup secara otomatis
?>
