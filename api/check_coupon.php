<?php

session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$coupon = trim($data['coupon'] ?? '');

if (empty($coupon)) {

    echo json_encode([
        "status" => "error",
        "msg" => "Empty coupon"
    ]);

    exit;
}

$coupon = mysqli_real_escape_string($conn, $coupon);

$query = mysqli_query($conn, "

    SELECT *

    FROM discounts

    WHERE code = '$coupon'

    AND is_active = 1

    AND (
        start_date IS NULL
        OR start_date <= NOW()
    )

    AND (
        end_date IS NULL
        OR end_date >= NOW()
    )
");

if (mysqli_num_rows($query) == 0) {

    echo json_encode([
        "status" => "error",
        "msg" => "Invalid coupon"
    ]);

    exit;
}

$couponData = mysqli_fetch_assoc($query);

echo json_encode([
    "status" => "ok",
    "discount" => $couponData['amount']
]);