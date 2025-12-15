<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Get image to delete file
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if ($product && $product['image']) {
        $file_path = "../../assets/images/" . $product['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit();
?>