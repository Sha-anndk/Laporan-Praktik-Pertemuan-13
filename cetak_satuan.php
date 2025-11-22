<?php
include('koneksi.php');
$db = new database();
$db->cek_login();

$item = false;
$error_msg = "";

// 1. Cek apakah ada 'kd_barang' di URL
if (isset($_GET['kd_barang']) && !empty($_GET['kd_barang'])) {
    
    $kd_barang = $_GET['kd_barang'];
    
    // 2. Panggil fungsi baru dari koneksi.php
    $item = $db->ambil_data_by_kd_barang($kd_barang);
    
    if (!$item) {
        $error_msg = "Data barang dengan Kode '$kd_barang' tidak ditemukan.";
    }

} else {
    $error_msg = "Error: Tidak ada Kode Barang yang dipilih.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Detail Barang - <?php echo htmlspecialchars($kd_barang ?? 'Error'); ?></title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { 
            width: 400px; 
            border: 1px solid #000; 
            padding: 15px;
        }
        h2 { text-align: center; }
        /* Sembunyikan tombol saat print */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 15px;">
        <button onclick="window.close()">Tutup</button>
    </div>

    <?php
    // 3. Tampilkan data jika berhasil ditemukan
    if ($item): 
    ?>
        <div class="container">
            <h2>Laporan Detail Data Barang</h2>
            <hr>
            <table>
                <tr>
                    <td style="width: 120px;">Kode Barang</td>
                    <td>: <?php echo htmlspecialchars($item['kd_barang']); ?></td>
                </tr>
                <tr>
                    <td>Nama Barang</td>
                    <td>: <?php echo htmlspecialchars($item['nama_barang']); ?></td>
                </tr>
                <tr>
                    <td>Stok</td>
                    <td>: <?php echo number_format($item['stok']); ?></td>
                </tr>
                <tr>
                    <td>Harga Beli</td>
                    <td>: Rp <?php echo number_format($item['harga_beli']); ?></td>
                </tr>
                <tr>
                    <td>Harga Jual</td>
                    <td>: Rp <?php echo number_format($item['harga_jual']); ?></td>
                </tr>
                <tr>
                    <td>Keuntungan</td>
                    <td>: Rp <?php echo number_format($item['keuntungan']); ?></td>
                </tr>
            </table>
        </div>
        
        <script>
            window.print();
        </script>

    <?php
    // 5. Tampilkan pesan error jika data tidak ditemukan
    else:
    ?>
        <h2>Error</h2>
        <p><?php echo $error_msg; ?></p>
        <p>Silakan tutup tab ini dan coba lagi.</p>

    <?php endif; ?>

</body>
</html>