<?php
// File: edit_customer.php
include_once 'koneksi.php';
$dbb = new database();
$dbb->cek_login(); 

// 1. Ambil ID dari URL
$id_customer = @$_GET['id'];

// 2. Ambil data lama berdasarkan ID
$data_lama = $dbb->tampil_edit_customer($id_customer);

if (empty($data_lama)) {
    echo "Data customer tidak ditemukan.";
    exit;
}

$d = $data_lama[0]; // Ambil baris pertama dari hasil
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Data Customer</title>
</head>
<body>
    <h3>Form Edit Data Customer</h3>
    <hr>
    <form method="post" action="proses_customer.php?action=edit">
        <table>
            <tr>
                <td>ID Customer</td>
                <td>:</td>
                <td>
                    <b><?php echo $d['id_customer']; ?></b>
                    <input type="hidden" name="id_customer" value="<?php echo $d['id_customer']; ?>">
                </td>
            </tr>
            <tr>
                <td>NIK Customer</td>
                <td>:</td>
                <td><input type="text" name="nik_customer" value="<?php echo $d['nik_customer']; ?>" required></td>
            </tr>
            <tr>
                <td>Nama Customer</td>
                <td>:</td>
                <td><input type="text" name="nama_customer" value="<?php echo $d['nama_customer']; ?>" required></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <select name="jenis_kelamin" required>
                        <option value="Laki-laki" <?php if($d['jenis_kelamin']=='Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if($d['jenis_kelamin']=='Perempuan') echo 'selected'; ?>>Perempuan</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><textarea name="alamat" required><?php echo $d['alamat']; ?></textarea></td>
            </tr>
            <tr>
                <td>Telepon</td>
                <td>:</td>
                <td><input type="text" name="telepon" value="<?php echo $d['telepon_customer']; ?>" required></td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td><input type="email" name="email" value="<?php echo $d['email_customer']; ?>" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>:</td>
                <td><input type="password" name="password" value="<?php echo $d['pass_customer']; ?>" required></td>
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