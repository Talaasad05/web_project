<?php
// api/get_orders.php
// ✅ FETCH ALL ORDERS WITH USER AND PRODUCT DETAILS

header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // SQL Query with JOIN to get user data and product items
    $query = "
        SELECT 
            o.id,
            o.user_id,
            u.name as user_name,
            o.total_price,
            o.address,
            o.phone,
            o.status,
            o.payment_method,
            o.created_at,
            GROUP_CONCAT(
                CONCAT(p.name, ' (Qty: ', oi.quantity, ')')
                SEPARATOR ', '
            ) as products
        FROM orders o
        JOIN users u ON o.user_id = u.id
        LEFT JOIN order_items oi ON o.id = oi.order_id
        LEFT JOIN products p ON oi.product_id = p.id
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ";
    
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }
    
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $orders,
        'count' => count($orders)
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
