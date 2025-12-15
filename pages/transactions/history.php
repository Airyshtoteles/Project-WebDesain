<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$query = "
    SELECT t.*, p.name as product_name 
    FROM transactions t 
    JOIN products p ON t.product_id = p.id 
    ORDER BY t.date DESC
";
$result = $conn->query($query);

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Riwayat Transaksi</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="stock_in.php" class="btn btn-sm btn-success me-2">
            <i class="bi bi-plus-lg"></i> Stok Masuk
        </a>
        <a href="stock_out.php" class="btn btn-sm btn-danger">
            <i class="bi bi-dash-lg"></i> Stok Keluar
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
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

<?php include '../../includes/footer.php'; ?>