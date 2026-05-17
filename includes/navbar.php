<?php
// includes/navbar.php
// هاد الملف بيُضمَّن في كل صفحة بـ include
// session_start() لازم تكون مفعّلة في الصفحة الأم

// احسب عدد الكارت إذا في يوزر مسجّل
$cart_count = 0;
if (isset($_SESSION['user_id']) && isset($conn)) {
    $uid = (int)$_SESSION['user_id'];
    $r   = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id=$uid");
    $cart_count = mysqli_fetch_assoc($r)['total'] ?? 0;
}
?>
<div class="navbar">

    <h2 class="logo">Glow Skin</h2>

    <ul class="nav-links">
        <li><a href="home.html">HOME</a></li>
        <li><a href="about.php">ABOUT US</a></li>
        <li><a href="shop.php">SHOP</a></li>
    </ul>

    <div class="nav-right">
        <input type="text" placeholder="Search">
        <button>Search</button>

        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- يوزر مسجّل دخول -->
            <a href="cart.html" style="text-decoration:none; color:inherit;">
                🛒 <span id="cart-counter"><?php echo $cart_count; ?></span>
            </a>
            <span>❤</span>
            <span style="font-size:14px; color:#8a5a3c; font-weight:bold;">
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
            <a href="logout.php"
               style="font-size:13px; color:#8a5a3c; text-decoration:none; margin-left:5px;">
                Logout
            </a>
        <?php else: ?>
            <!-- زائر -->
            <a href="cart.html" style="text-decoration:none; color:inherit;">🛒</a>
            <span>❤</span>
            <a href="login.php"
               style="font-size:13px; background:#8a5a3c; color:white;
                      padding:6px 12px; border-radius:6px; text-decoration:none;">
                Login
            </a>
        <?php endif; ?>
    </div>

</div>
