<?php
session_start();
require_once 'config/db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if ($name && $email && $message) {

        $stmt = mysqli_prepare($conn,
            "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Message sent successfully 💖";
        } else {
            $error = "Something went wrong!";
        }

    } else {
        $error = "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>

<link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/contact.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body>

<?php include 'nav.php'; ?>

<section class="contact-section">

    <div class="contact-container">

        <!-- LEFT INFO -->
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p>We’d love to hear from you 💖</p>

            <div class="info-box">
                <i class="fa fa-phone"></i>
                <span>+970 59 000 0000</span>
            </div>

            <div class="info-box">
                <i class="fa fa-envelope"></i>
                <span>support@glowhaven.com</span>
            </div>

            <div class="info-box">
                <i class="fa fa-location-dot"></i>
                <span>Palestine</span>
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="contact-form">

            <h2>Contact Us</h2>

            <?php if ($success): ?>
                <p class="success"><?php echo $success; ?></p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST">

                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" placeholder="Your Message" rows="6" required></textarea>

                <button type="submit">Send Message</button>

            </form>
        </div>

    </div>

</section>

</body>
</html>