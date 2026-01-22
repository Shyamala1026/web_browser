<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];

    // Check if already in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        // Update quantity
        $stmt = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $product_id]);
    }
}

// Remove from cart
if (isset($_POST['remove_from_cart'])) {
    $cart_id = $_POST['cart_id'];
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->execute([$cart_id]);
}

// Fetch cart items
$stmt = $conn->prepare("SELECT cart.id AS cart_id, products.id AS product_id, products.name, products.price, cart.quantity
                        FROM cart
                        JOIN products ON cart.product_id = products.id
                        WHERE cart.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cart</title>
<style>
body { font-family: Arial; margin:0; padding:0; }
.container { max-width:800px; margin:50px auto; padding:20px; }
table { width:100%; border-collapse: collapse; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
button { padding:6px 12px; border:none; background:#27ae60; color:white; border-radius:4px; cursor:pointer; }
button:hover { background:#16a085; }
a { text-decoration:none; color:#27ae60; }
</style>
</head>
<body>
<div class="container">
<h2>Your Cart</h2>

<?php if(empty($cart_items)): ?>
<p>Your cart is empty.</p>
<?php else: ?>
<table>
<tr>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>
<?php foreach($cart_items as $item): ?>
<tr>
<td><?= htmlspecialchars($item['name']); ?></td>
<td>$<?= number_format($item['price'],2); ?></td>
<td><?= $item['quantity']; ?></td>
<td>$<?= number_format($item['price'] * $item['quantity'],2); ?></td>
<td>
<form method="POST">
    <input type="hidden" name="cart_id" value="<?= $item['cart_id']; ?>">
    <button type="submit" name="remove_from_cart">Remove</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3"><strong>Grand Total</strong></td>
<td colspan="2"><strong>$<?= number_format($total,2); ?></strong></td>
</tr>
</table>

<form method="POST" action="payment.php">
    <button type="submit">Proceed to Pay</button>
</form>
<?php endif; ?>
</div>
</body>
</html>

