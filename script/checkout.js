document.addEventListener("DOMContentLoaded", () => {

    loadCheckout();

    const btn = document.getElementById('place-order-btn');

    if (btn) {
        btn.addEventListener('click', placeOrder);
    }

    setupPaymentToggle();

    setupCoupon();
});

let currentProducts = [];
let currentDiscount = 0;

// =====================
// LOAD CART
// =====================
function loadCheckout() {

    fetch("api/get_cart.php")

        .then(res => res.json())

        .then(products => {

            currentProducts = products;

            renderCart(products);

            updateSummary(products, 5.00);

        })

        .catch(err => console.log("Cart load error:", err));
}

// =====================
// RENDER CART
// =====================
function renderCart(products) {

    const container = document.getElementById('cart-items-container');

    if (!container) return;

    if (!products || products.length === 0) {

        container.innerHTML = "<p>Your cart is empty</p>";

        updateSummary([], 5);

        return;
    }

    container.innerHTML = products.map(p => `

        <div class="cart-item">

            <img src="${p.image}" width="60" height="60">

            <div>

                <p>${p.name}</p>

                <span>$${Number(p.price).toFixed(2)}</span>

                <small>Qty: ${p.quantity}</small>

            </div>

        </div>

    `).join('');
}

// =====================
// SUMMARY
// =====================
function updateSummary(products, shipping) {

    const subtotal = products.reduce((sum, p) => {

        return sum + (Number(p.price) * Number(p.quantity));

    }, 0);

    const total = subtotal + shipping - currentDiscount;

    setText("subtotal-amount", subtotal);

    setText("shipping-amount", shipping);

    setText("discount-amount", currentDiscount);

    setText("total-amount", total);
}

function setText(id, value) {

    const el = document.getElementById(id);

    if (el) {

        el.innerText = "$" + Number(value).toFixed(2);
    }
}

// =====================
// COUPON
// =====================
function setupCoupon() {

    const btn = document.getElementById("apply-coupon-btn");

    if (!btn) return;

    btn.addEventListener("click", () => {

        const code =
            document.getElementById("coupon-code")
            .value
            .trim();

        if (!code) {

            alert("Enter coupon");

            return;
        }

        fetch("api/check_coupon.php", {

            method: "POST",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                coupon: code
            })
        })

        .then(res => res.json())

        .then(data => {

            if (data.status === "ok") {

                currentDiscount = Number(data.discount);

                updateSummary(currentProducts, 5);

                alert("Coupon Applied");

            } else {

                currentDiscount = 0;

                updateSummary(currentProducts, 5);

                alert(data.msg || "Invalid coupon");
            }
        });
    });
}

// =====================
// PLACE ORDER
// =====================
function placeOrder() {

    const firstName =
        document.getElementById('first-name').value.trim();

    const phone =
        document.getElementById('phone').value.trim();

    const email =
        document.getElementById('email').value.trim();

    const city =
        document.getElementById("city").value;

    const street =
        document.getElementById("street").value.trim();

    const house =
        document.getElementById("house").value.trim();

    const coupon =
        document.getElementById("coupon-code")?.value.trim() || '';

    const payment =
        document.querySelector('input[name="payment"]:checked')?.value;

    // =====================
    // VALIDATION
    // =====================

    if (!firstName || !phone || !email) {

        alert("Please fill user info");

        return;
    }

    if (!/^((\+970|970|\+972|972)(59|56)\d{7}|05[69]\d{7})$/.test(phone)) {

        alert("Invalid Palestinian phone number");

        return;
    }

    if (!city) {

        alert("Select city");

        return;
    }

    if (street.length < 3) {

        alert("Invalid street");

        return;
    }

    if (!house) {

        alert("Enter house number");

        return;
    }

    // =====================
    // SEND
    // =====================

    fetch("api/place_order.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({

            firstName,
            phone,
            email,
            city,
            street,
            house,
            payment,
            coupon
        })
    })

    .then(res => res.json())

    .then(data => {

        if (data.status === "ok") {

            window.location.href = "confirmation.php";

        } else if (data.status === "empty") {

            alert("Cart is empty");

        } else {

            alert(data.msg || "Order failed");
        }
    })

    .catch(err => {

        console.log(err);

        alert("Server error");
    });
}

// =====================
// PAYMENT TOGGLE
// =====================
function setupPaymentToggle() {

    const options =
        document.querySelectorAll('input[name="payment"]');

    const cardSection =
        document.getElementById('card-section');

    if (!cardSection) return;

    options.forEach(opt => {

        opt.addEventListener('change', () => {

            if (opt.value === "card" && opt.checked) {

                cardSection.style.display = "block";

            } else {

                cardSection.style.display = "none";
            }
        });
    });
}