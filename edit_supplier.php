<?php
// File: edit_supplier.php
include_once 'koneksi.php';
$dbb = new database();
$dbb->cek_login(); 

// 1. Ambil ID dari URL
$id_supplier = @$_GET['id'];

// 2. Ambil data lama berdasarkan ID
$data_lama = $dbb->tampil_edit_supplier($id_supplier);

if (empty($data_lama)) {
    echo "Data supplier tidak ditemukan.";
    exit;
}

$d = $data_lama[0]; // Ambil baris pertama dari hasil
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Data Supplier</title>
</head>
<body>
    <h3>Form Edit Data Supplier</h3>
    <hr>
    <form method="post" action="proses_supplier.php?action=edit">
        <table>
            <tr>
                <td>ID Supplier</td>
                <td>:</td>
                <td>
                    <b><?php echo $d['id_supplier']; ?></b>
                    <input type="hidden" name="id_supplier" value="<?php echo $d['id_supplier']; ?>">
                </td>
            </tr>
            <tr>
                <td>Nama Supplier</td>
                <td>:</td>
                <td><input type="text" name="nama_supplier" value="<?php echo $d['nama_supplier']; ?>" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
<td>:</td>
<td><textarea name="alamat" required><?php echo $d['alamat_supplier']; ?></textarea></td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>:</td>
                <td><input type="text" name="telepon" value="<?php echo $d['telepon_supplier']; ?>" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="email" name="email" value="<?php echo $d['email_supplier']; ?>" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="password" name="password" value="<?php echo $d['pass_supplier']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><input type="submit" name="tombol" value="Update"></td>
            </tr>
        </table>
    </form>
</body>
</html>