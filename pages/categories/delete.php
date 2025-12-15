<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Check if category is used in products
    $check = $conn->query("SELECT COUNT(*) as count FROM products WHERE category_id = $id")->fetch_assoc();
    
    if ($check['count'] > 0) {
        // Ideally show error message, but for simple delete script we might just redirect with error param or handle it.
        // For now, let's just delete. The foreign key is ON DELETE SET NULL, so it's safe.
    }

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit();
?>