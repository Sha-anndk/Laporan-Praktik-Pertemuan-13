<?php
// FILE: halaman_barang.php

// 1. Panggil file koneksi dan buat objek database
require_once 'koneksi.php'; // Diganti dari include_once ke require_once (disarankan)
$db = new database(); 

// 2. Cek status login
$db->cek_login(); 

// --- 3. Logika Pagination dan Search ---
$limit = 5; // Jumlah data per halaman
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1; 
$start = ($halaman > 1) ? ($halaman * $limit) - $limit : 0; 

// Logika Pencarian (mengambil dari URL jika ada)
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
$kriteria = isset($_GET['kriteria']) ? $_GET['kriteria'] : "";

// Hitung total data menggunakan fungsi baru
$total_data = $db->hitung_total_data_barang($kriteria, $keyword);
$total_halaman = ceil($total_data / $limit);

?>