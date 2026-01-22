<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    echo "Invalid order.";
    exit();
}

$order_id = $_GET['order_id'];

// Fetch order
$stmt = $conn->prepare("SELECT orders.*, users.username FROM orders 
                        JOIN users ON orders.user_id = users.id
                        WHERE orders.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "Order not found.";
    exit();
}

// Fetch order items
$stmt = $conn->prepare("SELECT products.name, order_items.quantity, order_items.price 
                        FROM order_items 
                        JOIN products ON order_items.product_id = products.id 
                        WHERE order_items.order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Details</title>
<style>
body { font-family: Arial; margin:0; padding:0; }
.container { max-width:600px; margin:50px auto; padding:20px; border:1px solid #ccc; border-radius:8px; }
h2 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-bottom:20px; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
</style>
</head>
<body>
<div class="container">
<h2>Order #<?= $order['id']; ?> Details</h2>
<p><strong>User:</strong> <?= htmlspecialchars($order['username']); ?></p>
<p><strong>Order Date:</strong> <?= $order['order_date']; ?></p>
<p><strong>Total Amount:</strong> $<?= number_format($order['total_amount'],2); ?></p>

<table>
<tr>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>
</tr>
<?php foreach($items as $item): ?>
<tr>
<td><?= htmlspecialchars($item['name']); ?></td>
<td><?= $item['quantity']; ?></td>
<td>$<?= number_format($item['price'],2); ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="manage_orders.php">Back to Orders</a>
</div>
</body>
</html>
