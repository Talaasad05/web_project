<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];

/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $skin_type = mysqli_real_escape_string($conn, $_POST['skin_type']);

    if (!empty($_POST['password']) || !empty($_POST['confirm_password'])) {

        if ($_POST['password'] === $_POST['confirm_password']) {

            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            mysqli_query($conn, "
                UPDATE users SET 
                    name='$name',
                    email='$email',
                    phone='$phone',
                    address='$address',
                    skin_type='$skin_type',
                    password='$password'
                WHERE id=$uid
            ");

        } else {
            echo "<script>alert('Passwords do not match');</script>";
        }

    } else {

        mysqli_query($conn, "
            UPDATE users SET 
                name='$name',
                email='$email',
                phone='$phone',
                address='$address',
                skin_type='$skin_type'
            WHERE id=$uid
        ");
    }

    header("Location: profile.php");
    exit;
}

/* USER */
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id=$uid");
$user = mysqli_fetch_assoc($user_query);

/* ORDERS */
$orders = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE user_id=$uid
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile</title>

<link rel="stylesheet" href="css/profile.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.logout-btn {
    padding: 10px 15px;
    background: #b71c1c;
    color: white;
    border-radius: 10px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.logout-btn:hover {
    background: #8e0000;
}
</style>

</head>

<body>

<?php include 'nav.php'; ?>

<div class="profile-container">

    <!-- LEFT -->
    <div class="profile-card">

        <div class="avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="info-box">

            <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>

            <?php if (!empty($user['phone'])): ?>
                <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']); ?></p>
            <?php endif; ?>

            <?php if (!empty($user['address'])): ?>
                <p><strong>Address:</strong> <?= htmlspecialchars($user['address']); ?></p>
            <?php endif; ?>

            <p><strong>Skin Type:</strong> <?= htmlspecialchars($user['skin_type']); ?></p>

        </div>

        <!-- BUTTONS -->
        <div style="display:flex; gap:10px; justify-content:center; margin-top:15px; flex-wrap:wrap;">

            <button class="edit-btn" onclick="toggleForm()">
                Edit Profile
            </button>

            <a href="logout.php" class="logout-btn">
                Logout
            </a>

        </div>

        <!-- FORM -->
        <form method="POST" class="edit-form" id="editForm">

            <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']); ?>">
            <input type="text" name="address" value="<?= htmlspecialchars($user['address']); ?>">

            <select name="skin_type">
                <option value="oily" <?= $user['skin_type']=='oily'?'selected':'' ?>>Oily</option>
                <option value="dry" <?= $user['skin_type']=='dry'?'selected':'' ?>>Dry</option>
                <option value="combo" <?= $user['skin_type']=='combo'?'selected':'' ?>>Combo</option>
                <option value="normal" <?= $user['skin_type']=='normal'?'selected':'' ?>>Normal</option>
            </select>

            <input type="password" name="password" placeholder="New Password">
            <input type="password" name="confirm_password" placeholder="Confirm Password">

            <button type="submit" name="update_profile" class="save-btn">
                Save Changes
            </button>

        </form>

    </div>

    <!-- RIGHT -->
    <div class="orders-card">

        <h3>My Orders</h3>

        <?php if (mysqli_num_rows($orders) == 0): ?>
            <p class="empty">No orders yet</p>
        <?php else: ?>

            <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                <div class="order">

                    <div>
                        <p><strong>Order #<?= $order['id']; ?></strong></p>
                        <small><?= $order['created_at']; ?></small>
                        <p>Status: <?= htmlspecialchars($order['status']); ?></p>
                    </div>

                    <div class="price">
                        $<?= number_format($order['total_price'], 2); ?>
                    </div>

                </div>
            <?php endwhile; ?>

        <?php endif; ?>

    </div>

</div>

<script>
function toggleForm() {
    let form = document.getElementById("editForm");
    form.style.display = (form.style.display === "block") ? "none" : "block";
}
</script>

</body>
</html>