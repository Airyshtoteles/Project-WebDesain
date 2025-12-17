<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'POST':
        $product_id = $_POST['product_id'];
        $type = $_POST['type']; // 'in' or 'out'
        $quantity = $_POST['quantity'];
        $notes = $_POST['notes'];
        $date = date('Y-m-d H:i:s');

        if ($type == 'out') {
            // Check stock
            $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $current_stock = $stmt->get_result()->fetch_assoc()['stock'];

            if ($current_stock < $quantity) {
                echo json_encode(['status' => 'error', 'message' => 'Stok tidak mencukupi! Stok saat ini: ' . $current_stock]);
                exit;
            }
        }

        $conn->begin_transaction();
        try {
            // Insert transaction
            $stmt = $conn->prepare("INSERT INTO transactions (product_id, type, quantity, date, notes) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isiss", $product_id, $type, $quantity, $date, $notes);
            $stmt->execute();

            // Update stock
            if ($type == 'in') {
                $stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
            } else {
                $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            }
            $stmt->bind_param("ii", $quantity, $product_id);
            $stmt->execute();

            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'Transaksi berhasil disimpan']);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
        break;
}
?>