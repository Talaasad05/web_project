
fetch('navbar.html')
    .then(response => response.text())
    .then(data => {
      document.getElementById('navbar-container').innerHTML = data;
    })
    .catch(error => console.log('Error loading navbar:', error)); 
document.addEventListener('DOMContentLoaded', function() {
  // ===== QUANTITY BUTTONS =====
  const quantityDivs = document.querySelectorAll('.quantity');
  
  quantityDivs.forEach(function(quantityDiv) {
    const minusBtn = quantityDiv.querySelector('button:first-of-type');
    const plusBtn = quantityDiv.querySelector('button:last-of-type');
    const span = quantityDiv.querySelector('span');
    
    plusBtn.addEventListener('click', function() {
      let currentValue = parseInt(span.textContent);
      span.textContent = currentValue + 1;
    });
    
    minusBtn.addEventListener('click', function() {
      let currentValue = parseInt(span.textContent);
      if (currentValue > 1) {
        span.textContent = currentValue - 1;
      }
    });
  });
  
  // ===== DELETE PRODUCT =====
  const deleteButtons = document.querySelectorAll('.delete');
  
  deleteButtons.forEach(function(deleteBtn) {
    deleteBtn.addEventListener('click', function() {
      const product = deleteBtn.closest('.product');
      product.remove();
    });
  });

  // ===== PAYMENT METHOD TOGGLE =====
  const paymentRadios = document.querySelectorAll('input[name="payment"]');
  const cardSection = document.getElementById('card-section');
  
  if (paymentRadios.length > 0) {
    paymentRadios.forEach(radio => {
      radio.addEventListener('change', function() {
        if (cardSection) {
          if (this.value === 'card') {
            cardSection.style.display = 'block';
          } else {
            cardSection.style.display = 'none';
          }
        }
      });
    });
  }

  // ===== COUPON CODE =====
  const couponButton = document.querySelector('.coupon-input button');
  const couponInput = document.querySelector('.coupon-input input');
  
  if (couponButton) {
    couponButton.addEventListener('click', function() {
      const code = couponInput.value.trim().toUpperCase();
      
      if (code === '') {
        alert('Please enter a coupon code');
        return;
      }
      
      let discountPercent = 0;
      
      // Coupon codes
      const coupons = {
        'SAVE10': 10,
        'SAVE20': 20,
        'WELCOME': 15,
        'VIP50': 50
      };
      
      if (coupons[code]) {
        discountPercent = coupons[code];
        const subtotal = 26.98;
        const discount = (subtotal * discountPercent) / 100;
        const newTotal = 31.98 - discount;
        
        document.getElementById('discount-amount').textContent = '$' + discount.toFixed(2);
        document.getElementById('total-amount').textContent = '$' + newTotal.toFixed(2);
        
        alert(`✓ Coupon "${code}" applied! Discount: ${discountPercent}%`);
        couponInput.value = '';
        couponInput.disabled = true;
        couponButton.disabled = true;
        couponButton.textContent = 'Applied ✓';
      } else {
        alert('❌ Invalid coupon code: ' + code);
      }
    });
    
    // Allow Enter key to apply coupon
    couponInput.addEventListener('keypress', function(e) {
      if (e.key === 'Enter') {
        couponButton.click();
      }
    });
  }
});