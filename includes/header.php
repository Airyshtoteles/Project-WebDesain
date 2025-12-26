<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventory - Puang Dalle Store</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- DataTables (Optional but good for Admin) -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Custom Mazer-like Style -->
    <link rel="stylesheet" href="/project1/assets/css/mazer-style.css">
    
    <script>
        // Prevent white flash by setting theme immediately
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
        }
    </script>
</head>
<body>
    <div id="app">
        <!-- Sidebar -->
        <div id="sidebar">
            <div class="sidebar-wrapper">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <img src="/project1/assets/logo.jpeg" alt="Logo" style="height: 30px; border-radius: 50%;">
                            <span class="fw-bold fs-5">Puang Dalle Store</span>
                        </div>
                    </div>
                </div>
                <ul class="sidebar-menu">
                    <li class="sidebar-item">
                        <a href="/project1/pages/dashboard.php" class="sidebar-link">
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li class="sidebar-title" style="margin-top: 1rem; font-size: 0.8rem; color: #aaa; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Master Data</li>
                    
                    <li class="sidebar-item">
                        <a href="/project1/pages/categories/index.php" class="sidebar-link">
                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/project1/pages/products/index.php" class="sidebar-link">
                            <i class="bi bi-box-seam-fill"></i>
                            <span>Barang</span>
                        </a>
                    </li>
                    <?php endif; ?>

                    <li class="sidebar-title" style="margin-top: 1rem; font-size: 0.8rem; color: #aaa; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Transaksi</li>

                    <li class="sidebar-item">
                        <a href="/project1/pages/transactions/stock_in.php" class="sidebar-link">
                            <i class="bi bi-arrow-down-circle-fill"></i>
                            <span>Stok Masuk</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/project1/pages/transactions/stock_out.php" class="sidebar-link">
                            <i class="bi bi-arrow-up-circle-fill"></i>
                            <span>Stok Keluar</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a href="/project1/pages/transactions/history.php" class="sidebar-link">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat</span>
                        </a>
                    </li>

                    <li class="sidebar-title" style="margin-top: 1rem; font-size: 0.8rem; color: #aaa; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Akun</li>

                    <li class="sidebar-item">
                        <a href="/project1/logout.php" class="sidebar-link text-danger">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div id="main">
            <header class="mb-3 d-flex align-items-center">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
                
                <div class="d-flex align-items-center ms-auto gap-3">
                    <div class="theme-toggle d-flex gap-2 align-items-center">
                        <i class="bi bi-sun-fill fs-6"></i>
                        <div class="form-check form-switch fs-6">
                            <input class="form-check-input me-0" type="checkbox" id="toggle-dark" style="cursor: pointer;">
                            <label class="form-check-label"></label>
                        </div>
                        <i class="bi bi-moon-fill fs-6"></i>
                    </div>

                    <div class="user-menu d-flex align-items-center">
                        <div class="user-name text-end me-3">
                            <h6 class="mb-0 text-gray-600"><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'User'; ?></h6>
                            <p class="mb-0 text-sm text-gray-600"><?php echo (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') ? 'Administrator' : 'Staff Gudang'; ?></p>
                        </div>
                        <div class="user-img d-flex align-items-center">
                            <div class="avatar bg-<?php echo (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') ? 'primary' : 'success'; ?> text-white rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <div class="page-content">