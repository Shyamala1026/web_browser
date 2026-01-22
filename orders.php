<?php
session_start();
include '../includes/db.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders for the logged-in user
$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<style>
body { font-family: Arial; margin:0; padding:0; }
.container { max-width:800px; margin:50px auto; padding:20px; border:1px solid #ccc; border-radius:8px; }
h2 { text-align:center; }
table { width:100%; border-collapse: collapse; margin-bottom:20px; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
a { color: #27ae60; text-decoration: none; }
a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
<h2>My Orders</h2>

<?php if(empty($orders)): ?>
<p style="text-align:center;">You have not placed any orders yet.</p>
<?php else: ?>
<table>
<tr>
<th>Order ID</th>
<th>Total Amount</th>
<th>Order Date</th>
<th>Details</th>
</tr>
<?php foreach($orders as $order): ?>
<tr>
<td>#<?= $order['id']; ?></td>
<td>$<?= number_format($order['total_amount'],2); ?></td>
<td><?= $order['order_date']; ?></td>
<td><a href="order_details.php?order_id=<?= $order['id']; ?>">View</a></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>
</body>
</html>
