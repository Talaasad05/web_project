<?php
// api/update_product.php
// ✅ UPDATE PRODUCT IN DATABASE

header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // Validate required fields
    if (empty($_POST['id']) || empty($_POST['name']) || empty($_POST['price']) || empty($_POST['category'])) {
        throw new Exception("Missing required fields");
    }
    
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $discount = intval($_POST['discount'] ?? 0);
    $category = trim($_POST['category']);
    $stock = intval($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $benefits = trim($_POST['benefits'] ?? '');
    $ingredients = trim($_POST['ingredients'] ?? '');
    $usage_text = trim($_POST['usage_text'] ?? '');
    
    // Get current product data
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    if (!$stmt) throw new Exception("Prepare failed: " . $conn->error);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    
    if (!$product) {
        throw new Exception("Product not found");
    }
    
    $image = $product['image'];
    
    // 📸 HANDLE IMAGE UPLOAD (if new image provided)
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../images/';
        
        // Delete old image if exists (check both formats)
        if ($image) {
            // Try both paths (with and without "images/" prefix)
            $oldPath1 = $uploadDir . basename($image);
            $oldPath2 = __DIR__ . '/../' . $image;
            
            if (file_exists($oldPath1)) {
                unlink($oldPath1);
            } elseif (file_exists($oldPath2)) {
                unlink($oldPath2);
            }
        }
        
        // Validate image file
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowed)) {
            throw new Exception("Invalid image format. Allowed: jpg, jpeg, png, gif, webp");
        }
        
        // Validate file size (max 5MB)
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            throw new Exception("Image size exceeds 5MB limit");
        }
        
        // Generate unique filename
        $image = 'images/' . time() . '_' . uniqid() . '.' . $fileExt;
        $uploadPath = __DIR__ . '/../' . $image;
        
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
            throw new Exception("Failed to upload image");
        }
    }
    
    // 🔄 UPDATE DATABASE WITH PREPARED STATEMENT
    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, discount = ?, category = ?, image = ?, stock = ?, description = ?, benefits = ?, ingredients = ?, usage_text = ? WHERE id = ?");
    
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("sdisssisssi", $name, $price, $discount, $category, $image, $stock, $description, $benefits, $ingredients, $usage_text, $id);
    
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Product updated successfully',
        'product_id' => $id,
        'image' => $image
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