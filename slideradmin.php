<style>
:root {
    --sidebar-bg: #3e2723;
    --hover-bg: #5d4037;
    --accent-brown: #6d4c41;
    --text-light: #d7ccc8;
}

.sidebar {
    width: 260px;
    height: 100vh;
    background-color: var(--sidebar-bg);
    color: white;
    display: flex;
    flex-direction: column;
    padding: 20px 0;
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar-header {
    text-align: center;
    margin-bottom: 30px;
}

.brand-name {
    font-size: 1.5rem;
    margin-bottom: 15px;
}

.admin-logo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--hover-bg);
}

.nav-links {
    flex-grow: 1;
    padding: 0 10px;
}

.nav-link {
    display: flex;
    align-items: center;
    padding: 12px 20px;
    color: var(--text-light);
    text-decoration: none;
    margin-bottom: 8px;
    border-radius: 8px;
    transition: 0.3s;
}

.nav-link:hover {
    background-color: var(--hover-bg);
    color: white;
}

/* ACTIVE */
.nav-link.active {
    background-color: var(--hover-bg);
    color: white;
}

.sidebar-footer {
    padding: 0 20px;
}

.logout-btn {
    width: 100%;
    padding: 12px;
    background: var(--accent-brown);
    color: white;
    border: none;
    border-radius: 25px;
}
</style>

<?php
$current = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">

    <div class="sidebar-header">
        <h2 class="brand-name">Glow Haven</h2>
        <img src="https://via.placeholder.com/100" class="admin-logo">
    </div>

    <nav class="nav-links">

        <a href="home.php"
           class="nav-link <?= $current == 'home.php' ? 'active' : '' ?>">
            Home
        </a>

        <a href="Admin_products.php"
           class="nav-link <?= $current == 'Admin_products.php' ? 'active' : '' ?>">
            Products
        </a>

        <a href="AdminCustomer.php"
           class="nav-link <?= $current == 'AdminCustomer.php' ? 'active' : '' ?>">
            Customers
        </a>

        <a href="orders.php"
           class="nav-link <?= $current == 'orders.php' ? 'active' : '' ?>">
            Orders
        </a>

    </nav>

    <div class="sidebar-footer">
        <div style="text-align:center; margin-bottom:15px;">
            <strong>Hello Admin</strong>
        </div>

        <a href="logout.php" class="logout-btn" style="display:block; text-align:center; text-decoration:none;">
    LOG OUT
</a>
    </div>

</aside>