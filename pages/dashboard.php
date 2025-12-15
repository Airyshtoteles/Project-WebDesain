<?php
require_once '../includes/auth.php';
require_once '../config/database.php';

// Get stats
$total_products = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$total_stock = $conn->query("SELECT SUM(stock) as total FROM products")->fetch_assoc()['total'];
$total_categories = $conn->query("SELECT COUNT(*) as count FROM categories")->fetch_assoc()['count'];

// Get products per category for chart
$chart_query = $conn->query("
    SELECT c.name, COUNT(p.id) as count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id
");
$chart_labels = [];
$chart_data = [];
while($row = $chart_query->fetch_assoc()) {
    $chart_labels[] = $row['name'];
    $chart_data[] = $row['count'];
}

// Get transaction stats for Line Area Chart (Last 7 days)
$trans_query = $conn->query("
    SELECT DATE(date) as trans_date, type, SUM(quantity) as total_qty
    FROM transactions
    WHERE date >= DATE(NOW()) - INTERVAL 7 DAY
    GROUP BY DATE(date), type
    ORDER BY trans_date ASC
");

$dates = [];
$in_data = [];
$out_data = [];
$temp_data = [];

// Pre-fill last 7 days to ensure continuous line
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $temp_data[$d] = ['in' => 0, 'out' => 0];
}

while($row = $trans_query->fetch_assoc()) {
    $date = $row['trans_date'];
    if(isset($temp_data[$date])) {
        $temp_data[$date][$row['type']] = (int)$row['total_qty'];
    }
}

foreach($temp_data as $date => $counts) {
    $dates[] = date('d M', strtotime($date));
    $in_data[] = $counts['in'];
    $out_data[] = $counts['out'];
}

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
        <div class="card text-white bg-primary-gradient mb-3">
            <div class="card-header">
                <i class="bi bi-box-seam me-2"></i> Total Barang
            </div>
            <div class="card-body">
                <h5 class="card-title display-6 fw-bold"><?php echo $total_products; ?></h5>
                <p class="card-text">Item terdaftar</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success-gradient mb-3">
            <div class="card-header">
                <i class="bi bi-layers me-2"></i> Total Stok Fisik
            </div>
            <div class="card-body">
                <h5 class="card-title display-6 fw-bold"><?php echo $total_stock ? $total_stock : 0; ?></h5>
                <p class="card-text">Unit tersedia</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info-gradient mb-3">
            <div class="card-header">
                <i class="bi bi-tags me-2"></i> Kategori
            </div>
            <div class="card-body">
                <h5 class="card-title display-6 fw-bold"><?php echo $total_categories; ?></h5>
                <p class="card-text">Kategori barang</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <!-- Line Area Chart -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Pergerakan Stok (7 Hari Terakhir)</h4>
            </div>
            <div class="card-body">
                <div id="chart-transactions"></div>
            </div>
        </div>
    </div>
    
    <!-- Bar Chart -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Produk per Kategori</h4>
            </div>
            <div class="card-body">
                <div id="chart-products"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Transaksi Terakhir</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Chart 1: Transactions (Line Area)
    var optionsTrans = {
        series: [{
            name: 'Stok Masuk',
            data: <?php echo json_encode($in_data); ?>
        }, {
            name: 'Stok Keluar',
            data: <?php echo json_encode($out_data); ?>
        }],
        chart: {
            height: 350,
            type: 'area',
            fontFamily: 'Nunito, sans-serif',
            toolbar: { show: false }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: {
            categories: <?php echo json_encode($dates); ?>,
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            tickAmount: 5
        },
        colors: ['#435ebe', '#dc3545'], // Blue for In, Red for Out
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.9,
                stops: [0, 90, 100]
            }
        },
        grid: {
            borderColor: '#f1f1f1',
        },
        tooltip: {
            theme: 'dark'
        }
    };

    var chartTrans = new ApexCharts(document.querySelector("#chart-transactions"), optionsTrans);
    chartTrans.render();

    // Chart 2: Products (Bar)
    var optionsProd = {
        series: [{
            name: 'Jumlah Produk',
            data: <?php echo json_encode($chart_data); ?>
        }],
        chart: {
            type: 'bar',
            height: 350,
            fontFamily: 'Nunito, sans-serif',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: false, // Vertical bars look better side-by-side
                columnWidth: '55%',
            }
        },
        dataLabels: { enabled: false },
        xaxis: {
            categories: <?php echo json_encode($chart_labels); ?>,
        },
        colors: ['#57caeb'],
        grid: {
            borderColor: '#f1f1f1',
        },
        tooltip: {
            theme: 'dark'
        }
    };

    var chartProd = new ApexCharts(document.querySelector("#chart-products"), optionsProd);
    chartProd.render();
    
    // Update charts on theme toggle (optional, but good for grid lines)
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === "data-bs-theme") {
                // Simple reload or update options could go here
                // For now, the transparent backgrounds work well in both
            }
        });
    });
    observer.observe(document.documentElement, { attributes: true });
});
</script>

<?php include '../includes/footer.php'; ?>