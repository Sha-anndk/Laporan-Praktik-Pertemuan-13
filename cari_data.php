<?php
// FILE: cari_data.php
error_reporting(E_ALL & ~E_DEPRECATED); 

include_once("koneksi.php");

$dbb = new database();
$dbb->cek_login(); 

// --- 1. AMBIL PARAMETER DARI URL ---
$kriteria = $_GET['kriteria'] ?? 'nama_barang';
$keyword  = $_GET['keyword'] ?? '';
$halaman  = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($halaman < 1) $halaman = 1;

// --- 2. AMBIL DATA DARI DATABASE ---
if(!empty($keyword)){
    $semua_data = $dbb->tampil_data($kriteria, $keyword); 
} else {
    $semua_data = $dbb->tampil_data();
}

if (!is_array($semua_data)) {
    $semua_data = [];
}

// --- 3. LOGIKA PAGINATION ---
$data_per_halaman = 5; 
$total_data       = count($semua_data);
$total_halaman    = ceil($total_data / $data_per_halaman);
$awal_data        = ($halaman - 1) * $data_per_halaman;
$data_barang      = array_slice($semua_data, $awal_data, $data_per_halaman);
$nomor            = $awal_data + 1;

// Link Cetak
$link_cetak = "cetak.php";
if (!empty($keyword)) {
    $link_cetak .= "?kriteria=" . urlencode($kriteria) . "&keyword=" . urlencode($keyword);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    
    <style type="text/css">
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Font lebih modern */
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
        /* Mempercantik kotak input agar seimbang dengan tombol */
        input[type="text"], select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        /* --- TOMBOL (BUTTONS) --- */
        /* Ini CSS baru untuk memperbesar dan mewarnai tombol */
        input[type="submit"], input[type="button"], button {
            background-color: #17a2b8; /* Warna Cyan */
            color: white;
            border: 1px solid #17a2b8;
            padding: 8px 16px; /* Ukuran sedikit diperbesar */
            font-size: 14px;
            font-weight: 500;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.1s;
        }

        /* Efek Hover (Saat mouse di atas tombol) */
        input[type="submit"]:hover, input[type="button"]:hover, button:hover {
            background-color: #138496; /* Warna lebih gelap dikit */
            border-color: #117a8b;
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
        
        /* Lebar Kolom */
        th:nth-child(1), td:nth-child(1) { width: 5%; text-align: center; } /* No */
        th:nth-child(4), td:nth-child(4) { width: 10%; text-align: center; } /* Gambar */
        th:nth-child(6), td:nth-child(6) { width: 12%; text-align: right; } /* Harga */
        th:nth-child(7), td:nth-child(7) { width: 12%; text-align: right; } /* Harga */
        th:last-child, td:last-child { text-align: center; width: 12%; } /* Action */

        .product-image { display: block; width: 50px; height: 50px; object-fit: cover; margin: auto; border-radius: 3px; border: 1px solid #ddd; }

        /* --- LINK EDIT/HAPUS --- */
        a.action-link {
            text-decoration: none;
            font-weight: 500;
        }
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

        /* --- FOOTER AREA --- */
        .footer-actions { 
            display: flex; 
            justify-content: flex-end; /* Rata Kanan karena logout sudah hilang */
            align-items: center; 
            margin-top: 30px; 
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .print-satuan-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }
    </style>
</head>
<body>

<?php include('menu.php'); ?>

    <div class="header-top">
        <div>
            <form action="tambah_data.php" method="get" style="display: inline-block;">
                <input type="submit" value="Tambah Data">
            </form>
            <form action="<?php echo $link_cetak; ?>" method="get" target="_blank" style="display: inline-block;">
                <input type="submit" value="Print Data Barang">
            </form>
        </div>
        
        <div class="action-area">
            <form method="get" action="" class="search-form"> 
                <label for="kriteria">Cari Berdasarkan:</label>
                <select name="kriteria" id="kriteria">
                    <option value="nama_barang" <?php echo ($kriteria == 'nama_barang') ? 'selected' : ''; ?>>Nama Barang</option>
                    <option value="kd_barang" <?php echo ($kriteria == 'kd_barang') ? 'selected' : ''; ?>>Kode Barang</option>
                </select>
                
                <input type="text" name="keyword" placeholder="Kata kunci..." value="<?php echo htmlspecialchars($keyword); ?>">
                <input type="submit" value="Cari">
                <a href="cari_data.php"><input type="button" value="Reset"></a>
            </form>
        </div>
    </div>
    
    <?php if(!empty($keyword)): ?>
        <p style="background: #e2f0f3; padding: 10px; border-radius: 4px; border-left: 4px solid #17a2b8;">
            <b>Hasil Pencarian: "<?php echo htmlspecialchars($keyword); ?>" (Total: <?php echo $total_data; ?> data)</b>
        </p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th> 
                <th>Barang</th>
                <th>Gambar</th> 
                <th>Stok</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if (!empty($data_barang)) {
            foreach($data_barang as $row){
                ?>
                <tr>
                    <td><?php echo $nomor++; ?></td>
                    <td><?php echo htmlspecialchars($row['kd_barang']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                    
                    <td>
                        <?php if(!empty($row['gambar_produk'])): ?>
                            <img src="images/<?php echo htmlspecialchars($row['gambar_produk']); ?>" 
                                 class="product-image">
                        <?php else: ?> - <?php endif; ?>
                    </td>
                    
                    <td style="text-align: center;"><?php echo htmlspecialchars($row['stok']); ?></td>
                    <td>Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                    
                    <td> 
                        <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>" class="action-link edit-link">Edit</a> |
                        <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>&action=delete" class="action-link delete-link" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo '<tr><td colspan="8" style="text-align:center; padding: 20px;">Data tidak ditemukan!</td></tr>';
        }
        ?>
        </tbody>
    </table>

    <?php if ($total_halaman > 1): ?>
    <div class="pagination">
        <?php if ($halaman > 1): ?>
            <a href="?halaman=<?php echo $halaman - 1; ?>&kriteria=<?php echo urlencode($kriteria); ?>&keyword=<?php echo urlencode($keyword); ?>">&laquo; Previous</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
            <a href="?halaman=<?php echo $i; ?>&kriteria=<?php echo urlencode($kriteria); ?>&keyword=<?php echo urlencode($keyword); ?>" 
               class="<?php echo ($halaman == $i) ? 'active' : ''; ?>">
               <?php echo $i; ?>
            </a>
        <?php endfor; ?>

        <?php if ($halaman < $total_halaman): ?>
            <a href="?halaman=<?php echo $halaman + 1; ?>&kriteria=<?php echo urlencode($kriteria); ?>&keyword=<?php echo urlencode($keyword); ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="footer-actions">
        <form action="cetak_satuan.php" method="GET" target="_blank" class="print-satuan-form">
            <input type="text" name="kd_barang" placeholder="BRG01" required>
            <input type="submit" value="Print Satuan Barang">
        </form>
    </div>
    
    <script>
        $(document).ready(function() {
            var keywordInput = $('input[name="keyword"]');
            var kriteriaSelect = $('select[name="kriteria"]');

            var autoCompleteInstance = keywordInput.autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: "autocomplete_data.php",
                        dataType: "json",
                        data: {
                            term: request.term, 
                            kriteria: kriteriaSelect.val() 
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                },
                minLength: 1,
                select: function(event, ui) {
                    keywordInput.val(ui.item.value);
                    keywordInput.closest('form').submit();
                }
            });

            autoCompleteInstance.autocomplete("instance")._renderItem = function(ul, item) {
                var term = this.term;
                var pattern = new RegExp("^(" + $.ui.autocomplete.escapeRegex(term) + ")", "gi");
                var highlightedLabel = item.label.replace(pattern, "<span style='color: #17a2b8; font-weight: bold;'>$1</span>"); // Warna biru juga di sini

                return $("<li>")
                    .append("<div>" + highlightedLabel + "</div>")
                    .appendTo(ul);
            };
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>