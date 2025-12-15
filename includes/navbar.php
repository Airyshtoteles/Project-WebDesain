<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/project1/pages/dashboard.php">Toko iPhone</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/project1/pages/dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/project1/pages/categories/index.php">Kategori</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/project1/pages/products/index.php">Barang</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Transaksi
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/project1/pages/transactions/stock_in.php">Stok Masuk</a></li>
                        <li><a class="dropdown-item" href="/project1/pages/transactions/stock_out.php">Stok Keluar</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/project1/pages/transactions/history.php">Riwayat Transaksi</a></li>
                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link">Halo, <?php echo $_SESSION['name']; ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger btn-sm text-white ms-2" href="/project1/logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>