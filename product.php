<?php
require_once 'config/db.php';

if (!isset($_GET['id'])) {
    die("Product not found");
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");

if (mysqli_num_rows($query) == 0) {
    die("Product not found");
}

$product = mysqli_fetch_assoc($query);

/* =====================
   IMAGE FIX (images folder)
===================== */

$imagePath = !empty($product['image'])
    ? "images/" . $product['image']
    : "images/default.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($product['name']) ?></title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* CSS كما هو بدون تغيير */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:#f8f3ee;
    padding:50px;
}

.product-page{
    max-width:1200px;
    margin:auto;
    background:white;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 10px 40px rgba(0,0,0,0.12);
    display:flex;
    gap:50px;
    padding:40px;
}

.product-image{ flex:1; }

.product-image img{
    width:100%;
    height:650px;
    object-fit:cover;
    border-radius:25px;
}

.product-info{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.badge{
    display:inline-block;
    width:max-content;
    padding:8px 18px;
    border-radius:30px;
    background:#8a5a3c;
    color:white;
    font-size:14px;
    margin-bottom:20px;
}

.product-info h1{
    font-size:42px;
    color:#5a3927;
    margin-bottom:15px;
}

.price{
    font-size:34px;
    color:#a36b43;
    font-weight:bold;
    margin-bottom:25px;
}

.description{
    font-size:17px;
    line-height:1.9;
    color:#555;
    margin-bottom:30px;
}

.info-box{
    background:#faf6f1;
    padding:20px;
    border-radius:20px;
    margin-bottom:18px;
}

.info-box h3{
    color:#5a3927;
    margin-bottom:10px;
    font-size:20px;
}

.info-box p{
    color:#666;
    line-height:1.8;
    font-size:15px;
}

.buttons{
    display:flex;
    gap:20px;
    margin-top:25px;
}

.btn{
    padding:15px 35px;
    border:none;
    border-radius:40px;
    cursor:pointer;
    font-size:16px;
    transition:0.3s;
    text-decoration:none;
    text-align:center;
}

.cart-btn{
    background:#8a5a3c;
    color:white;
}

.cart-btn:hover{
    background:#6d472d;
    transform:scale(1.05);
}

.back-btn{
    background:#ddd;
    color:#333;
}

.back-btn:hover{
    background:#bbb;
}

@media(max-width:950px){
    .product-page{
        flex-direction:column;
    }

    .product-image img{
        height:450px;
    }
}
</style>
</head>

<body>

<div class="product-page">

    <!-- IMAGE -->
    <div class="product-image">
        <img src="<?= htmlspecialchars($imagePath) ?>" alt="">
    </div>

    <!-- INFO -->
    <div class="product-info">

        <?php if (!empty($product['badge'])): ?>
            <div class="badge">
                <?= htmlspecialchars($product['badge']) ?>
            </div>
        <?php endif; ?>

        <h1><?= htmlspecialchars($product['name']) ?></h1>

        <div class="price">
            $<?= htmlspecialchars($product['price']) ?>
        </div>

        <div class="description">
            <?= htmlspecialchars($product['description'] ?? 'No description available') ?>
        </div>

        <div class="info-box">
            <h3><i class="fa-solid fa-star"></i> Benefits</h3>
            <p><?= htmlspecialchars($product['benefits'] ?? '-') ?></p>
        </div>

        <div class="info-box">
            <h3><i class="fa-solid fa-leaf"></i> Ingredients</h3>
            <p><?= htmlspecialchars($product['ingredients'] ?? '-') ?></p>
        </div>

        <div class="info-box">
            <h3><i class="fa-solid fa-heart"></i> How To Use</h3>
            <p><?= htmlspecialchars($product['usage_text'] ?? '-') ?></p>
        </div>

        <div class="buttons">

            <button class="btn cart-btn">
                Add To Cart
            </button>

            <a href="shop.php" class="btn back-btn">
                Back To Shop
            </a>

        </div>

    </div>

</div>

</body>
</html>