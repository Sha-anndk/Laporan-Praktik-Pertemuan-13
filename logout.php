<?php
include_once 'koneksi.php';
$dbb = new database();

// Panggil method logout()
$dbb->logout(); 
// Method ini akan menghancurkan session dan mengarahkan ke index.php
?>
