<?php
// shop.php
session_start();
require_once 'config/db.php';

// =============================================
// AJAX: Toggle Favorite
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_fav'])) {
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'login_required']);
        exit;
    }

    $uid = (int)$_SESSION['user_id'];
    $pid = (int)$_POST['product_id'];

    $check = mysqli_query($conn,
        "SELECT id FROM favorites WHERE user_id=$uid AND product_id=$pid");

    if (mysqli_num_rows($check) > 0) {
        mysqli_query($conn,
            "DELETE FROM favorites WHERE user_id=$uid AND product_id=$pid");
        echo json_encode(['status' => 'removed']);
    } else {
        mysqli_query($conn,
            "INSERT INTO favorites (user_id, product_id) VALUES ($uid, $pid)");
        echo json_encode(['status' => 'added']);
    }
    exit;
}

// =============================================
// AJAX: Add to Cart
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cart'])) {
    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => 'login_required']);
        exit;
    }

    $uid = (int)$_SESSION['user_id'];
    $pid = (int)$_POST['product_id'];

    $check = mysqli_query($conn,
        "SELECT id, quantity FROM cart WHERE user_id=$uid AND product_id=$pid");

    if ($row = mysqli_fetch_assoc($check)) {
        $new_qty = $row['quantity'] + 1;
        mysqli_query($conn,
            "UPDATE cart SET quantity=$new_qty WHERE user_id=$uid AND product_id=$pid");
    } else {
        mysqli_query($conn,
            "INSERT INTO cart (user_id, product_id, quantity) VALUES ($uid, $pid, 1)");
    }

    $r     = mysqli_query($conn,
        "SELECT SUM(quantity) as total FROM cart WHERE user_id=$uid");
    $total = mysqli_fetch_assoc($r)['total'] ?? 0;

    echo json_encode(['status' => 'added', 'cart_count' => (int)$total]);
    exit;
}

// =============================================
// جلب المنتجات من الداتابيس
// =============================================
$products_result = mysqli_query($conn, "SELECT * FROM products ORDER BY id LIMIT 6");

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

// عدد الكارت للنافبار
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $cr  = mysqli_query($conn,
        "SELECT SUM(quantity) as total FROM cart WHERE user_id=$uid");
    $cart_count = (int)(mysqli_fetch_assoc($cr)['total'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Glow Skin Shop</title>
    <link rel="stylesheet" href="css/shop.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="back">

<?php include 'nav.php'; ?>






<div class="products-container">

    <?php while ($product = mysqli_fetch_assoc($products_result)):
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
                <a href="product.php?id=<?= $product['id'] ?>" class="view-btn">View Product</a>

                <span class="favorite <?= $is_fav ? 'active' : '' ?>"
                      onclick="toggleFavorite(this, <?= $pid ?>)">
                <?= $is_fav ? '❤' : '♡' ?>
            </span>

                <span class="cart" onclick="addToCart(this, <?= $pid ?>)">🛒</span>
            </div>

        </div>

    <?php endwhile; ?>

</div>

<div class="load-more-wrap">
    <button id="loadMoreBtn">Load More</button>
</div>

<!--</div>-->

<!-- ===================== GALLERY ===================== -->
<div class="gallery-section">

    <p class="top-text">Discover moments that inspire and connect us.</p>

    <div class="gallery-wrapper">
        <div class="gallery" id="gallery">

            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g1.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g2.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g3.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g4.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g5.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g6.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g7.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g8.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g9.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>
            <div class="img-box" onclick="toggleIcons(this)">
                <img src="images/g10.jpg">
                <div class="overlay">
                    <i class="fa-brands fa-instagram icon"></i>
                    <i class="fa-brands fa-facebook icon"></i>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ===================== MOVING STRIP ===================== -->
<div class="moving-strip">
    <div class="strip-track">
        <span> Glow Skin ✨</span>
        <span>Natural Beauty ✨ </span>
        <span>20% OFF ✨  </span>
        <span>Shop Now ✨ </span>
        <span> New Collection ✨</span>
        <span> Glow Skin ✨</span>
        <span>Natural Beauty ✨ </span>
        <span>20% OFF ✨  </span>
        <span>Shop Now ✨ </span>
        <span> New Collection ✨</span>
    </div>
</div>
<script>
    function toggleFavorite(icon, productId) {
        fetch('shop.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'toggle_fav=1&product_id=' + productId
        })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'login_required') {
                    alert('Please login to save favorites!');
                    window.location.href = 'login.php';
                    return;
                }
                icon.classList.toggle('active');
                icon.innerHTML = icon.classList.contains('active') ? '❤' : '♡';
            })
            .catch(() => alert('Something went wrong, try again.'));
    }

    function addToCart(btn, productId) {
        fetch('shop.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'add_cart=1&product_id=' + productId
        })
            .then(r => r.json())
            .then(data => {
                if (data.status === 'login_required') {
                    alert('Please login to add to cart!');
                    window.location.href = 'login.php';
                    return;
                }
                const counter = document.getElementById('cart-counter');
                if (counter) counter.textContent = data.cart_count;
                btn.textContent = '✅';
                setTimeout(() => btn.textContent = '🛒', 1200);
            })
            .catch(() => alert('Something went wrong, try again.'));
    }

    // Gallery
    const gallery = document.getElementById("gallery");
    if (gallery) {
        let isDown = false, startX, scrollLeft;
        gallery.addEventListener("mousedown", (e) => {
            isDown = true;
            gallery.style.cursor = "grabbing";
            startX = e.pageX;
            scrollLeft = gallery.scrollLeft;
        });
        gallery.addEventListener("mouseup",    () => { isDown = false; gallery.style.cursor = "grab"; });
        gallery.addEventListener("mouseleave", () => { isDown = false; gallery.style.cursor = "grab"; });
        gallery.addEventListener("mousemove",  (e) => {
            if (!isDown) return;
            e.preventDefault();
            gallery.scrollLeft = scrollLeft - (e.pageX - startX) * 1.5;
        });
    }

    function toggleIcons(element) {
        element.classList.toggle("active");
    }

    // ===== LOAD MORE =====
    const loadBtn = document.getElementById("loadMoreBtn");
    if (loadBtn) {
        let offset = 6;
        loadBtn.addEventListener("click", function () {
            fetch("load_products.php?offset=" + offset)
                .then(res => res.text())
                .then(data => {
                    if (data.trim() === "") {
                        loadBtn.textContent = "No more products";
                        loadBtn.disabled = true;
                        return;
                    }
                    document.querySelector(".products-container")
                        .insertAdjacentHTML("beforeend", data);
                    offset += 6;
                })
                .catch(() => alert('Failed to load products.'));
        });
    }
