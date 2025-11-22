<?php
// FILE: proses_barang.php

include 'koneksi.php';
$dbb = new database();

// 1. AMANKAN HALAMAN DENGAN CEK LOGIN
$dbb->cek_login(); 

$action = $_GET['action'];

if ($action == "tambah") {
    
    // Ambil data POST
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    
    // --- LOGIKA UNGGAH FILE BARU ---
    $gambar_produk = null;
    
    // Cek apakah ada file yang diunggah
    if(isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['error'] === 0) {
        
        $nama_file = $_FILES['gambar_produk']['name'];
        $tmp_file = $_FILES['gambar_produk']['tmp_name'];
        
        // **!!! WAJIB: Ganti 'images/' dengan path yang benar di server Anda !!!**
        $folder_tujuan = "images/"; 
        
        // Pindahkan file dari lokasi sementara ke folder tujuan
        if(move_uploaded_file($tmp_file, $folder_tujuan . $nama_file)){
            $gambar_produk = $nama_file; // Simpan nama file untuk database
        } else {
            // Tangani jika proses pindah file gagal
            echo "<script>alert('Error: Gagal mengunggah file gambar.'); window.history.back();</script>";
            exit;
        }
    }
    // --- AKHIR LOGIKA UNGGAH FILE ---


    // KOREKSI PENTING: Panggil fungsi dengan 5 parameter
    $hasil = $dbb->tambah_data(
        $nama_barang,
        $stok,
        $harga_beli,
        $harga_jual,
        $gambar_produk // Tambahkan parameter gambar
    );

    // Cek hasilnya
    if ($hasil === true) {
        header("location:cari_data.php"); 
        exit;

    } elseif ($hasil === "duplicate") {
        // Note: Kode Barang sekarang dibuat otomatis, cek duplikat di koneksi.php
        echo "<script>
                alert('GAGAL! Data duplikat ditemukan.');
                window.history.back();
            </script>";
        exit;

    } else {
        echo "<script>
                alert('Error: Registrasi data gagal. Terjadi kesalahan.');
                window.history.back();
            </script>";
        exit;
    }

} elseif ($action == "edit") {
    
    // Ambil data POST
    $id_barang = $_GET['id_barang']; 
    $kd_barang = $_POST['kd_barang'];
    $nama_barang = $_POST['nama_barang'];
    $stok = $_POST['stok'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];

    $gambar_lama = $_POST['gambar_lama']; // Asumsi Anda mengirim gambar lama dari form edit
    $gambar_baru = null;

    // --- LOGIKA EDIT FILE (Jika ada file baru, hapus yang lama) ---
    if(isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['error'] === 0) {
        
        $nama_file_baru = $_FILES['gambar_produk']['name'];
        $tmp_file = $_FILES['gambar_produk']['tmp_name'];
        $folder_tujuan = "images/"; 
        
        // Pindahkan file baru
        if(move_uploaded_file($tmp_file, $folder_tujuan . $nama_file_baru)){
            $gambar_baru = $nama_file_baru; 
            
            // Hapus file lama jika ada dan bukan default
            if(!empty($gambar_lama) && file_exists($folder_tujuan . $gambar_lama)) {
                unlink($folder_tujuan . $gambar_lama);
            }

        } else {
            echo "<script>alert('Error: Gagal mengunggah file gambar baru.'); window.history.back();</script>";
            exit;
        }
    } else {
        // Jika tidak ada file baru diunggah, gunakan nama file yang lama
        $gambar_baru = $gambar_lama;
    }
    // --- AKHIR LOGIKA EDIT FILE ---

    
    // KOREKSI PENTING: Panggil fungsi edit dengan 7 parameter (termasuk $gambar_baru)
    $hasil = $dbb->edit(
        $id_barang,      
        $kd_barang,    
        $nama_barang,   
        $stok,
        $harga_beli,
        $harga_jual,
        $gambar_baru // Tambahkan parameter gambar
    );

    if ($hasil === true) {
        header("location:cari_data.php"); 
        exit;

    } elseif ($hasil === "duplicate") {
        echo "<script>
                alert('GAGAL! Kode Barang (".$kd_barang.") sudah ada. Gagal mengubah data.');
                window.history.back();
            </script>";
        exit;

    } else {
        echo "<script>
                alert('Error: Gagal mengubah data.');
                window.history.back();
            </script>";
        exit;
    }

} elseif ($action == "delete") {
    
    // --- LOGIKA DELETE FILE ---
    $id_barang = $_GET['id_barang'];
    
    // 1. Ambil nama file gambar lama dari database
    $data_barang = $dbb->tampil_edit($id_barang);
    $gambar_lama = $data_barang[0]['gambar_produk'] ?? null;
    $folder_tujuan = "images/"; 
    
    // 2. Hapus data dari database
    $dbb->delete($id_barang);
    
    // 3. Hapus file fisik (jika ada)
    if(!empty($gambar_lama) && file_exists($folder_tujuan . $gambar_lama)) {
        unlink($folder_tujuan . $gambar_lama);
    }
    // --- AKHIR LOGIKA DELETE FILE ---
    
    // Redirect ke halaman tampil.php
    header("location:cari_data.php"); 
    exit;
}

?>