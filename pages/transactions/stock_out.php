<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$products = $conn->query("SELECT * FROM products ORDER BY name ASC");
include '../../includes/header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Stok Keluar</h3>
                <p class="text-subtitle text-muted">Catat pengurangan stok barang</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="history.php">Transaksi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Stok Keluar</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form id="formStockOut">
                    <input type="hidden" name="type" value="out">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="product_id" class="form-label">Barang</label>
                            <select class="form-select" id="product_id" name="product_id" required>
                                <option value="">Pilih Barang</option>
                                <?php while($p = $products->fetch_assoc()): ?>
                                    <option value="<?php echo $p['id']; ?>">
                                        <?php echo $p['name']; ?> (Stok: <?php echo $p['stock']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Jumlah Keluar</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <a href="history.php" class="btn btn-light-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-danger">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php 
$extra_js = '
<script>
    $(document).ready(function() {
        $("#formStockOut").on("submit", function(e) {
            e.preventDefault();
            
            $.ajax({
                url: "../../api/transactions.php",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if(typeof response === "string") response = JSON.parse(response);
                    
                    if (response.status == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil",
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = "history.php";
                        });
                    } else {
                        Swal.fire("Error", response.message, "error");
                    }
                },
                error: function() {
                    Swal.fire("Error", "Terjadi kesalahan sistem", "error");
                }
            });
        });
    });
</script>
';
include '../../includes/footer.php'; 
?>    <h1 class="h2">Stok Keluar</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="" onsubmit="return validateTransaction()">
            <div class="mb-3">
                <label for="product_id" class="form-label">Barang</label>
                <select class="form-select" id="product_id" name="product_id" required onchange="updateStockInfo()">
                    <option value="" data-stock="0">Pilih Barang</option>
                    <?php while($p = $products->fetch_assoc()): ?>
                        <option value="<?php echo $p['id']; ?>" data-stock="<?php echo $p['stock']; ?>">
                            <?php echo $p['name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <div id="stockInfo" class="form-text text-muted"></div>
            </div>
            <div class="mb-3">
                <label for="quantity" class="form-label">Jumlah Keluar</label>
                <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
            </div>
            <div class="mb-3">
                <label for="notes" class="form-label">Catatan</label>
                <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-danger">Simpan Transaksi</button>
        </form>
    </div>
</div>

<script>
function updateStockInfo() {
    var select = document.getElementById('product_id');
    var stock = select.options[select.selectedIndex].getAttribute('data-stock');
    var info = document.getElementById('stockInfo');
    if (stock) {
        info.textContent = 'Stok Tersedia: ' + stock;
    } else {
        info.textContent = '';
    }
}

function validateTransaction() {
    var select = document.getElementById('product_id');
    var stock = parseInt(select.options[select.selectedIndex].getAttribute('data-stock'));
    var qty = parseInt(document.getElementById('quantity').value);
    
    if (qty <= 0) {
        alert('Jumlah harus lebih dari 0');
        return false;
    }
    
    if (qty > stock) {
        alert('Stok tidak mencukupi! Stok tersedia: ' + stock);
        return false;
    }
    return true;
}
</script>

<?php include '../../includes/footer.php'; ?>