<?php
// load_products.php
session_start();
require_once 'config/db.php';

$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 6;
$limit  = 6;

// جلب المنتجات
$result = mysqli_query($conn,
        "SELECT * FROM products ORDER BY id LIMIT $offset, $limit"
);

// جلب فيفوريتس اليوزر الحالي
$user_favorites = [];
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $fav = mysqli_query($conn,
            "SELECT product_id FROM favorites WHERE user_id=$uid");
    while ($f = mysqli_fetch_assoc($fav)) {
        $user_favorites[] = (int)$f['product_id'];
    }
}

while ($product = mysqli_fetch_assoc($result)):
    $pid    = (int)$product['id'];
    $is_fav = in_array($pid, $user_favorites);
    ?>

    <div class="product-card" data-id="<?= $pid ?>">

        <?php if (!empty($product['badge'])): ?>
            <span class="badge"><?= htmlspecialchars($product['badge']) ?></span>
        <?php endif; ?>

        <img src="<?= htmlspecialchars($product['image']) ?>"
             alt="<?= htmlspecialchars($product['name']) ?>">

        <h3><?= htmlspecialchars($product['name']) ?></h3>

        <p class="price">$<?= number_format($product['price'], 2) ?></p>

        <div class="product-actions">

            <a href="product.php?id=<?= $pid ?>" class="view-btn">View Product</a>

            <span class="favorite <?= $is_fav ? 'active' : '' ?>"
                  onclick="toggleFavorite(this, <?= $pid ?>)">
                <?= $is_fav ? '❤' : '♡' ?>
            </span>

            <span class="cart" onclick="addToCart(this, <?= $pid ?>)">🛒</span>

        </div>

    </div>

<?php endwhile; ?>