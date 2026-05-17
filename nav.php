
<link rel="stylesheet" href="css/navbar.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<nav class="navbar">
    
    <div class="logo">
        Glow Haven
    </div>

    <ul class="nav-links">
        <li><a href="home.php">HOME</a></li>
        <li><a href="about.php">ABOUT US</a></li>
        <li><a href="contactus.php">CONTACT US</a></li>
        <li><a href="shop.php">SHOP</a></li>
        <li><a href="Language.php">LANGUAGE</a></li>
    </ul>

    <div class="nav-right">

        <div class="search-box">
            <input type="text" placeholder="Search">
            <button>Search</button>
        </div>

        <div class="icons">

            <a href="cart.php" style="position: relative;">
                <i class="fa-solid fa-cart-shopping"></i>

                <span id="cart-counter"
                      style="position:absolute;top:-8px;right:-10px;
                             background:red;color:white;
                             border-radius:50%;padding:2px 6px;
                             font-size:12px;">
                    0
                </span>
            </a>

            <a href="favorites.php">
                <i class="fa-solid fa-heart"></i>
            </a>

            <!-- 👇 الفرق بين admin و user -->
            <a href="<?php
                echo (isset($_SESSION['role']) && $_SESSION['role'] === 'admin')
                    ? 'Admin_products.php'
                    : 'profile.php';
            ?>">
                <i class="fa-solid fa-user"></i>
            </a>

        </div>

    </div>

</nav>