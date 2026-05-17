<?php
// api/update_order_status.php
// ✅ UPDATE ORDER STATUS WITH STOCK DEDUCTION (TRANSACTION)

header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // Validate input
    if (empty($_POST['order_id']) || empty($_POST['new_status'])) {
        throw new Exception("Order ID and Status are required");
    }
    
    $order_id = intval($_POST['order_id']);
    $new_status = trim($_POST['new_status']);
    
    // Validate status
    $valid_statuses = ['pending', 'processing', 'delivered', 'cancelled'];
    if (!in_array($new_status, $valid_statuses)) {
        throw new Exception("Invalid status provided");
    }
    
    // ========== START TRANSACTION ==========
    $conn->begin_transaction();
    
    try {
        // Get current order status
        $stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
        if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();
        
        if (!$order) {
            throw new Exception("Order not found");
        }
        
        $current_status = $order['status'];
        
        // 🔄 UPDATE ORDER STATUS
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
        $stmt->bind_param("si", $new_status, $order_id);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to update order: " . $stmt->error);
        }
        
        // 📦 IF STATUS CHANGED TO 'DELIVERED', DEDUCT STOCK
        if ($new_status === 'delivered' && $current_status !== 'delivered') {
            // Get all items in this order
            $stmt = $conn->prepare("SELECT product_id, quantity FROM order_items WHERE order_id = ?");
            if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $items_result = $stmt->get_result();
            
            // Deduct stock for each product
            while ($item = $items_result->fetch_assoc()) {
                $product_id = $item['product_id'];
                $quantity = $item['quantity'];
                
                // Check if stock is sufficient
                $check_stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
                if (!$check_stmt) throw new Exception("Prepare failed: " . $conn->error);
                $check_stmt->bind_param("i", $product_id);
                $check_stmt->execute();
                $product = $check_stmt->get_result()->fetch_assoc();
                
                if (!$product || $product['stock'] < $quantity) {
                    throw new Exception("Insufficient stock for product ID: $product_id");
                }
                
                // Deduct stock
                $update_stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                if (!$update_stmt) throw new Exception("Prepare failed: " . $conn->error);
                $update_stmt->bind_param("ii", $quantity, $product_id);
                
                if (!$update_stmt->execute()) {
                    throw new Exception("Failed to update stock: " . $update_stmt->error);
                }
            }
        }
        
        // ========== COMMIT TRANSACTION ==========
        $conn->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Order status updated successfully',
            'order_id' => $order_id,
            'new_status' => $new_status
        ]);
        
    } catch (Exception $e) {
        // ========== ROLLBACK ON ERROR ==========
        $conn->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}

$conn->close();
?>
