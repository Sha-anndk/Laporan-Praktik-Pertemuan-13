<!DOCTYPE html>
<html>
<head>
        <title>Form Login</title>
    
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    
    <div class="kotak_login"> 
        
        <h3><b></b>Sistem Informasi Penjualan Barang</b> <br/> Politeknik Negeri Subang</h3>
        <center><img src="images/logo_aplikasi.png" width="200" height="200">
        </center>
        <hr>
        
        <?php 
        if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"){
            echo "<p style='color:red; text-align:center;'>Login gagal! Username atau password salah.</p>";
        }
        ?>

        <div class="kotak_login2">
            <p class="tulisan_login">SILAHKAN LOGIN</p>
            
            <form action="cek_login.php" method="POST" class="form_login">
                
                <label for="username">Username</label>
                <input type="text" name="username" class="form_login" placeholder="Username" required>

                
                <label for="password">Password</label>
                <input type="password" name="password" class="form_login" placeholder="Password" required>
                
                <input type="submit" class="tombol_login" value="Login" style="margin-bottom: 15px;">
                <input type="reset" class="tombol_reset" value="Reset">

            </form>
        </div>
    </div> 

</body>
</html>