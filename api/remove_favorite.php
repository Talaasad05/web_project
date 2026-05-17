<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error"]);
    exit;
}

$uid = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);

$pid = (int)$data['product_id'];

mysqli_query($conn, "
    DELETE FROM favorites
    WHERE user_id = $uid
    AND product_id = $pid
");

echo json_encode(["status" => "ok"]);
?>