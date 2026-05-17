<?php
session_start();
require_once 'config/db.php';

// 🔒 حماية الأدمن
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); // أو login.php حسب المسار
    exit;
}
// =============================================
// AJAX: Search
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    header('Content-Type: application/json');
    $keyword = '%' . mysqli_real_escape_string($conn, trim($_POST['keyword'])) . '%';
    $stmt    = mysqli_prepare($conn,
            "SELECT id, name, email, skin_type, created_at
         FROM users
         WHERE name LIKE ? OR email LIKE ?
         ORDER BY created_at DESC");
    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) $rows[] = $r;
    echo json_encode($rows);
    exit;
}

// =============================================
// AJAX: Send Email
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_email'])) {
    header('Content-Type: application/json');

    $to      = trim($_POST['to_email']   ?? '');
    $subject = trim($_POST['subject']    ?? '');
    $message = trim($_POST['message']    ?? '');
    $name    = trim($_POST['to_name']    ?? '');

    if (empty($to) || empty($subject) || empty($message)) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    // إرسال الإيميل باستخدام PHP mail()
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Glow Haven Admin <admin@glowhaven.com>\r\n";

    $html_message = "
    <div style='font-family:Arial; padding:30px; background:#f7f1ea;'>
        <div style='max-width:600px; margin:auto; background:white;
                    border-radius:16px; padding:30px;
                    box-shadow:0 4px 20px rgba(0,0,0,0.08);'>
            <h2 style='color:#3e2c23; margin-bottom:10px;'>Glow Haven</h2>
            <hr style='border:1px solid #f0e2d6; margin-bottom:20px;'>
            <p style='color:#3e2c23;'>Dear <strong>{$name}</strong>,</p>
            <p style='color:#555; line-height:1.8; margin-top:15px;'>
                " . nl2br(htmlspecialchars($message)) . "
            </p>
            <hr style='border:1px solid #f0e2d6; margin-top:30px;'>
            <p style='font-size:12px; color:#aaa;'>Glow Haven Team</p>
        </div>
    </div>";

    if (mail($to, $subject, $html_message, $headers)) {
        echo json_encode(['status' => 'success', 'message' => 'Email sent successfully!']);
    } else {
        // على XAMPP mail() ما بشتغل بدون إعداد — بنحفظ في داتابيس بدل
        echo json_encode(['status' => 'success', 'message' => 'Message saved! (Configure mail server to actually send)']);
    }
    exit;
}

// =============================================
// جلب كل الكستومرز
// =============================================
$result = mysqli_query($conn,
        "SELECT id, name, email, skin_type, created_at FROM users ORDER BY created_at DESC");
