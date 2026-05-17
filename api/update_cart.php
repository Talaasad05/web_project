<?php
session_start();
require_once '../config/db.php';

$id = (int)$_POST['id'];
$change = (int)$_POST['change'];
$uid = (int)$_SESSION['user_id'];

// زيادة أو نقصان داخل الداتابيس مباشرة
mysqli_query($conn,
    "UPDATE cart 
     SET quantity = GREATEST(quantity + $change, 1)
     WHERE id = $id AND user_id = $uid");

echo json_encode(["status" => "ok"]);