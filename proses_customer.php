<?php
// File: proses_customer.php

include_once 'koneksi.php';
$dbb = new database();
$dbb->cek_login(); 

$action = @$_GET['action'];
$id = @$_GET['id'];

if ($action == "tambah") {
    // Ambil data POST dari formulir tambah_customer.php
    $nik = $_POST['nik_customer'];
    $nama = $_POST['nama_customer'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telepon'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Panggil fungsi tambah_data_customer
    $hasil = $dbb->tambah_data_customer($nik, $nama, $jk, $alamat, $telp, $email, $pass);

    if ($hasil === true) {
        header("location:tampil_customer.php?pesan=sukses_tambah");
    } elseif ($hasil === "duplicate") {
        header("location:tambah_customer.php?pesan=duplikat");
    } else {
        header("location:tambah_customer.php?pesan=gagal_tambah");
    }
    exit;
    
} elseif ($action == "delete" && !empty($id)) {
    // Tambahkan fungsi delete_customer() di koneksi.php nanti
    $hasil = $dbb->delete_customer($id); 

    if ($hasil) {
        header("location:tampil_customer.php?pesan=sukses_hapus");
    } else {
        header("location:tampil_customer.php?pesan=gagal_hapus");
    }
    exit;
}
elseif ($action == "edit") {
    $id = $_POST['id_customer'];
    $nik = $_POST['nik_customer'];
    $nama = $_POST['nama_customer'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['telepon'];
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $hasil = $dbb->edit($id, $nik, $nama, $jk, $alamat, $telp, $email, $pass);
    
    if ($hasil) {
        header("location:tampil_customer.php?pesan=sukses_edit");
    } else {
        header("location:edit_customer.php?id=$id&pesan=gagal_edit");
    }
    exit;
}
?>