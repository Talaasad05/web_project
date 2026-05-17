<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "msg" => "Not logged in"
    ]);
    exit;
}

$uid = (int)$_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "msg" => "No data"
    ]);
    exit;
}

/* =====================
   INPUTS
===================== */

$phone   = trim($data['phone'] ?? '');
$city    = trim($data['city'] ?? '');
$street  = trim($data['street'] ?? '');
$house   = trim($data['house'] ?? '');
$payment = trim($data['payment'] ?? 'cash');

/* =====================
   VALIDATION
===================== */

if (!preg_match('/^((\+970|970|\+972|972)(59|56)\d{7}|05[69]\d{7})$/', $phone)) {

    echo json_encode([
        "status" => "error",
        "msg" => "Invalid phone"
    ]);

    exit;
}

if (empty($city) || empty($street)) {

    echo json_encode([
        "status" => "error",
        "msg" => "Invalid address"
    ]);

    exit;
}

/* =====================
   FULL ADDRESS
===================== */

$address = $city . " - " . $street . " - " . $house;

/* =====================
   SAVE USER INFO
===================== */

$updateUser = $conn->prepare("
    UPDATE users
    SET phone = ?, address = ?
    WHERE id = ?
");

$updateUser->bind_param(
    "ssi",
    $phone,
    $address,
    $uid
);

$updateUser->execute();

/* =====================
   GET CART
===================== */

$cart = mysqli_query($conn, "
    SELECT c.*, p.price
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = $uid
");

if (mysqli_num_rows($cart) == 0) {

    echo json_encode([
        "status" => "empty"
    ]);

    exit;
}

/* =====================
   CALCULATE TOTAL
===================== */

$total = 0;
$items = [];

while ($row = mysqli_fetch_assoc($cart)) {

    $total += $row['price'] * $row['quantity'];

    $items[] = $row;
}

/* =====================
   CREATE ORDER
===================== */

$stmt = $conn->prepare("
    INSERT INTO orders
    (
        user_id,
        total_price,
        phone,
        address,
        status,
        payment_method
    )
    VALUES
    (
        ?, ?, ?, ?, 'pending', ?
    )
");

$stmt->bind_param(
    "idsss",
    $uid,
    $total,
    $phone,
    $address,
    $payment
);

$stmt->execute();

$order_id = $stmt->insert_id;

/* =====================
   ORDER ITEMS
===================== */

$item_stmt = $conn->prepare("
    INSERT INTO order_items
    (
        order_id,
        product_id,
        quantity,
        price
    )
    VALUES
    (
        ?, ?, ?, ?
    )
");

foreach ($items as $item) {

    $pid   = (int)$item['product_id'];
    $qty   = (int)$item['quantity'];
    $price = (float)$item['price'];

    $item_stmt->bind_param(
        "iiid",
        $order_id,
        $pid,
        $qty,
        $price
    );

    $item_stmt->execute();
}

/* =====================
   CLEAR CART
===================== */

mysqli_query($conn, "
    DELETE FROM cart
    WHERE user_id = $uid
");

/* =====================
   RESPONSE
===================== */

echo json_encode([
    "status" => "ok",
    "order_id" => $order_id,
    "total" => $total
]);
?>