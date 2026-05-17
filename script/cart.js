document.addEventListener("DOMContentLoaded", loadCart);

function loadCart() {
    fetch("api/get_cart.php")
        .then(res => res.json())
        .then(items => {
            const container = document.getElementById("cart-items");
            container.innerHTML = "";

            if (!items.length) {
                container.innerHTML = "<p style='text-align:center;padding:20px'>Cart is Empty</p>";
                document.getElementById("cart-total").innerText = "$0.00";
                return;
            }

            items.forEach(item => {
                const div = document.createElement("div");
                div.className = "product";

                div.innerHTML = `
                    <img src="${item.image}">
                    <h4>${item.name}</h4>

                    <div class="quantity">
                        <button type="button" onclick="changeQty(${item.id}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button type="button" onclick="changeQty(${item.id}, 1)">+</button>
                    </div>

                    <p class="price">$${(item.price * item.quantity).toFixed(2)}</p>

                    <div class="delete" onclick="removeItem(${item.id})">🗑</div>
                `;

                container.appendChild(div);
            });

            updateTotal(items);
        });
}

// ➕➖ زيادة أو نقصان
function changeQty(id, change) {
    fetch("api/update_cart.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${id}&change=${change}`
    })
    .then(() => loadCart());
}

// 🗑 حذف
function removeItem(id) {
    fetch("api/remove_from_cart.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${id}`
    })
    .then(() => loadCart());
}

// 💰 total
function updateTotal(items) {
    let total = 0;

    items.forEach(item => {
        total += item.price * item.quantity;
    });

    document.getElementById("cart-total").innerText = "$" + total.toFixed(2);
}