<?php
session_start();
include '../includes/db.php';

// Protect page: only admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch all orders
$stmt = $conn->query("SELECT orders.id, orders.user_id, users.username, orders.total_amount, orders.order_date 
                      FROM orders 
                      JOIN users ON orders.user_id = users.id 
                      ORDER BY orders.order_date DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin - Manage Orders</title>
<style>
body { font-family: Arial; margin:0; padding:0; }
.container { max-width:900px; margin:50px auto; padding:20px; border:1px solid #ccc; border-radius:8px; }
h2 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-bottom:20px; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
a { color: #27ae60; text-decoration:none; }
a:hover { text-decoration: underline; }
button { padding:6px 12px; border:none; background:#27ae60; color:white; border-radius:4px; cursor:pointer; }
button:hover { background:#16a085; }
</style>
</head>
<body>
<div class="container">
<h2>All Orders</h2>

<?php if(empty($orders)): ?>
<p style="text-align:center;">No orders found.</p>
<?php else: ?>
<table>
<tr>
<th>Order ID</th>
<th>User</th>
<th>Total Amount</th>
<th>Order Date</th>
<th>Action</th>
</tr>
<?php foreach($orders as $order): ?>
<tr>
<td>#<?= $order['id']; ?></td>
<td><?= htmlspecialchars($order['username']); ?></td>
<td>$<?= number_format($order['total_amount'],2); ?></td>
<td><?= $order['order_date']; ?></td>
<td>
<a href="order_details.php?order_id=<?= $order['id']; ?>">View</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</body>
</html>
