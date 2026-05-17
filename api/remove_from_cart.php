<?php
session_start();
require_once '../config/db.php';

$id = (int)$_POST['id'];
$uid = (int)$_SESSION['user_id'];

mysqli_query($conn,
    "DELETE FROM cart WHERE id = $id AND user_id = $uid");

echo json_encode(["status" => "deleted"]);