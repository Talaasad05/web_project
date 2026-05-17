<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

// آخر order للمستخدم
$order = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT *
    FROM orders
    WHERE user_id = $uid
    ORDER BY id DESC
    LIMIT 1
"));

if (!$order) {
    echo "No order found";
    exit;
}

// items
$order_id = $order['id'];

$items = mysqli_query($conn, "
    SELECT oi.*, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Confirmation</title>
  <link rel="stylesheet" href="css/confirmation.css">
</head>

<body>

<div class="confirmation">

    <h2>✅ Thank you for your order!</h2>

    <p>Order ID: #<?php echo $order['id']; ?></p>

    <p>Phone: <?php echo htmlspecialchars($order['phone']); ?></p>

    <p>Address: <?php echo htmlspecialchars($order['address']); ?></p>

    <p>Status: <?php echo htmlspecialchars($order['status']); ?></p>

    <h3>Order Summary</h3>

    <ul>
        <?php while ($item = mysqli_fetch_assoc($items)): ?>
            <li>
                <?php echo $item['name']; ?> -
                $<?php echo number_format($item['price'], 2); ?>
                x <?php echo $item['quantity']; ?>
            </li>
        <?php endwhile; ?>
    </ul>

    <p>
        <strong>Total:</strong>
        $<?php echo number_format($order['total_price'], 2); ?>
    </p>

    <p>
        <strong>Payment Method:</strong>
        <?php echo ucfirst($order['payment_method']); ?>
    </p>

    <button onclick="window.location.href='home.php'">
        🏠 Back to Home
    </button>

</div>

</body>
</html>