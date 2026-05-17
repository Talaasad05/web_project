<?php
session_start();
require_once 'config/db.php';

// إذا مسجّل دخول مسبقاً
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: Admin_products.php");
    } else {
        header("Location: shop.php");
    }
    exit;
}

$error   = '';
$success = '';
$show    = 'signin';

// =====================
// SIGN UP
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'signup') {
    $show = 'signup';

    $name      = trim($_POST['name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $skin_type = $_POST['skin_type'] ?? 'normal';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {

        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'This email is already registered.';
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = 'user'; // الافتراضي

            $ins = mysqli_prepare($conn,
                "INSERT INTO users (name, email, password, skin_type, role) VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param($ins, "sssss", $name, $email, $hashed, $skin_type, $role);

            if (mysqli_stmt_execute($ins)) {

                $_SESSION['user_id']    = mysqli_insert_id($conn);
                $_SESSION['user_name']  = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['role']       = $role;

                header("Location: shop.php");
                exit;

            } else {
                $error = 'Registration failed, please try again.';
            }
        }
    }
}

// =====================
// SIGN IN
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'signin') {
    $show = 'signin';

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill all fields.';
    } else {

        $stmt = mysqli_prepare($conn,
            "SELECT id, name, email, password, role FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $row['password'])) {

                $_SESSION['user_id']    = $row['id'];
                $_SESSION['user_name']  = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['role']       = $row['role'];

                if ($row['role'] === 'admin') {
                    header("Location: Admin_products.php");
                } else {
                    header("Location: shop.php");
                }

                exit;

            } else {
                $error = 'Incorrect password.';
            }

        } else {
            $error = 'No account found with this email.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Glow Skin</title>

<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Great+Vibes&display=swap" rel="stylesheet">

<style>
.msg-box {
    position: fixed;
    top: 80px;
    left: 50%;
    transform: translateX(-50%);
    padding: 13px 28px;
    border-radius: 10px;
    font-size: 14px;
    z-index: 9999;
    animation: fadeMsg 0.4s ease;
}
.msg-error { background: #e74c3c; color: #fff; }
.msg-success { background: #27ae60; color: #fff; }

@keyframes fadeMsg {
    from { opacity: 0; top: 70px; }
    to   { opacity: 1; top: 80px; }
}

.form select {
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
    width: 100%;
}
</style>

</head>

<body class="back">

<?php include 'nav.php'; ?>

<div class="video-section">
    <video class="video-bg" autoplay muted loop>
        <source src="videos/logvid.mp4" type="video/mp4">
    </video>
</div>

<div class="glow-text">
    <span class="small">it's</span>
    <span class="big">Glow</span>
    <span class="small">time</span>
</div>

<?php if ($error): ?>
    <div class="msg-box msg-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="msg-box msg-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>

<div class="container <?php echo ($show === 'signup') ? 'active' : ''; ?>" id="container">

<!-- SIGN IN -->
<form class="form sign-in" method="POST" action="login.php">
    <input type="hidden" name="action" value="signin">

    <h1>Sign In</h1>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <a href="#">Forget your password?</a>

    <button type="submit">Sign In</button>
</form>

<!-- SIGN UP -->
<form class="form sign-up" method="POST" action="login.php">
    <input type="hidden" name="action" value="signup">

    <h1>Create Account</h1>

    <input type="text" name="name" placeholder="Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <select name="skin_type">
        <option value="normal">Normal Skin</option>
        <option value="oily">Oily Skin</option>
        <option value="dry">Dry Skin</option>
        <option value="combo">Combination Skin</option>
    </select>

    <button type="submit">Sign Up</button>
</form>

<div class="image-panel">
    <div class="panel-content">
        <h2>Hello, Friend!</h2>
        <p>Register with your personal details to use all site features</p>
        <button id="signUpBtn">Sign Up</button>
        <button id="signInBtn">Sign In</button>
    </div>
</div>

</div>

<script>
const container = document.getElementById("container");
document.getElementById("signUpBtn").onclick = () => container.classList.add("active");
document.getElementById("signInBtn").onclick = () => container.classList.remove("active");

const msg = document.querySelector('.msg-box');
if (msg) setTimeout(() => msg.style.display = 'none', 4000);
</script>

</body>
</html>