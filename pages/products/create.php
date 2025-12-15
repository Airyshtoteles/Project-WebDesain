<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = 0; // Initial stock is 0, added via transactions usually, but let's allow setting it or keep 0. 
    // Requirement says "Stok masuk" transaction for adding stock. 
    // But usually initial stock can be set. Let's assume initial stock is 0 and must be added via transaction for consistency, 
    // OR allow setting it here. Let's allow setting it here for simplicity of "Tambah data barang".
    $stock = $_POST['stock'];

    // Handle Image Upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../assets/images/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = basename($_FILES["image"]["name"]);
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, category_id, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisdis", $name, $category_id, $description, $price, $stock, $image);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menambah barang: " . $conn->error;
    }
}

include '../../includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Barang</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <form method="POST" action="" enctype="multipart/form-data" onsubmit="return validateProductForm()">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <?php 
                    if ($categories->num_rows > 0) {
                        while($cat = $categories->fetch_assoc()): 
                    ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                    <?php 
                        endwhile; 
                    } else {
                        echo '<option value="" disabled>Belum ada kategori tersedia</option>';
                    }
                    ?>
                </select>
                <?php if ($categories->num_rows == 0): ?>
                    <div class="form-text text-danger">Silakan buat kategori terlebih dahulu. <a href="../categories/create.php">Buat Kategori</a></div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" class="form-control" id="price" name="price" required>
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stok Awal</label>
                <input type="number" class="form-control" id="stock" name="stock" value="0" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Gambar</label>
                <input type="file" class="form-control" id="image" name="image">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
function validateProductForm() {
    var price = document.getElementById('price').value;
    var stock = document.getElementById('stock').value;
    
    if (price < 0) {
        alert('Harga tidak boleh negatif');
        return false;
    }
    if (stock < 0) {
        alert('Stok tidak boleh negatif');
        return false;
    }
    return true;
}
</script>

<?php include '../../includes/footer.php'; ?>