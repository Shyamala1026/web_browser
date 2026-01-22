<?php
session_start();
include 'includes/db.php';

// Fetch products
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Store Hub</title>
<style>
body { font-family: Arial; margin:0; padding:0; }
header { background:#27ae60; color:white; padding:15px; text-align:center; }
header a { color:white; margin-left:15px; text-decoration:none; font-weight:bold; }
.products { display:flex; flex-wrap:wrap; justify-content:center; margin:20px; }
.product { border:1px solid #ccc; border-radius:8px; padding:15px; margin:10px; width:200px; text-align:center; }
.product img { width:150px; height:130px; }
button { padding:6px 12px; border:none; background:#27ae60; color:white; border-radius:4px; cursor:pointer; }
button:hover { background:#16a085; }
</style>
</head>
<body>
<header>
<h1>STORE HUB</h1>
<a href="pages/login.php">Login</a>
<a href="pages/register.php">Register</a>
<a href="pages/cart.php">Cart</a>
<a href="logout.php">Logout</a>
</header>

<div class="products">
<?php foreach($products as $product): ?>
<div class="product">
    <h3><?= htmlspecialchars($product['name']); ?></h3>
    <p>$<?= number_format($product['price'],2); ?></p>
    <p><?= htmlspecialchars($product['description']); ?></p>
    <?php if($product['image']): ?>
        <img src="images/<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>">
    <?php endif; ?>
    <form method="POST" action="pages/cart.php">
        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>
<?php endforeach; ?>
</div>
</body>
</html>

