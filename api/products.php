<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

// Helper to handle JSON input if not multipart
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            echo json_encode($result->fetch_assoc());
        } else {
            $query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC";
            $result = $conn->query($query);
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            echo json_encode($products);
        }
        break;

    case 'POST':
        // Check if it's a DELETE spoofed as POST (sometimes used, but here we use real DELETE or JSON)
        // Check if it's an UPDATE (ID present)
        
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $name = $_POST['name'];
        $category_id = $_POST['category_id'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $stock = $_POST['stock'];
        
        // Handle Image
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../assets/images/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
            $new_filename = uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image = $new_filename;
            }
        }

        if ($id) {
            // UPDATE
            // Get old image if new one is uploaded
            if ($image) {
                $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $old_img = $stmt->get_result()->fetch_assoc()['image'];
                if ($old_img && file_exists("../assets/images/" . $old_img)) {
                    unlink("../assets/images/" . $old_img);
                }
                
                $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, stock=?, image=? WHERE id=?");
                $stmt->bind_param("sisdisi", $name, $category_id, $description, $price, $stock, $image, $id);
            } else {
                $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, stock=? WHERE id=?");
                $stmt->bind_param("sisdii", $name, $category_id, $description, $price, $stock, $id);
            }
            
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Barang berhasil diupdate']);
            } else {
                echo json_encode(['status' => 'error', 'message' => $conn->error]);
            }

        } else {
            // CREATE
            $stmt = $conn->prepare("INSERT INTO products (name, category_id, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sisdis", $name, $category_id, $description, $price, $stock, $image);
            
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Barang berhasil ditambahkan']);
            } else {
                echo json_encode(['status' => 'error', 'message' => $conn->error]);
            }
        }
        break;

    case 'DELETE':
        if (!$input) {
            parse_str(file_get_contents("php://input"), $input);
        }
        $id = $input['id'];

        // Delete image
        $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();
        
        if ($product && $product['image']) {
            $file_path = "../assets/images/" . $product['image'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Barang berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
        }
        break;
}
?>