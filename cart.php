<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Glow Haven</title>

    <link rel="stylesheet" href="css/cart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php include 'nav.php'; ?>

<div class="products" id="cart-items"></div>

<div class="cart-summary">
    <div class="summary-card">
        <div class="summary-row">
            <span>Total Price</span>
            <strong id="cart-total">$0.00</strong>
        </div>

        <p class="summary-note">
            Automatically updates when quantity changes or a product is removed.
        </p>
    </div>

    <button class="checkout-btn" onclick="window.location.href='checkout.php'">
        Checkout
    </button>
</div>

<script src="script/cart.js"></script>

</body>
</html>