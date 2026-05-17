<?php
session_start();

// 🔒 حماية الأدمن
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); // أو login.php حسب المسار
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nablus Soap - Admin Dashboard</title>

<link rel="stylesheet" href="css/admin-products.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>

<div class="dashboard-container">

    <!-- ✔️ SIDEBAR (INCLUDE بدل fetch) -->
    <div id="sidebar-container">
        <?php include 'slideradmin.php'; ?>
    </div>

    <main class="main-content">

        <header class="header-actions">
            <h1>Admin Dashboard</h1>
        </header>

        <!-- ADD PRODUCT -->
        <section class="glass-card">

            <h3>Add Product</h3>

            <div class="input-grid">

                <input type="text" id="productName" placeholder="Product Name" required>
                <input type="number" id="productPrice" placeholder="Price ($)" step="0.01" min="0" required>
                <input type="number" id="productDiscount" placeholder="Discount (%)" min="0" max="100">
                
                <select id="productCategory" required>
                    <option value="">Select Category</option>
                    <option value="Face">Face</option>
                    <option value="Body">Body</option>
                    <option value="Hair">Hair</option>
                    <option value="Other">Other</option>
                </select>

                <input type="number" id="productStock" placeholder="Stock Quantity" min="0" required>
                <input type="file" id="productImage" accept="image/*">

                <textarea id="productDescription" placeholder="Description" rows="2"></textarea>
                <textarea id="productBenefits" placeholder="Benefits" rows="2"></textarea>
                <textarea id="productIngredients" placeholder="Ingredients" rows="2"></textarea>
                <textarea id="productUsageText" placeholder="Usage Instructions" rows="2"></textarea>

            </div>

            <button class="btn-add" onclick="addProduct()">
                Add Product
            </button>

        </section>

        <!-- TABLE -->
        <section class="glass-card">

            <h3>All Products</h3>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Stock</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="productsTable"></tbody>

            </table>

        </section>

    </main>
</div>

<!-- ===== EDIT MODAL ===== -->

<div class="modal" id="editModal">

    <div class="modal-content">

        <h3>Edit Product</h3>

        <input type="text" id="editName" placeholder="Product Name" required>
        <input type="number" id="editPrice" placeholder="Price" step="0.01" min="0" required>
        <input type="number" id="editDiscount" placeholder="Discount (%)" min="0" max="100">
        
        <select id="editCategory" required>
            <option value="">Select Category</option>
            <option value="Face">Face</option>
            <option value="Body">Body</option>
            <option value="Hair">Hair</option>
            <option value="Other">Other</option>
        </select>

        <input type="number" id="editStock" placeholder="Stock" min="0" required>
        <input type="file" id="editImage" accept="image/*">

        <textarea id="editDescription" placeholder="Description" rows="2"></textarea>
        <textarea id="editBenefits" placeholder="Benefits" rows="2"></textarea>
        <textarea id="editIngredients" placeholder="Ingredients" rows="2"></textarea>
        <textarea id="editUsageText" placeholder="Usage Instructions" rows="2"></textarea>

        <button onclick="saveEdit()">Save</button>
        <button onclick="closeModal()">Cancel</button>

    </div>

</div>

<script>

let currentRow = null;
let currentProductId = null;

// ====================================
// 📌 INITIALIZE PAGE - LOAD PRODUCTS
// ====================================

document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
});

/**
 * 📥 LOAD ALL PRODUCTS FROM DATABASE
 */
