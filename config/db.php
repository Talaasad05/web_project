<?php
// config/db.php
// ضعي هاد الملف داخل مجلد config/

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP افتراضياً بدون باسوورد
define('DB_NAME', 'glow_skin');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
