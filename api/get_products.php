<?php
// api/get_products.php
// ✅ FETCH ALL PRODUCTS FROM DATABASE

header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // Prepare and execute query
    $stmt = $conn->prepare("SELECT id, name, image, price, discount, category, stock, created_at, description, benefits, ingredients, usage_text FROM products ORDER BY id DESC");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $products,
        'count' => count($products)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