async function loadProducts() {
    try {
        const response = await fetch('api/get_products.php');
        const result = await response.json();

        if (!result.success) {
            console.error('Error loading products:', result.error);
            return;
        }

        const table = document.getElementById("productsTable");
        table.innerHTML = '';

        result.data.forEach(product => {
            const date = new Date(product.created_at).toLocaleDateString();
            const imageDisplay = product.image ? `<img src="${product.image}" style="max-width: 50px; height: auto;">` : '<img src="images/placeholder.jpg" style="max-width: 50px; height: auto; opacity: 0.5;">';
            
            // Only show discount if it's greater than 0
            const discountDisplay = (product.discount && product.discount > 0) ? `${product.discount}%` : '-';
            
            const row = document.createElement('tr');
            row.dataset.id = product.id;
            row.dataset.price = product.price;
            row.dataset.category = product.category;
            row.dataset.image = product.image || '';
            row.dataset.name = product.name;
            row.dataset.discount = product.discount || 0;
            row.dataset.stock = product.stock;
            row.dataset.description = product.description || '';
            row.dataset.benefits = product.benefits || '';
            row.dataset.ingredients = product.ingredients || '';
            row.dataset.usageText = product.usage_text || '';
            
            row.innerHTML = `
                <td>${product.id}</td>
                <td>${imageDisplay}</td>
                <td>${product.name}</td>
                <td>${product.category}</td>
                <td class="price">${parseFloat(product.price).toFixed(2)}$</td>
                <td>${discountDisplay}</td>
                <td>${product.stock}</td>
                <td>${date}</td>
                <td>
                    <button onclick="openEdit(this)">Edit</button>
                    <button onclick="deleteProduct(this)">Delete</button>
                </td>
            `;
            
            table.appendChild(row);
        });

    } catch (error) {
        console.error('Failed to load products:', error);
        alert('Failed to load products: ' + error.message);
    }
}

// ====================================
// ➕ ADD PRODUCT
// ====================================

/**
 * ➕ ADD NEW PRODUCT TO DATABASE
 */
async function addProduct() {
    try {
        // Get form values
        const name = document.getElementById("productName").value.trim();
        const price = parseFloat(document.getElementById("productPrice").value);
        const discount = parseInt(document.getElementById("productDiscount").value) || 0;
        const stock = parseInt(document.getElementById("productStock").value);
        const category = document.getElementById("productCategory").value;
        const description = document.getElementById("productDescription").value.trim();
        const benefits = document.getElementById("productBenefits").value.trim();
        const ingredients = document.getElementById("productIngredients").value.trim();
        const usageText = document.getElementById("productUsageText").value.trim();
        const imageFile = document.getElementById("productImage").files[0];

        // Validation
        if (!name || isNaN(price) || isNaN(stock) || !category) {
            alert("Please fill all required fields (Name, Price, Category, Stock)");
            return;
        }

        if (price < 0 || stock < 0) {
            alert("Price and Stock cannot be negative");
            return;
        }

        // Create FormData for file upload
        const formData = new FormData();
        formData.append('name', name);
        formData.append('price', price);
        formData.append('discount', discount);
        formData.append('stock', stock);
        formData.append('category', category);
        formData.append('description', description);
        formData.append('benefits', benefits);
        formData.append('ingredients', ingredients);
        formData.append('usage_text', usageText);
        
        if (imageFile) {
            formData.append('image', imageFile);
        }

        // Send to API
        const response = await fetch('api/add_product.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert('Error: ' + result.error);
            return;
        }

        // ✅ Success - clear form and reload table
        document.getElementById("productName").value = '';
        document.getElementById("productPrice").value = '';
        document.getElementById("productDiscount").value = '';
        document.getElementById("productStock").value = '';
        document.getElementById("productCategory").value = '';
        document.getElementById("productDescription").value = '';
        document.getElementById("productBenefits").value = '';
        document.getElementById("productIngredients").value = '';
        document.getElementById("productUsageText").value = '';
        document.getElementById("productImage").value = '';

        alert('Product added successfully!');
        loadProducts(); // Reload table

    } catch (error) {
        console.error('Add product error:', error);
        alert('Failed to add product: ' + error.message);
    }
}

// ====================================
// ✏️ EDIT PRODUCT
// ====================================

/**
 * ✏️ OPEN EDIT MODAL AND POPULATE FIELDS
 */