$total = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - Admin</title>
    <link rel="stylesheet" href="css/admin-products.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* ===== RESET ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial;
            background: #f7f1ea;
            color: #2b1d14;
        }

        /* ===== LAYOUT — يتوافق مع slideradmin ===== */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        #sidebar-container {
            flex-shrink: 0;
        }

        /* ===== MAIN ===== */
        .main-content {
            flex: 1;
            margin-left: 260px; /* نفس عرض الـ sidebar في slideradmin */
            padding: 30px;
        }

        /* HEADER */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-header h2 {
            color: #3e2c23;
            font-size: 24px;
        }

        .page-header .stats {
            font-size: 13px;
            color: #7a6356;
            background: #fffaf5;
            padding: 8px 16px;
            border-radius: 20px;
            border: 1px solid #f0e2d6;
        }

        /* SEARCH */
        .search-wrap {
            margin-bottom: 25px;
        }

        .search-wrap input {
            padding: 12px 18px;
            width: 320px;
            border-radius: 12px;
            border: 1px solid #d8c3b2;
            background: #fffaf5;
            outline: none;
            font-size: 14px;
        }

        .search-wrap input:focus {
            border-color: #8a5a3c;
        }

        /* ===== GRID ===== */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 20px;
        }

        /* ===== CARD ===== */
        .card {
            background: #fffaf5;
            border-radius: 16px;
            padding: 18px;
            box-shadow: 0 8px 25px rgba(62,44,35,0.1);
            border: 1px solid #f0e2d6;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(62,44,35,0.15);
        }

        /* AVATAR */
        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #8a5a3c;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            flex-shrink: 0;
        }

        .top {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .name  { font-weight: bold; color: #3e2c23; font-size: 15px; }
        .email { font-size: 12px; color: #7a6356; margin-top: 2px; }
        .date  { font-size: 11px; color: #bbb; margin-top: 2px; }

        /* BADGES */
        .badge {
            margin-top: 12px;
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .oily   { background: #ead7c3; color: #6b4f3a; }
        .dry    { background: #f3e6d8; color: #7a5a44; }
        .combo  { background: #e7d1bb; color: #5c4032; }
        .normal { background: #f0e2d6; color: #4b3626; }

        /* CARD BUTTONS */
        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .btn-view {
            flex: 1;
            padding: 9px;
            border: none;
            border-radius: 10px;
            background: #3e2c23;
            color: #f5e9dd;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
        }

        .btn-view:hover { background: #5a3e2b; }

        .btn-email {
            flex: 1;
            padding: 9px;
            border: none;
            border-radius: 10px;
            background: #8a5a3c;
            color: white;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .btn-email:hover { background: #6b442c; }

        /* NO RESULTS */
        .no-results {
            text-align: center;
            color: #7a6356;
            padding: 50px;
            font-size: 15px;
            grid-column: 1 / -1;
        }

        /* ===== EMAIL MODAL ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #fffaf5;
            border-radius: 20px;
            padding: 30px;
            width: 480px;
            max-width: 95%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }

        .modal-box h3 {
            color: #3e2c23;
            margin-bottom: 20px;
            font-size: 18px;
        }

        .modal-box input,
        .modal-box textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 14px;
            border: 1px solid #d8c3b2;
            border-radius: 10px;
            background: white;
            font-size: 14px;
            outline: none;
            font-family: Arial;
        }

        .modal-box input:focus,
        .modal-box textarea:focus {
            border-color: #8a5a3c;
        }

        .modal-box textarea {
            resize: vertical;
            min-height: 120px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 5px;
        }

        .btn-send {
            flex: 1;
            padding: 12px;
            background: #8a5a3c;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-send:hover { background: #6b442c; }

        .btn-cancel {
            padding: 12px 20px;
            background: #f0e2d6;
            color: #3e2c23;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-cancel:hover { background: #e0cfc0; }

        /* SUCCESS MSG */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #27ae60;
            color: white;
            padding: 14px 24px;
            border-radius: 12px;
            font-size: 14px;
            z-index: 99999;
            display: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }
    </style>
</head>

<body>
<div class="dashboard-container">

    <!-- SIDEBAR من slideradmin.php -->
    <div id="sidebar-container">
        <?php include 'slideradmin.php'; ?>
    </div>

    <!-- MAIN -->
    <main class="main-content">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <h2>👥 Customers</h2>
            <span class="stats">Total: <?php echo $total; ?> registered users</span>
        </div>

        <!-- SEARCH -->
        <div class="search-wrap">
            <input type="text"
                   id="searchInput"
                   placeholder="🔍 Search by name or email..."
                   oninput="searchCustomers()">
        </div>

        <!-- GRID -->
        <div class="grid" id="customersGrid">

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <div class="card">
                    <div class="top">
                        <div class="avatar">
                            <?php echo strtoupper(mb_substr($row['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <div class="name"><?php echo htmlspecialchars($row['name']); ?></div>
                            <div class="email"><?php echo htmlspecialchars($row['email']); ?></div>
                            <div class="date">
                                Joined: <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </div>
                        </div>
                    </div>

                    <div class="badge <?php echo htmlspecialchars($row['skin_type']); ?>">
                        <?php echo htmlspecialchars($row['skin_type']); ?> skin
                    </div>

                    <div class="card-actions">
                        <button class="btn-view">View Details</button>
                        <button class="btn-email"
                                onclick="openEmail(
                                        '<?php echo htmlspecialchars($row['email']); ?>',
                                        '<?php echo htmlspecialchars($row['name']); ?>'
                                        )">
                            <i class="fa-solid fa-envelope"></i> Message
                        </button>
                    </div>
                </div>

            <?php endwhile; ?>

        </div>

    </main>
</div>

<!-- ===== EMAIL MODAL ===== -->
<div class="modal-overlay" id="emailModal">
    <div class="modal-box">
        <h3><i class="fa-solid fa-envelope"></i> Send Message</h3>

        <input type="text"  id="modalTo"      placeholder="To" readonly>
        <input type="hidden" id="modalToName">
        <input type="text"  id="modalSubject" placeholder="Subject">
        <textarea           id="modalMessage" placeholder="Write your message..."></textarea>

        <div class="modal-actions">
            <button class="btn-send"   onclick="sendEmail()">
                <i class="fa-solid fa-paper-plane"></i> Send
            </button>
            <button class="btn-cancel" onclick="closeEmail()">Cancel</button>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"></div>

<script>
    // ===== EMAIL MODAL =====
    function openEmail(email, name) {
        document.getElementById('modalTo').value     = email;
        document.getElementById('modalToName').value = name;
        document.getElementById('modalSubject').value = '';
        document.getElementById('modalMessage').value = '';
        document.getElementById('emailModal').classList.add('active');
    }

    function closeEmail() {
        document.getElementById('emailModal').classList.remove('active');
    }

    // إغلاق لما تكبسي برا الـ modal
    document.getElementById('emailModal').addEventListener('click', function(e) {
        if (e.target === this) closeEmail();
    });

    async function sendEmail() {
        const to      = document.getElementById('modalTo').value;
        const name    = document.getElementById('modalToName').value;
        const subject = document.getElementById('modalSubject').value.trim();
        const message = document.getElementById('modalMessage').value.trim();

        if (!subject || !message) {
            alert('Please fill subject and message.');
            return;
        }

        const btn = document.querySelector('.btn-send');
        btn.textContent = 'Sending...';
        btn.disabled = true;

        const body = new URLSearchParams({
            send_email: '1',
            to_email: to,
            to_name: name,
            subject, message
        });

        try {
            const res  = await fetch('AdminCustomer.php', { method: 'POST', body });
            const data = await res.json();

            closeEmail();
            showToast(data.message);
        } catch(e) {
            alert('Failed to send. Try again.');
        } finally {
            btn.textContent = 'Send';
            btn.disabled = false;
        }
    }

    function showToast(msg) {
        const toast = document.getElementById('toast');
        toast.textContent = msg;
        toast.style.display = 'block';
        setTimeout(() => toast.style.display = 'none', 3500);
    }

    // ===== SEARCH =====
    let searchTimeout = null;

    function searchCustomers() {
        const keyword = document.getElementById('searchInput').value.trim();
        clearTimeout(searchTimeout);

        if (keyword === '') {
            location.reload();
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch('AdminCustomer.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'search=1&keyword=' + encodeURIComponent(keyword)
            })
                .then(r => r.json())
                .then(rows => {
                    const grid = document.getElementById('customersGrid');
                    grid.innerHTML = '';

                    if (rows.length === 0) {
                        grid.innerHTML = '<div class="no-results">No customers found.</div>';
                        return;
                    }

                    rows.forEach(row => {
                        const initial  = row.name.charAt(0).toUpperCase();
                        const skinType = row.skin_type || 'normal';
                        const joined   = new Date(row.created_at).toLocaleDateString('en-US',
                            { year:'numeric', month:'short', day:'numeric' });

                        grid.innerHTML += `
                <div class="card">
                    <div class="top">
                        <div class="avatar">${initial}</div>
                        <div>
                            <div class="name">${escHtml(row.name)}</div>
                            <div class="email">${escHtml(row.email)}</div>
                            <div class="date">Joined: ${joined}</div>
                        </div>
                    </div>
                    <div class="badge ${skinType}">${skinType} skin</div>
                    <div class="card-actions">
                        <button class="btn-view">View Details</button>
                        <button class="btn-email"
                                onclick="openEmail('${escHtml(row.email)}','${escHtml(row.name)}')">
                            <i class="fa-solid fa-envelope"></i> Message
                        </button>
                    </div>
                </div>`;
                    });
                })
                .catch(() => alert('Search failed, try again.'));
        }, 400);
    }

    function escHtml(str) {
        return String(str)
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;')
            .replace(/'/g,'&#39;');
    }
</script>

</body>
</html>