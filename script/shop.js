// script/shop.js

const CART_KEY = 'cartProducts';

// ===== FAVORITE =====
function toggleFavorite(icon, productId) {
    fetch('shop.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'toggle_fav=1&product_id=' + productId
    })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'login_required') {
                alert('Please login to save favorites!');
                window.location.href = 'login.php';
                return;
            }
            icon.classList.toggle('active');
            icon.innerHTML = icon.classList.contains('active') ? '❤' : '♡';
        });
}

// ===== CART =====
function addToCart(btn, productId) {
    fetch('shop.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'add_cart=1&product_id=' + productId
    })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'login_required') {
                alert('Please login to add to cart!');
                window.location.href = 'login.php';
                return;
            }
            const counter = document.getElementById('cart-counter');
            if (counter) counter.textContent = data.cart_count;

            btn.textContent = '✅';
            setTimeout(() => btn.textContent = '🛒', 1200);
        });
}

// ===== GALLERY DRAG =====
const gallery = document.getElementById("gallery");
let isDown = false, startX, scrollLeft;

gallery.addEventListener("mousedown", (e) => {
    isDown = true;
    gallery.style.cursor = "grabbing";
    startX = e.pageX;
    scrollLeft = gallery.scrollLeft;
});
gallery.addEventListener("mouseup",    () => { isDown = false; gallery.style.cursor = "grab"; });
gallery.addEventListener("mouseleave", () => { isDown = false; gallery.style.cursor = "grab"; });
gallery.addEventListener("mousemove",  (e) => {
    if (!isDown) return;
    e.preventDefault();
    gallery.scrollLeft = scrollLeft - (e.pageX - startX) * 1.5;
});

function toggleIcons(element) {
    element.classList.toggle("active");
}