function openEdit(btn) {
    currentRow = btn.closest("tr");
    currentProductId = currentRow.dataset.id;

    // Read data from dataset (stored when table was built)
    document.getElementById("editName").value = currentRow.dataset.name;
    document.getElementById("editPrice").value = currentRow.dataset.price;
    document.getElementById("editDiscount").value = currentRow.dataset.discount;
    document.getElementById("editCategory").value = currentRow.dataset.category;
    document.getElementById("editStock").value = currentRow.dataset.stock;
    document.getElementById("editDescription").value = currentRow.dataset.description;
    document.getElementById("editBenefits").value = currentRow.dataset.benefits;
    document.getElementById("editIngredients").value = currentRow.dataset.ingredients;
    document.getElementById("editUsageText").value = currentRow.dataset.usageText;

    document.getElementById("editModal").style.display = "flex";
}

/**
 * 💾 SAVE EDITED PRODUCT TO DATABASE
 */
async function saveEdit() {
    try {
        if (!currentRow || !currentProductId) {
            alert("Error: No product selected");
            return;
        }

        // Get form values
        const name = document.getElementById("editName").value.trim();
        const price = parseFloat(document.getElementById("editPrice").value);
        const discount = parseInt(document.getElementById("editDiscount").value) || 0;
        const category = document.getElementById("editCategory").value;
        const stock = parseInt(document.getElementById("editStock").value);
        const description = document.getElementById("editDescription").value.trim();
        const benefits = document.getElementById("editBenefits").value.trim();
        const ingredients = document.getElementById("editIngredients").value.trim();
        const usageText = document.getElementById("editUsageText").value.trim();
        const imageFile = document.getElementById("editImage")?.files[0];

        // Validation
        if (!name || isNaN(price) || isNaN(stock) || !category) {
            alert("Please fill all required fields (Name, Price, Category, Stock)");
            return;
        }

        if (price < 0 || stock < 0) {
            alert("Price and Stock cannot be negative");
            return;
        }

        // Create FormData
        const formData = new FormData();
        formData.append('id', currentProductId);
        formData.append('name', name);
        formData.append('price', price);
        formData.append('discount', discount);
        formData.append('category', category);
        formData.append('stock', stock);
        formData.append('description', description);
        formData.append('benefits', benefits);
        formData.append('ingredients', ingredients);
        formData.append('usage_text', usageText);

        if (imageFile) {
            formData.append('image', imageFile);
        }

        // Send to API
        const response = await fetch('api/update_product.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert('Error: ' + result.error);
            return;
        }

        // ✅ Success - update table and close modal
        alert('Product updated successfully!');
        closeModal();
        loadProducts(); // Reload table to get latest data

    } catch (error) {
        console.error('Update product error:', error);
        alert('Failed to update product: ' + error.message);
    }
}

// ====================================
// 🗑️ DELETE PRODUCT
// ====================================

/**
 * 🗑️ DELETE PRODUCT FROM DATABASE
 */
async function deleteProduct(btn) {
    try {
        const row = btn.closest("tr");
        const productId = row.dataset.id;

        // Confirm deletion
        if (!confirm("Are you sure you want to delete this product?")) {
            return;
        }

        // Send to API
        const formData = new FormData();
        formData.append('id', productId);

        const response = await fetch('api/delete_product.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert('Error: ' + result.error);
            return;
        }

        // ✅ Success - remove row and reload table
        alert('Product deleted successfully!');
        row.remove();
        loadProducts(); // Reload to ensure consistency

    } catch (error) {
        console.error('Delete product error:', error);
        alert('Failed to delete product: ' + error.message);
    }
}

// ====================================
// 🔒 MODAL MANAGEMENT
// ====================================

/**
 * ❌ CLOSE EDIT MODAL
 */
function closeModal() {
    document.getElementById("editModal").style.display = "none";
    currentRow = null;
    currentProductId = null;
    
    // Clear edit form
    document.getElementById("editName").value = '';
    document.getElementById("editPrice").value = '';
    document.getElementById("editDiscount").value = '';
    document.getElementById("editCategory").value = '';
    document.getElementById("editStock").value = '';
    document.getElementById("editDescription").value = '';
    document.getElementById("editBenefits").value = '';
    document.getElementById("editIngredients").value = '';
    document.getElementById("editUsageText").value = '';
    if (document.getElementById("editImage")) {
        document.getElementById("editImage").value = '';
    }
}

</script>

</body>
</html>