<?php
session_start();
include 'db.php';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<h2>My Orders</h2>
<table border="1">
  <tr><th>Order ID</th><th>Total</th><th>Status</th><th>Date</th></tr>
  <?php foreach($orders as $o): ?>
  <tr>
    <td><?= $o['id'] ?></td>
    <td>₹<?= $o['total_amount'] ?></td>
    <td><?= $o['status'] ?></td>
    <td><?= $o['order_date'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>
