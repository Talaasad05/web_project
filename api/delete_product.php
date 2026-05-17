<?php
// api/delete_product.php
// ✅ DELETE PRODUCT FROM DATABASE AND REMOVE IMAGE

header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // Validate required field
    if (empty($_POST['id'])) {
        throw new Exception("Product ID is required");
    }
    
    $id = intval($_POST['id']);
    
    // Get product image before deletion
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if (!$product) {
        throw new Exception("Product not found");
    }
    
    // 🗑️ DELETE IMAGE FILE IF EXISTS
    if ($product['image']) {
        // Handle both old path format (images/filename.jpg) and direct filename
        $imagePath1 = __DIR__ . '/../' . $product['image'];
        $imagePath2 = __DIR__ . '/../images/' . basename($product['image']);
        
        if (file_exists($imagePath1)) {
            unlink($imagePath1);
        } elseif (file_exists($imagePath2)) {
            unlink($imagePath2);
        }
    }
    
    // 🗑️ DELETE FROM DATABASE
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
    $stmt->bind_param("i", $id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Product deleted successfully',
        'product_id' => $id
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>