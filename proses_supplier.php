<?php
// File: proses_supplier.php

include_once 'koneksi.php';
$dbb = new database();
$dbb->cek_login(); 

$action = @$_GET['action'];
$id = @$_GET['id'];

if ($action == "tambah") {
    // Ambil data POST dari formulir tambah_supplier.php
    $nama = $_POST['nama_supplier'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telepon'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Panggil fungsi tambah_data_supplier
    $hasil = $dbb->tambah_data_supplier($nama, $alamat, $telp, $email, $pass);

    if ($hasil === true) {
        header("location:tampil_supplier.php?pesan=sukses_tambah");
    } elseif ($hasil === "duplicate") {
        header("location:tambah_supplier.php?pesan=duplikat");
    } else {
        header("location:tambah_supplier.php?pesan=gagal_tambah");
    }
    exit;
    
} elseif ($action == "delete" && !empty($id)) {
    // Tambahkan fungsi delete_supplier() di koneksi.php nanti
    $hasil = $dbb->delete_supplier($id); 
    
    if ($hasil) {
        header("location:tampil_supplier.php?pesan=sukses_hapus");
    } else {
        header("location:tampil_supplier.php?pesan=gagal_hapus");
    }
    exit;
}

elseif ($action == "edit") {
    $id = $_POST['id_supplier'];
    $nama = $_POST['nama_supplier'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telepon'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $hasil = $dbb->edit_supplier($id, $nama, $alamat, $telp, $email, $pass);
    
    if ($hasil) {
        header("location:tampil_supplier.php?pesan=sukses_edit");
    } else {
        header("location:edit_supplier.php?id=$id&pesan=gagal_edit");
    }
    exit;
}
?>