<?php
// FILE: autocomplete_data.php

include_once("koneksi.php");
$dbb = new database();

// Pastikan header JSON agar dibaca dengan benar oleh Javascript
header('Content-Type: application/json');

// Ambil parameter dari JQuery UI
$kriteria = $_GET['kriteria'] ?? 'nama_barang';
$keyword  = $_GET['term'] ?? ''; // 'term' adalah parameter default JQuery UI

$results = [];

if (!empty($keyword)) {
    // Panggil fungsi tampil_data
    // PENTING: Pastikan query di dalam fungsi tampil_data() menggunakan "LIKE '$keyword%'" 
    // (tanda % hanya di belakang) agar pencarian sesuai awalan kata.
    $data_barang = $dbb->tampil_data($kriteria, $keyword);
    
    // Cek apakah data_barang ada isinya dan berupa array
    if (is_array($data_barang)) {
        foreach ($data_barang as $item) {
            $label = "";
            
            // Format label: Nama (Kode) atau Kode - Nama
            if ($kriteria == 'nama_barang') {
                $label = $item['nama_barang'] . " (" . $item['kd_barang'] . ")";
            } else { 
                $label = $item['kd_barang'] . " - " . $item['nama_barang'];
            }
            
            $results[] = [
                'label' => $label,           // Teks yang muncul di daftar saran
                'value' => $item[$kriteria]  // Teks yang masuk ke input box saat diklik
            ];
        }
    }
}

// Kirim output JSON ke Javascript
echo json_encode($results);
?>