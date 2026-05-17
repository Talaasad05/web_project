
<?php
session_start();

// 🔒 حماية الأدمن
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); // أو login.php حسب المسار
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>Admin Orders</title>

    <link rel="stylesheet" href="css/orders.css">

</head>

<body>

<div class="dashboard-container">

    <!-- ✔️ SIDEBAR INCLUDE -->
    <div id="sidebar-container">
        <?php include 'slideradmin.php'; ?>
    </div>

    <!-- MAIN -->
    <main class="main-content">

        <div class="top-bar">

            <div class="filter-box">

                <select id="statusFilter">
                    <option value="all">All</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <button onclick="filterOrders()">Apply Filter</button>

            </div>

        </div>

        <div class="page-title">
            ORDERS LIST
        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ORDER ID</th>
                        <th>CUSTOMER NAME</th>
                        <th>PRODUCTS</th>
                        <th>STATUS</th>
                        <th>TOTAL PRICE</th>
                        <th>ORDER DATE</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody id="ordersTable">
                    <!-- Orders loaded dynamically -->
                </tbody>

            </table>

        </div>

    </main>
</div>

<script>

// ====================================
// 📌 INITIALIZE PAGE - LOAD ORDERS
// ====================================

document.addEventListener('DOMContentLoaded', function() {
    loadOrders();
});

/**
 * 📥 LOAD ALL ORDERS FROM DATABASE
 */
async function loadOrders() {
    try {
        const response = await fetch('api/get_orders.php');
        const result = await response.json();

        if (!result.success) {
            console.error('Error loading orders:', result.error);
            alert('Failed to load orders: ' + result.error);
            return;
        }

        const table = document.getElementById("ordersTable");
        table.innerHTML = '';

        result.data.forEach(order => {
            const date = new Date(order.created_at).toLocaleDateString();
            const statusClass = order.status.toLowerCase();
            const statusEmoji = getStatusEmoji(order.status);
            
            const row = document.createElement('tr');
            row.dataset.status = order.status;
            row.dataset.orderId = order.id;
            
            row.innerHTML = `
                <td>${order.id}</td>
                <td>${order.user_name}</td>
                <td>${order.products || 'N/A'}</td>
                <td><span class="status ${statusClass}">${statusEmoji} ${capitalizeFirst(order.status)}</span></td>
                <td>$${parseFloat(order.total_price).toFixed(2)}</td>
                <td>${date}</td>
                <td>
                    <div class="actions">
                        <button class="action-btn" onclick="changeStatus(${order.id}, 'delivered', this)" title="Mark as Delivered">✔</button>
                        <button class="action-btn" onclick="changeStatus(${order.id}, 'processing', this)" title="Mark as Processing">⚙</button>
                        <button class="action-btn" onclick="changeStatus(${order.id}, 'cancelled', this)" title="Cancel Order">✖</button>
                    </div>
                </td>
            `;
            
            table.appendChild(row);
        });

    } catch (error) {
        console.error('Failed to load orders:', error);
        alert('Failed to load orders: ' + error.message);
    }
}

/**
 * 🎨 GET STATUS EMOJI AND COLOR
 */
function getStatusEmoji(status) {
    const emojis = {
        'pending': '🟡',
        'processing': '🔵',
        'delivered': '🟢',
        'cancelled': '🔴'
    };
    return emojis[status] || '⚪';
}

/**
 * 📝 CAPITALIZE FIRST LETTER
 */
function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

/**
 * 🔄 CHANGE ORDER STATUS
 */
async function changeStatus(orderId, newStatus, button) {
    try {
        // Confirm action
        if (!confirm(`Change order status to "${newStatus}"?`)) {
            return;
        }

        // Prepare form data
        const formData = new FormData();
        formData.append('order_id', orderId);
        formData.append('new_status', newStatus);

        // Send to API
        const response = await fetch('api/update_order_status.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (!result.success) {
            alert('Error: ' + result.error);
            return;
        }

        // ✅ Success - update the table row
        const row = button.closest('tr');
        const statusCell = row.querySelector('.status');
        
        // Update status class and content
        statusCell.className = 'status ' + newStatus;
        statusCell.innerHTML = getStatusEmoji(newStatus) + ' ' + capitalizeFirst(newStatus);
        
        // Update data attribute for filtering
        row.dataset.status = newStatus;
        
        alert('Order status updated successfully!');

    } catch (error) {
        console.error('Change status error:', error);
        alert('Failed to change status: ' + error.message);
    }
}

/**
 * 🔍 FILTER ORDERS BY STATUS
 */
function filterOrders() {
    const selected = document.getElementById("statusFilter").value;
    const rows = document.querySelectorAll("#ordersTable tr");

    rows.forEach(row => {
        const status = row.getAttribute("data-status");

        if (selected === "all" || selected === status) {
            row.style.display = "table-row";
        } else {
            row.style.display = "none";
        }
    });
}

</script>

</body>
</html>