<?php
// FILE: tampil_customer.php
error_reporting(E_ALL & ~E_DEPRECATED); 
include("koneksi.php");

$dbb = new database();
$dbb->cek_login(); 

// --- 1. LOGIKA PENCARIAN & DATA ---
$cari = $_GET['cari'] ?? '';
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($halaman < 1) $halaman = 1;

if(!empty($cari)){
    $semua_data = $dbb->cari_data_customer($cari); 
} else {
    $semua_data = $dbb->tampil_data_customer();
}

if (!is_array($semua_data)) {
    $semua_data = [];
}

// --- 2. LOGIKA PAGINATION ---
$data_per_halaman = 5; 
$total_data       = count($semua_data);
$total_halaman    = ceil($total_data / $data_per_halaman);
$awal_data        = ($halaman - 1) * $data_per_halaman;
$data_customer    = array_slice($semua_data, $awal_data, $data_per_halaman);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1000px; 
            margin: 20px auto; 
            color: #333;
        }

        /* --- HEADER & FORM --- */
        .header-top { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 20px; 
        }
        .action-area { display: flex; gap: 10px; align-items: center; }
        .search-form { display: flex; gap: 8px; align-items: center; }

        /* --- INPUT FIELDS --- */
        input[type="text"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        /* --- TOMBOL (BUTTONS) --- */
        input[type="submit"], button, .btn-custom {
            background-color: #17a2b8; /* Warna Cyan */
            color: white;
            border: 1px solid #17a2b8;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        input[type="submit"]:hover, .btn-custom:hover {
            background-color: #138496;
            color: white;
        }

        /* --- TABEL --- */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            font-size: 14px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        th, td { 
            border: 1px solid #dee2e6; 
            padding: 10px 12px; 
            text-align: left; 
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            text-align: center;
        }
        /* Aksi Center */
        td:last-child { text-align: center; width: 120px; }

        /* --- LINK EDIT/HAPUS --- */
        a.action-link { text-decoration: none; font-weight: 500; margin: 0 3px; }
        a.edit-link { color: #17a2b8; }
        a.delete-link { color: #dc3545; }
        a.action-link:hover { text-decoration: underline; }

        /* --- PAGINATION --- */
        .pagination { display: flex; gap: 5px; margin-top: 25px; justify-content: center; }
        .pagination a {
            padding: 8px 14px;
            text-decoration: none;
            border: 1px solid #dee2e6;
            color: #17a2b8;
            background-color: white;
            border-radius: 4px;
            font-weight: 500;
        }
        .pagination a.active {
            background-color: #17a2b8;
            color: white;
            border-color: #17a2b8;
        }
        .pagination a:hover:not(.active) { background-color: #e9ecef; }
    </style>
</head>
<body>

    <?php include('menu.php'); ?>

    <div class="header-top">
        <div>
            <form action="tambah_customer.php" method="get" style="display: inline-block;">
                <input type="submit" value="+ Tambah Data">
            </form>
        </div>
        
        <div class="action-area">
            <form method="get" action="" class="search-form"> 
                <label>Cari Nama Customer:</label>
                <input type="text" name="cari" placeholder="Masukkan nama..." value="<?php echo htmlspecialchars($cari); ?>">
                <input type="submit" value="Cari">
                <?php if(!empty($cari)): ?>
                    <a href="tampil_customer.php" class="btn-custom" style="background:#6c757d; border-color:#6c757d;">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <?php if(!empty($cari)): ?>
        <p style="background: #e2f0f3; padding: 10px; border-radius: 4px; border-left: 4px solid #17a2b8;">
            <b>Hasil Pencarian: "<?php echo htmlspecialchars($cari); ?>" (Total: <?php echo $total_data; ?> data)</b>
        </p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NIK</th>
                <th>Nama Customer</th>
                <th>L/P</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Password</th> <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($data_customer)) {
            foreach($data_customer as $row){
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_customer']); ?></td>
                    <td><?php echo htmlspecialchars($row['nik_customer']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_customer']); ?></td>
                    <td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat_customer']); ?></td>
                    <td><?php echo htmlspecialchars($row['telepon_customer']); ?></td>
                    <td><?php echo htmlspecialchars($row['email_customer']); ?></td>
                    <td><?php echo str_repeat('*', 8); // Sembunyikan password asli ?></td>
                    <td> 
                        <a href="edit_customer.php?id=<?php echo $row['id_customer']; ?>" class="action-link edit-link">Edit</a> |
                        <a href="proses_customer.php?id=<?php echo $row['id_customer']; ?>&action=delete" class="action-link delete-link" onclick="return confirm('Yakin hapus data <?php echo $row['nama_customer']; ?>?')">Hapus</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo '<tr><td colspan="9" style="text-align:center; padding: 20px;">Data tidak ditemukan!</td></tr>';
        }
        ?>
        </tbody>
    </table>

    <?php if ($total_halaman > 1): ?>
    <div class="pagination">
        <?php if ($halaman > 1): ?>
            <a href="?halaman=<?php echo $halaman - 1; ?>&cari=<?php echo urlencode($cari); ?>">&laquo; Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
            <a href="?halaman=<?php echo $i; ?>&cari=<?php echo urlencode($cari); ?>" 
               class="<?php echo ($halaman == $i) ? 'active' : ''; ?>">
               <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($halaman < $total_halaman): ?>
            <a href="?halaman=<?php echo $halaman + 1; ?>&cari=<?php echo urlencode($cari); ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>