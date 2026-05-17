<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE id = $uid
");

$user = mysqli_fetch_assoc($query);

$fullName = explode(" ", $user['name'], 2);

$firstName = $fullName[0] ?? '';
$lastName  = $fullName[1] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>

<link rel="stylesheet" href="css/checkout.css">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Glow Haven</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script defer src="script/checkout.js"></script>

</head>

<body>

<?php include 'nav.php'; ?>

<div class="main">

    <!-- LEFT -->
    <div class="checkout">

        <h3>Secure Checkout</h3>
        <p>Fill your details to complete your order</p>

        <div class="inputs">

            <!-- NAME -->
            <div class="row">

                <div class="input-box">

                    <span><i class="fa-solid fa-user"></i></span>

                    <input type="text"
                           id="first-name"
                           placeholder="First Name"
                           value="<?php echo htmlspecialchars($firstName); ?>">

                </div>

            </div>

            <!-- PHONE + EMAIL -->
            <div class="row">

                <div class="input-box">

                    <span><i class="fa-solid fa-phone"></i></span>

                    <input type="text"
                           id="phone"
                           placeholder="Phone Number"
                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">

                </div>

                <div class="input-box">

                    <span><i class="fa-solid fa-envelope"></i></span>

                    <input type="email"
                           id="email"
                           placeholder="Email Address"
                           value="<?php echo htmlspecialchars($user['email']); ?>">

                </div>

            </div>

            <!-- ===================== -->
            <!-- ADDRESS (UPDATED) -->
            <!-- ===================== -->

            <!-- CITY -->
            <div class="input-box">

                <span><i class="fa-solid fa-city"></i></span>

                <select id="city">

                    <option value="">Select City</option>
                    <option value="Nablus">Nablus</option>
                    <option value="Ramallah">Ramallah</option>
                    <option value="Hebron">Hebron</option>
                    <option value="Jenin">Jenin</option>
                    <option value="Tulkarm">Tulkarm</option>
                    <option value="Qalqilya">Qalqilya</option>
                    <option value="Bethlehem">Bethlehem</option>
                    <option value="Jericho">Jericho</option>

                </select>

            </div>

            <!-- STREET -->
            <div class="input-box">

                <input type="text"
                       id="street"
                       placeholder="Street / Area">

            </div>

            <!-- HOUSE -->
            <div class="input-box">

                <input type="text"
                       id="house"
                       placeholder="House / Apartment No">

            </div>

            <!-- PAYMENT -->
            <div class="payment-section">

                <h3>Payment Method</h3>

                <div class="payment-options">

                    <label class="payment-option">

                        <input type="radio"
                               name="payment"
                               value="card"
                               checked>

                        <span>💳 Credit/Debit Card</span>

                    </label>

                    <label class="payment-option">

                        <input type="radio"
                               name="payment"
                               value="cash">

                        <span>Cash on Delivery</span>

                    </label>

                </div>

            </div>

            <!-- CARD DETAILS -->
            <div id="card-section" class="card-section">

                <h3>Card Details</h3>

                <div class="input-box">

                    <span><i class="fa-solid fa-credit-card"></i></span>

                    <input type="text"
                           id="card-number"
                           placeholder="Card Number"
                           maxlength="16">

                </div>

                <div class="row">

                    <div class="input-box">

                        <input type="text"
                               id="expiry-date"
                               placeholder="MM/YY"
                               maxlength="5">

                    </div>

                    <div class="input-box">

                        <input type="text"
                               id="cvv"
                               placeholder="CVV"
                               maxlength="3">

                    </div>

                </div>

                <div class="input-box">

                    <input type="text"
                           id="card-name"
                           placeholder="Cardholder Name">

                </div>

            </div>
          <!-- COUPON -->
<div class="coupon-section">

    <h4>Discount Code</h4>

    <div class="coupon-input">

        <input type="text"
               id="coupon-code"
               placeholder="Enter coupon code">

        <button type="button"
                id="apply-coupon-btn">

            Apply

        </button>

    </div>

</div>
            <!-- SUMMARY -->
            <div class="summary-box">

                <h3>Order Summary</h3>

                <hr>

                <p>Subtotal <span id="subtotal-amount">$0.00</span></p>
                <p>Shipping <span id="shipping-amount">$5.00</span></p>
                <p>Discount <span id="discount-amount">$0.00</span></p>

                <hr>

                <h4>Total <span id="total-amount">$0.00</span></h4>

            </div>

            <!-- BUTTON -->
            <div class="form-actions">

                <button type="button"
                        class="place-order-btn"
                        id="place-order-btn">

                    Place Order →

                </button>

            </div>

        </div>

    </div>

    <!-- RIGHT -->
    <div class="cart">

        <h3>Shopping Cart</h3>

        <div id="cart-items-container"></div>

    </div>

</div>

</body>
</html>