<?php
header('Content-Type: application/json');
require_once '../config/db.php';

try {
    // ===== VALIDATION =====
    if (
        empty($_POST['name']) ||
        empty($_POST['price']) ||
        empty($_POST['category']) ||
        !isset($_POST['stock'])
    ) {
        throw new Exception("Missing required fields");
    }

    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $discount = isset($_POST['discount']) ? intval($_POST['discount']) : 0;
    $category = trim($_POST['category']);
    $stock = intval($_POST['stock']);
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $benefits = isset($_POST['benefits']) ? trim($_POST['benefits']) : '';
    $ingredients = isset($_POST['ingredients']) ? trim($_POST['ingredients']) : '';
    $usage_text = isset($_POST['usage_text']) ? trim($_POST['usage_text']) : '';

    // ===== IMAGE UPLOAD =====
    $imagePath = null;

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $fileName = $_FILES['image']['name'];
        $tmpName = $_FILES['image']['tmp_name'];
        $fileSize = $_FILES['image']['size'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            throw new Exception("Invalid image type. Allowed: jpg, jpeg, png, webp");
        }

        if ($fileSize > 5 * 1024 * 1024) {
            throw new Exception("Image too large (max 5MB)");
        }

        $newName = 'img_' . uniqid() . '.' . $ext;
        $uploadDir = __DIR__ . '/../images/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fullPath = $uploadDir . $newName;

        if (!move_uploaded_file($tmpName, $fullPath)) {
            throw new Exception("Failed to upload image");
        }

        $imagePath = "images/" . $newName;
    }

    // ===== INSERT PRODUCT =====
    $query = "INSERT INTO products 
              (name, price, discount, category, image, stock, description, benefits, ingredients, usage_text) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($query);

    if (!$stmt) {
        throw new Exception("Prepare error: " . $conn->error);
    }

    // Types: s=string, d=double, i=integer
    // Order: name(s), price(d), discount(i), category(s), image(s), stock(i), description(s), benefits(s), ingredients(s), usage_text(s)
    $stmt->bind_param(
        "sdisssisss",
        $name,
        $price,
        $discount,
        $category,
        $imagePath,
        $stock,
        $description,
        $benefits,
        $ingredients,
        $usage_text
    );

    if (!$stmt->execute()) {
        throw new Exception("Execute error: " . $stmt->error);
    }

    echo json_encode([
        "success" => true,
        "message" => "Product added successfully",
        "image" => $imagePath
    ]);
    $stmt->close();

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}

$conn->close();
?>