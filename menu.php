<style>
    /* 1. WARNA NAVBAR (Biru Cyan/Teal) */
    .navbar-custom {
        background-color: #17a2b8; 
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Warna Teks Link */
    .navbar-custom .navbar-brand,
    .navbar-custom .nav-link {
        color: white !important;
        font-weight: 500;
        font-size: 15px;
        margin-right: 15px; /* Jarak antar menu biar ga dempet */
    }

    /* Efek Hover */
    .navbar-custom .nav-link:hover {
        color: #dbeecf !important; 
        text-shadow: 0 0 5px rgba(255,255,255,0.3);
    }

    /* 2. ANIMASI DROPDOWN */
    @media (min-width: 992px) {
        .dropdown-menu {
            display: block;
            opacity: 0;
            visibility: hidden;
            margin-top: 10px;
            transform: translateY(-15px);
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
    }

    .dropdown-item { padding: 10px 20px; color: #333; }
    .dropdown-item:hover { background-color: #e2f0f3; color: #17a2b8; border-left: 3px solid #17a2b8; }
</style>

<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid"> <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            
            <ul class="navbar-nav"> 
                
                <li class="nav-item">
                    <a class="nav-link" href="cari_data.php">Beranda</a> </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Kelola Data
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="cari_data.php">Data Barang</a></li>
                        <li><a class="dropdown-item" href="tampil_customer.php">Data Customer</a></li>
                        <li><a class="dropdown-item" href="tampil_supplier.php">Data Supplier</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin keluar?');">Logout</a>
                </li>

            </ul>
        </div>
    </div>
</nav>