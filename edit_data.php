<?php
// FILE: edit_data.php
include_once 'koneksi.php';
$dbb = new database();

// 1. AMANKAN HALAMAN DENGAN CEK LOGIN
$dbb->cek_login(); 

// Ambil ID barang dari URL
if(!isset($_GET['id_barang']) || empty($_GET['id_barang'])) {
    die("Error: ID Barang tidak ditemukan.");
}
$id_barang = $_GET['id_barang'];

// Panggil method tampil_edit()
// Asumsi: tampil_edit() mengembalikan array dari satu baris data
$data_edit = $dbb->tampil_edit($id_barang);

// Pastikan data ditemukan sebelum melanjutkan
if (empty($data_edit)) {
    die("Error: Data barang dengan ID tersebut tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Data</title>
    <style>
        .current-image img { max-width: 100px; height: auto; border: 1px solid #ccc; padding: 5px; display: block; }
    </style>
</head>
<body>
    <h3>Form Edit Data Barang</h3>
    <hr>
    
        <form method="post" action="proses_barang.php?action=edit&id_barang=<?php echo $id_barang; ?>" enctype="multipart/form-data">
        <?php foreach($data_edit as $d){ ?>
        <table>
            
            <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($d['gambar_produk'] ?? ''); ?>">

            <tr>
                <td>Kode Barang</td>
                <td>:</td>
                <td><input type="text" name="kd_barang" value="<?php echo $d['kd_barang']; ?>" required readonly></td>
            </tr>
            <tr>
                <td>Nama Barang</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama_barang" value="<?php echo $d['nama_barang']; ?>" required>
                </td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input type="number" name="stok" value="<?php echo $d['stok']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Beli</td>
                <td>:</td>
                <td><input type="number" name="harga_beli" value="<?php echo $d['harga_beli']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Jual</td>
                <td>:</td>
                <td><input type="number" name="harga_jual" value="<?php echo $d['harga_jual']; ?>" required></td>
            </tr>

            <tr>
                <td>Gambar Saat Ini</td>
                <td>:</td>
                <td class="current-image">
                    <?php if (!empty($d['gambar_produk'])): ?>
                        <img src="images/<?php echo htmlspecialchars($d['gambar_produk']); ?>" alt="Gambar Produk">
                        <small><?php echo htmlspecialchars($d['gambar_produk']); ?></small>
                    <?php else: ?>
                        <small>Tidak ada gambar</small>
                    <?php endif; ?>
                </td>
            </tr>

            <tr>
                <td>Ganti Gambar</td>
                <td>:</td>
                <td>
                    <input type="file" name="gambar_produk" accept="image/*">
                    <small>Pilih file baru jika ingin mengganti gambar.</small>
                </td>
            </tr>
            
            <tr>
                <td></td>
                <td></td>
                <td>
                    <input type="submit" name="tombol" value="Ubah">
                    <a href="cari_data.php"><input type="button" value="Kembali"></a>
                </td>
            </tr>
        </table>
        <?php } ?>
    </form>
</body>
</html>