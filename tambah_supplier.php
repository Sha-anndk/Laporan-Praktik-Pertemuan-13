<?php
// File: tambah_supplier.php (Buat file baru ini)
include_once 'koneksi.php';
$dbb = new database();
$dbb->cek_login(); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Data Supplier</title>
</head>
<body>
    <h3>Form Tambah Data Supplier</h3>
    <hr>
    <form method="post" action="proses_supplier.php?action=tambah">
        <table>
            <tr>
                <td>Nama Supplier</td>
                <td>:</td>
                <td><input type="text" name="nama_supplier" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><textarea name="alamat" required></textarea></td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>:</td>
                <td><input type="text" name="telepon" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input type="submit" name="tombol" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html>