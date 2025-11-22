<?php

class database {
    var $host = "localhost";
    var $username = "root";
    var $password = "";
    var $database = "belajar_oop";
    var $koneksi = "";

    // Definisikan nama tabel secara konstan agar mudah diubah
    const TABEL_BARANG = "tb_barang"; 
    const TABEL_CUSTOMER = "tb_customers";
    const TABEL_SUPPLIER = "tb_supplier";
    
    function __construct(){
        // MEMULAI SESSION
        session_start(); 
        
        $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
        
        if(mysqli_connect_errno()){
            echo "Koneksi database gagal : " . mysqli_connect_error();
        }
    }
    
    // --- FUNGSI LOGIN/LOGOUT ---
    // ... (Fungsi login, cek_login, logout tidak diubah) ...
    function login($username, $password){
        $query = "SELECT * FROM user WHERE username='$username' AND password='$password'";
        $result = mysqli_query($this->koneksi, $query);
        $cek = mysqli_num_rows($result);
        if($cek > 0){
            $data = mysqli_fetch_assoc($result);
            $_SESSION['username'] = $data['username'];
            $_SESSION['tipe_user'] = $data['tipe_user'];
            $_SESSION['status'] = "login";
            return true;
        } else {
            return false;
        }
    }

    function cek_login(){
        if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
            header("location:index.php?pesan=belum_login");
            exit(); 
        }
    }

    function logout(){
        session_destroy();
        header("location:index.php?pesan=logout");
        exit();
    }
    
    // --- FUNGSI BARU UNTUK PAGINATION: MENGHITUNG TOTAL DATA BARANG ---
    public function hitung_total_data_barang($kriteria = null, $keyword = null){
        $sql = "SELECT COUNT(id_barang) AS total FROM " . self::TABEL_BARANG;

        // LOGIKA SEARCH KRITERIA (Sama seperti di tampil_data)
        if ($kriteria && $keyword) {
            $keyword_safe = mysqli_real_escape_string($this->koneksi, $keyword);
            
            // Safety check for $kriteria
            if ($kriteria == 'kd_barang') {
                $sql .= " WHERE kd_barang LIKE '%$keyword_safe%'";
            } elseif ($kriteria == 'nama_barang') {
                $sql .= " WHERE nama_barang LIKE '%$keyword_safe%'";
            }
        }
        
        $result = mysqli_query($this->koneksi, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total']; // Mengembalikan jumlah total baris
    }

    // --- FUNGSI CRUD BARANG (DIPERBAIKI) ---
    /**
     * KOREKSI: Fungsi tampil_data dimodifikasi agar bisa melakukan search kriteria.
     * Fungsi cari_data() lama tidak diperlukan lagi.
     */
    function tampil_data($kriteria = null, $keyword = null){
        $sql = "SELECT *, (harga_jual - harga_beli) AS keuntungan FROM " . self::TABEL_BARANG;

        // LOGIKA SEARCH KRITERIA
        if ($kriteria && $keyword) {
            $keyword_safe = mysqli_real_escape_string($this->koneksi, $keyword);
            
            // Menggunakan kriteria yang dipilih di cari_data.php
            if ($kriteria == 'kd_barang') {
                $sql .= " WHERE kd_barang LIKE '%$keyword_safe%'";
            } elseif ($kriteria == 'nama_barang') {
                $sql .= " WHERE nama_barang LIKE '%$keyword_safe%'";
            }
        }
        $sql .= " ORDER BY id_barang ASC"; // Tambahkan ORDER BY agar berurutan

        $data = mysqli_query($this->koneksi, $sql);
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    // ... (Fungsi tambah_data tidak diubah) ...
    function tambah_data($nama_barang, $stok, $harga_beli, $harga_jual, $gambar_produk){
        // 1. Sanitasi dan Persiapan Data
       $nama_barang = mysqli_real_escape_string($this->koneksi, $nama_barang);
       $stok = mysqli_real_escape_string($this->koneksi, $stok);
       $harga_beli = mysqli_real_escape_string($this->koneksi, $harga_beli);
       $harga_jual = mysqli_real_escape_string($this->koneksi, $harga_jual);
       $gambar_produk_safe = mysqli_real_escape_string($this->koneksi, $gambar_produk);
        
       // 2. QUERY INSERT Data Utama (Sertakan gambar_produk)
       $sql_insert = "INSERT INTO " . self::TABEL_BARANG . " 
                    (nama_barang, stok, harga_beli, harga_jual, gambar_produk) 
                    VALUES ('$nama_barang', '$stok', '$harga_beli', '$harga_jual', '$gambar_produk_safe')"; 
    
       if (mysqli_query($this->koneksi, $sql_insert)) {
            
            // 3. Ambil ID AUTO_INCREMENT yang baru dibuat
            $id_baru = mysqli_insert_id($this->koneksi); 
            
            // 4. Buat Kode Barang Otomatis (Format: BRG0X)
            $prefix = "BRG";
            $kode_barang_otomatis = $prefix . $id_baru; 
            
            // 5. QUERY UPDATE untuk mengisi kolom 'kd_barang'
            $sql_update = "UPDATE " . self::TABEL_BARANG . " 
                          SET kd_barang = '$kode_barang_otomatis' 
                          WHERE id_barang = $id_baru";
            
            if (mysqli_query($this->koneksi, $sql_update)) {
                return true; 
            } else {
                return false; 
            }

    } else {
        $error_code = mysqli_errno($this->koneksi);
        if ($error_code == 1062) { 
            return "duplicate"; 
        } else {
            return false; 
        }
    }
    }
    
    function tampil_edit($id_barang){
        $data = mysqli_query($this->koneksi,"select * from " . self::TABEL_BARANG . " where id_barang='$id_barang'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    // KOREKSI 5: Mengganti nama fungsi 'edit' menjadi 'edit_data' 
    // agar lebih jelas dan konsisten dengan 'tambah_data'
    function edit($id_barang, $kd_barang, $nama_barang, $stok, $harga_beli, $harga_jual, $gambar_produk){ 
        // 'real_escape_string' biar aman
        $kd_barang = mysqli_real_escape_string($this->koneksi, $kd_barang);
        $nama_barang = mysqli_real_escape_string($this->koneksi, $nama_barang);
        $gambar_produk_safe = mysqli_real_escape_string($this->koneksi, $gambar_produk); 
        $id_barang = (int)$id_barang; 

        $query = "UPDATE " . self::TABEL_BARANG . " SET 
                    kd_barang = '$kd_barang', 
                    nama_barang = '$nama_barang', 
                    stok = '$stok', 
                    harga_beli = '$harga_beli', 
                    harga_jual = '$harga_jual', 
                    gambar_produk = '$gambar_produk_safe'  
                 WHERE id_barang = $id_barang"; 

        try {
            $result = mysqli_query($this->koneksi, $query);
            
            if ($result) {
                return true; 
            } else {
                return false; 
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                return "duplicate"; 
            } else {
                return false; 
            }
        }
    }
    
    function delete($id_barang){
        return mysqli_query($this->koneksi,"delete from " . self::TABEL_BARANG . " where id_barang='$id_barang'");
    }

    // FUNGSI INI SUDAH TIDAK DIGUNAKAN LAGI karena sudah diintegrasikan ke tampil_data()
    // function cari_data($nama_barang){ ... } 

    // ... (Fungsi ambil_data_by_kd_barang, customer, supplier tidak diubah) ...
    function ambil_data_by_kd_barang($kd_barang){
        $kd_barang_safe = mysqli_real_escape_string($this->koneksi, $kd_barang);
        
        $query = "SELECT *, (harga_jual - harga_beli) AS keuntungan 
                FROM " . self::TABEL_BARANG . " 
                WHERE kd_barang = '$kd_barang_safe'";
                
        $result = mysqli_query($this->koneksi, $query);
        
        if(mysqli_num_rows($result) > 0){
            return mysqli_fetch_assoc($result); 
        } else {
            return false; 
        }
    } 

    // --- FUNGSI CUSTOMER & SUPPLIER ---
    
    function tambah_data_customer($nik, $nama, $jk, $alamat, $telp, $email, $pass){
        $nik    = mysqli_real_escape_string($this->koneksi, $nik);
        $nama   = mysqli_real_escape_string($this->koneksi, $nama);
        $jk     = mysqli_real_escape_string($this->koneksi, $jk);
        $alamat = mysqli_real_escape_string($this->koneksi, $alamat); 
        $telp   = mysqli_real_escape_string($this->koneksi, $telp);  
        $email  = mysqli_real_escape_string($this->koneksi, $email); 
        $pass   = mysqli_real_escape_string($this->koneksi, $pass);
        // --- LOGIKA GENERATE KODE CUSTOMER (CST00X) ---
        $query_max_kd = "SELECT id_customer FROM " . self::TABEL_CUSTOMER . " 
                         ORDER BY id_customer DESC LIMIT 1";
        $result_max_kd = mysqli_query($this->koneksi, $query_max_kd);
        $data_max_kd = mysqli_fetch_assoc($result_max_kd);
        $kode_lama = $data_max_kd ? $data_max_kd['id_customer'] : 'CST0000'; 
        if (preg_match('/CST(\d+)/', $kode_lama, $matches)) {
            $nomor_lama = (int)$matches[1];
        } else {
            $nomor_lama = 0;
        }
        $nomor_baru = $nomor_lama + 1;
        $kode_customer_otomatis = "CST" . str_pad($nomor_baru, 4, '0', STR_PAD_LEFT); 
        // --- AKHIR LOGIKA GENERATE ---
        $sql_insert = "INSERT INTO " . self::TABEL_CUSTOMER . " 
                    (id_customer, nik_customer, nama_customer, jenis_kelamin, 
                     alamat_customer, telepon_customer, email_customer, pass_customer) 
                    VALUES ('$kode_customer_otomatis', '$nik', '$nama', '$jk', 
                            '$alamat', '$telp', '$email', '$pass')"; 
    
        if (mysqli_query($this->koneksi, $sql_insert)) {
            return true; 
        } else {
            $error_code = mysqli_errno($this->koneksi);
            if ($error_code == 1062) { 
                return "duplicate"; 
            } else {
                return false; 
            }
        }
    }


    // --- FUNGSI BARU: TAMBAH DATA SUPPLIER ---
    
function tambah_data_supplier($nama, $alamat, $telp, $email, $pass){
    $nama   = mysqli_real_escape_string($this->koneksi, $nama);
    $alamat = mysqli_real_escape_string($this->koneksi, $alamat); 
    $telp   = mysqli_real_escape_string($this->koneksi, $telp);   
    $email  = mysqli_real_escape_string($this->koneksi, $email); 
    $pass   = mysqli_real_escape_string($this->koneksi, $pass);
        // --- LOGIKA GENERATE KODE SUPPLIER (SUPP00X) ---
        $query_max_kd = "SELECT id_supplier FROM " . self::TABEL_SUPPLIER . " 
                         ORDER BY id_supplier DESC LIMIT 1";
        $result_max_kd = mysqli_query($this->koneksi, $query_max_kd);
        $data_max_kd = mysqli_fetch_assoc($result_max_kd);
        $kode_lama = $data_max_kd ? $data_max_kd['id_supplier'] : 'SUPP0000'; 
        if (preg_match('/SUPP(\d+)/', $kode_lama, $matches)) {
            $nomor_lama = (int)$matches[1];
        } else {
            $nomor_lama = 0;
        }
        $nomor_baru = $nomor_lama + 1;
        $kode_supplier_otomatis = "SUPP" . str_pad($nomor_baru, 4, '0', STR_PAD_LEFT); 
        // --- AKHIR LOGIKA GENERATE ---
        $sql_insert = "INSERT INTO " . self::TABEL_SUPPLIER . " 
                   (id_supplier, nama_supplier, alamat_supplier, telepon_supplier, email_supplier, pass_supplier) 
                   VALUES ('$kode_supplier_otomatis', '$nama', '$alamat', '$telp', '$email', '$pass')";
    
        if (mysqli_query($this->koneksi, $sql_insert)) {
            return true; 
        } else {
            $error_code = mysqli_errno($this->koneksi);
            if ($error_code == 1062) { 
                return "duplicate"; 
            } else {
                return false; 
            }
        }
    }
    
    // --- FUNGSI TAMPIL DAN CARI DATA CUSTOMER & SUPPLIER (LAMA) ---

    // ... (Fungsi tampil_data_customer, cari_data_customer, delete_customer, tampil_edit_customer tidak diubah) ...
    function tampil_data_customer(){
        $query = "SELECT * FROM " . self::TABEL_CUSTOMER;
        $data = mysqli_query($this->koneksi, $query);
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function cari_data_customer($nama){
        $data = mysqli_query($this->koneksi,"SELECT * FROM " . self::TABEL_CUSTOMER . " WHERE nama_customer LIKE '%$nama%'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function delete_customer($id_customer){
        $id_safe = mysqli_real_escape_string($this->koneksi, $id_customer);
        $query = "DELETE FROM " . self::TABEL_CUSTOMER . " WHERE id_customer='$id_safe'";
        return mysqli_query($this->koneksi, $query);
    }

    function tampil_edit_customer($id_customer){
        $id_safe = mysqli_real_escape_string($this->koneksi, $id_customer);
        $data = mysqli_query($this->koneksi, "SELECT * FROM " . self::TABEL_CUSTOMER . " WHERE id_customer='$id_safe'"); 
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function tampil_data_supplier(){
        $query = "SELECT * FROM " . self::TABEL_SUPPLIER;
        $data = mysqli_query($this->koneksi, $query);
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function cari_data_supplier($nama){
        $data = mysqli_query($this->koneksi,"SELECT * FROM " . self::TABEL_SUPPLIER . " WHERE nama_supplier LIKE '%$nama%'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

    function delete_supplier($id_supplier){
        $id_safe = mysqli_real_escape_string($this->koneksi, $id_supplier);
        $query = "DELETE FROM " . self::TABEL_SUPPLIER . " WHERE id_supplier='$id_safe'";
        return mysqli_query($this->koneksi, $query);
    }

    function tampil_edit_supplier($id_supplier){
        $id_safe = mysqli_real_escape_string($this->koneksi, $id_supplier);
        $data = mysqli_query($this->koneksi, "SELECT * FROM " . self::TABEL_SUPPLIER . " WHERE id_supplier='$id_safe'");
        $hasil = []; 
        while($d = mysqli_fetch_array($data)){
            $hasil[] = $d;
        }
        return $hasil;
    }

   function edit_supplier($id_supplier, $nama, $alamat, $telp, $email, $pass){
        $id_safe = mysqli_real_escape_string($this->koneksi, $id_supplier);
        $nama_safe = mysqli_real_escape_string($this->koneksi, $nama);
        $alamat_safe = mysqli_real_escape_string($this->koneksi, $alamat);
        $telp_safe = mysqli_real_escape_string($this->koneksi, $telp);
        $email_safe = mysqli_real_escape_string($this->koneksi, $email);
        $pass_safe = mysqli_real_escape_string($this->koneksi, $pass);

       $query = "UPDATE " . self::TABEL_SUPPLIER . " SET 
                 nama_supplier = '$nama_safe', 
                 alamat_supplier = '$alamat_safe',  
                 telepon_supplier = '$telp_safe', 
                 email_supplier = '$email_safe', 
                 pass_supplier = '$pass_safe' 
              WHERE id_supplier = '$id_supplier'"; 
    
        return mysqli_query($this->koneksi, $query);
    }
} 
?>