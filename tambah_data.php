<?php
// FILE: tambah_data.php
include_once 'koneksi.php';
$dbb = new database();

// 1. AMANKAN HALAMAN DENGAN CEK LOGIN
$dbb->cek_login(); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Data</title>
</head>
<body>
    <h3>Form Tambah Data Barang</h3>
    <hr>
    
        <form method="post" action="proses_barang.php?action=tambah" enctype="multipart/form-data">
        <table>
            <tr>
                <td>Nama Barang</td>
                <td>:</td>
                <td><input type="text" name="nama_barang" required></td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input type="number" name="stok" required></td>
            </tr>
            <tr>
                <td>Harga Beli</td>
                <td>:</td>
                <td><input type="number" name="harga_beli" required></td>
            </tr>
            <tr>
                <td>Harga Jual</td>
                <td>:</td>
                <td><input type="number" name="harga_jual" required></td>
            </tr>
            
                        <tr>
                <td>Gambar Produk</td>
                <td>:</td>
                <td><input type="file" name="gambar_produk" required></td>
            </tr>
            
            <tr>
                <td></td>
                <td></td>
                <td><input type="submit" name="tombol" value="Simpan"></td>
            </tr>
        </table>
    </form>
</body>
</html><?php
