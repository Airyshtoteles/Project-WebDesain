<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single category
            $id = $_GET['id'];
            $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            echo json_encode($result->fetch_assoc());
        } else {
            // Get all categories
            $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
            $categories = [];
            while ($row = $result->fetch_assoc()) {
                $categories[] = $row;
            }
            echo json_encode($categories);
        }
        break;

    case 'POST':
        // Create
        $name = $_POST['name'];
        $description = $_POST['description'];
        
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
        }
        break;

    case 'PUT':
        // Update - PHP doesn't parse PUT body automatically for multipart/form-data, 
        // but for JSON input we can use php://input. 
        // However, if we use jQuery $.ajax with type: 'POST' and _method: 'PUT' it's easier, 
        // or just use POST for update with an ID.
        // Let's stick to standard REST if possible, but for simplicity with standard forms, 
        // I'll check if it's a POST with 'action=update' or similar, OR handle raw input.
        
        // Let's try reading raw input for JSON
        if (!$input) {
            // Fallback if sent as x-www-form-urlencoded
            parse_str(file_get_contents("php://input"), $input);
        }
        
        $id = $input['id'];
        $name = $input['name'];
        $description = $input['description'];

        $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $description, $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
        }
        break;

    case 'DELETE':
        // Delete
        if (!$input) {
            parse_str(file_get_contents("php://input"), $input);
        }
        $id = $input['id'];

        // Check usage
        $check = $conn->query("SELECT COUNT(*) as count FROM products WHERE category_id = $id")->fetch_assoc();
        if ($check['count'] > 0) {
             // Optional: Prevent delete or just warn. 
             // For now let's allow but maybe warn in frontend. 
             // But here we just delete (foreign key set null).
        }

        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Kategori berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
        }
        break;
}
?>