<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$products = $conn->query("SELECT * FROM products ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $notes = $_POST['notes'];
    $date = date('Y-m-d H:i:s');

    // Check current stock
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $current_stock = $res->fetch_assoc()['stock'];

    if ($current_stock < $quantity) {
        $error = "Stok tidak mencukupi! Stok saat ini: " . $current_stock;
    } else {
        // Start transaction
        $conn->begin_transaction();

        try {
            // Insert transaction record
            $stmt = $conn->prepare("INSERT INTO transactions (product_id, type, quantity, date, notes) VALUES (?, 'out', ?, ?, ?)");
            $stmt->bind_param("iiss", $product_id, $quantity, $date, $notes);
            $stmt->execute();

            // Update product stock
            $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->bind_param("ii", $quantity, $product_id);
            $stmt->execute();

            $conn->commit();
            header("Location: history.php");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Gagal memproses transaksi: " . $e->getMessage();
        }
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Stok Keluar</h1>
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