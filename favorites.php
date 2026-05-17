<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int)$_SESSION['user_id'];

$query = mysqli_query($conn, "
    SELECT p.*
    FROM favorites f
    JOIN products p ON f.product_id = p.id
    WHERE f.user_id = $uid
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Favorites</title>

<style>
body{
    font-family: Arial;
    background:#f8f3ee;
    margin:0;
    padding:30px;
}

.container{
    max-width:1100px;
    margin:auto;
}

h1{
    text-align:center;
    color:#5a3927;
    margin-bottom:30px;
}

.fav-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.fav-card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}

.fav-card:hover{
    transform:translateY(-5px);
}

.fav-img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.fav-info{
    padding:15px;
    text-align:center;
}

.fav-info h3{
    margin:10px 0;
    color:#5a3927;
    font-size:16px;
}

.fav-info p{
    color:#a36b43;
    font-weight:bold;
}

button{
    margin-top:10px;
    padding:8px 14px;
    border:none;
    background:#8a5a3c;
    color:white;
    border-radius:20px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#6d472d;
}
</style>

</head>

<body>
<?php include 'nav.php'; ?>
<div class="container">

<h1>❤️ My Favorites</h1>

<div class="fav-grid">

<?php while($p = mysqli_fetch_assoc($query)): ?>

<?php
// ✅ FIX IMAGE PATH (important)
$img = $p['image'];

if (!str_starts_with($img, 'images/')) {
    $img = 'images/' . $img;
}
?>

<div class="fav-card">

    <img src="<?= htmlspecialchars($img) ?>" class="fav-img">

    <div class="fav-info">

        <h3><?= htmlspecialchars($p['name']) ?></h3>

        <p>$<?= number_format($p['price'], 2) ?></p>

        <button onclick="removeFav(<?= (int)$p['id'] ?>)">
            Remove
        </button>

    </div>

</div>

<?php endwhile; ?>

</div>
</div>

<script>
function removeFav(productId){

    fetch("api/remove_favorite.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            product_id: productId
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === "ok"){
            location.reload();
        } else {
            alert("Error removing item");
        }
    })
    .catch(() => alert("Server error"));
}
</script>

</body>
</html>