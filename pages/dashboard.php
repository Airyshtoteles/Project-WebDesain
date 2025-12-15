<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

// Get stats
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_stock = $conn->query("SELECT SUM(stock) as total FROM products")->fetch_assoc()['total'];
$total_categories = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];

// Get recent transactions
$recent_transactions = $conn->query("
    SELECT t.*, p.name as product_name 
    FROM transactions t 
    JOIN products p ON t.product_id = p.id 
    ORDER BY t.date DESC 
    LIMIT 5
");

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Dashboard</h2>
        <p>Selamat datang di Sistem Pengelolaan Stok Toko iPhone</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Barang</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_products; ?> Item</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Total Stok Fisik</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_stock ? $total_stock : 0; ?> Unit</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info mb-3">
            <div class="card-header">Kategori</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_categories; ?> Kategori</h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                Transaksi Terakhir
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $recent_transactions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('d-m-Y H:i', strtotime($row['date'])); ?></td>
                            <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $row['type'] == 'in' ? 'success' : 'danger'; ?>">
                                    <?php echo $row['type'] == 'in' ? 'Masuk' : 'Keluar'; ?>
                                </span>
                            </td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><?php echo htmlspecialchars($row['notes']); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>