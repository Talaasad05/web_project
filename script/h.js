document.addEventListener("DOMContentLoaded", () => {

    loadCheckout();

    const btn = document.getElementById('place-order-btn');

    if (btn) {
        btn.addEventListener('click', placeOrder);
    }

    setupPaymentToggle();
});

// =====================
// LOAD CART
// =====================
function loadCheckout() {

    fetch("api/g.php")

    .then(res => res.json())

    .then(products => {

        renderCart(products);
        updateSummary(products, 5);

    })

    .catch(err => console.log(err));
}

// =====================
// RENDER CART
// =====================
function renderCart(products) {

    const container =
    document.getElementById('cart-items-container');

    if (!container) return;

    if (!products || products.length === 0) {

        container.innerHTML =
        "<p>Your cart is empty</p>";

        updateSummary([], 5);

        return;
    }

    container.innerHTML = products.map(p => `

        <div class="cart-item">

            <img src="${p.image}"
                 width="60"
                 height="60">

            <div>

                <p>${p.name}</p>

                <span>
                    $${Number(p.price).toFixed(2)}
                </span>

                <small>
                    Qty: ${p.quantity}
                </small>

            </div>

        </div>

    `).join('');
}

// =====================
// SUMMARY
// =====================
function updateSummary(products, shipping) {

    const subtotal = products.reduce((sum, p) => {

        return sum +
        (Number(p.price) * Number(p.quantity));

    }, 0);

    const discount = 0;

    const total =
    subtotal + shipping - discount;

    setText("subtotal-amount", subtotal);
    setText("shipping-amount", shipping);
    setText("discount-amount", discount);
    setText("total-amount", total);
}

function setText(id, value) {

    const el = document.getElementById(id);

    if (el) {
        el.innerText =
        "$" + Number(value).toFixed(2);
    }
}

// =====================
// PLACE ORDER
// =====================
function placeOrder() {

    const phone =
    document.getElementById('phone').value.trim();

    const email =
    document.getElementById('email').value.trim();

    const city =
    document.getElementById('city').value;

    const street =
    document.getElementById('street').value.trim();

    const payment =
    document.querySelector(
        'input[name="payment"]:checked'
    )?.value;

    if (!phone || !email || !city || !street) {

        alert("Please fill all required fields");

        return;
    }

    fetch("api/place_order.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({

            phone,
            email,
            city,
            street,
            payment

        })

    })

    .then(res => res.json())

    .then(data => {

        if (data.status === "ok") {

            alert("Order placed successfully!");

            window.location.href =
            "profile.php";
        }

        else if (data.status === "empty") {

            alert("Cart is empty");
        }

        else {

            alert("Order failed");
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
    document.querySelectorAll(
        'input[name="payment"]'
    );

    const cardSection =
    document.getElementById('card-section');

    if (!cardSection) return;

    options.forEach(opt => {

        opt.addEventListener('change', () => {

            if (
                opt.value === "card"
                &&
                opt.checked
            ) {

                cardSection.style.display =
                "block";
            }

            else {

                cardSection.style.display =
                "none";
            }

        });

    });
}