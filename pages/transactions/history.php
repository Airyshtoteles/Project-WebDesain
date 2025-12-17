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

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Riwayat Transaksi</h3>
                <p class="text-subtitle text-muted">Daftar riwayat stok masuk dan keluar</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Data Transaksi</span>
                <div>
                    <a href="stock_in.php" class="btn btn-success me-2">
                        <i class="bi bi-plus-lg"></i> Stok Masuk
                    </a>
                    <a href="stock_out.php" class="btn btn-danger">
                        <i class="bi bi-dash-lg"></i> Stok Keluar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="tableTransactions">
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
            </div>
        </div>
    </section>
</div>

<?php 
$extra_js = '
<script>
    $(document).ready(function() {
        $("#tableTransactions").DataTable({
            order: [[1, "desc"]]
        });
    });
</script>
';
include '../../includes/footer.php'; 
?>