</script>











<!--<script>-->
<!--    // =============================================-->
<!--    // Cart & Favorites — AJAX مع الداتابيس-->
<!--    // =============================================-->
<!---->
<!--    function toggleFavorite(icon, productId) {-->
<!--        fetch('shop.php', {-->
<!--            method: 'POST',-->
<!--            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },-->
<!--            body: 'toggle_fav=1&product_id=' + productId-->
<!--        })-->
<!--            .then(r => r.json())-->
<!--            .then(data => {-->
<!--                if (data.status === 'login_required') {-->
<!--                    alert('Please login to save favorites!');-->
<!--                    window.location.href = 'login.php';-->
<!--                    return;-->
<!--                }-->
<!--                icon.classList.toggle('active');-->
<!--                icon.innerHTML = icon.classList.contains('active') ? '❤' : '♡';-->
<!--            })-->
<!--            .catch(() => alert('Something went wrong, try again.'));-->
<!--    }-->
<!---->
<!--    function addToCart(btn, productId) {-->
<!--        fetch('shop.php', {-->
<!--            method: 'POST',-->
<!--            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },-->
<!--            body: 'add_cart=1&product_id=' + productId-->
<!--        })-->
<!--            .then(r => r.json())-->
<!--            .then(data => {-->
<!--                if (data.status === 'login_required') {-->
<!--                    alert('Please login to add to cart!');-->
<!--                    window.location.href = 'login.php';-->
<!--                    return;-->
<!--                }-->
<!--                // تحديث عداد الكارت في النافبار-->
<!--                const counter = document.getElementById('cart-counter');-->
<!--                if (counter) counter.textContent = data.cart_count;-->
<!---->
<!--                btn.textContent = '✅';-->
<!--                setTimeout(() => btn.textContent = '🛒', 1200);-->
<!--            })-->
<!--            .catch(() => alert('Something went wrong, try again.'));-->
<!--    }-->
<!---->
<!--    // =============================================-->
<!--    // Gallery drag scroll — نفس shop.js بتاعك-->
<!--    // =============================================-->
<!--    const gallery = document.getElementById("gallery");-->
<!--    let isDown = false, startX, scrollLeft;-->
<!---->
<!--    gallery.addEventListener("mousedown", (e) => {-->
<!--        isDown = true;-->
<!--        gallery.style.cursor = "grabbing";-->
<!--        startX = e.pageX;-->
<!--        scrollLeft = gallery.scrollLeft;-->
<!--    });-->
<!--    gallery.addEventListener("mouseup",    () => { isDown = false; gallery.style.cursor = "grab"; });-->
<!--    gallery.addEventListener("mouseleave", () => { isDown = false; gallery.style.cursor = "grab"; });-->
<!--    gallery.addEventListener("mousemove",  (e) => {-->
<!--        if (!isDown) return;-->
<!--        e.preventDefault();-->
<!--        gallery.scrollLeft = scrollLeft - (e.pageX - startX) * 1.5;-->
<!--    });-->
<!---->
<!--    function toggleIcons(element) {-->
<!--        element.classList.toggle("active");-->
<!--    }-->
<!--</script>-->
<!--<script src="script/shop.js"></script>-->
</body>
</html>
