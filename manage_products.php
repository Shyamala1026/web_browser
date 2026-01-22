<?php
include '../includes/db.php';

$stmt = $conn->prepare("SELECT * FROM orders ORDER BY order_date DESC");
$stmt->execute();
$orders = $stmt->fetchAll();

if (isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $id]);
    echo "<p>Order updated!</p>";
}
?>

<h2>All Orders</h2>
<table border="1">
  <tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Action</th></tr>
  <?php foreach($orders as $o): ?>
  <tr>
    <td><?= $o['id'] ?></td>
    <td><?= $o['user_id'] ?></td>
    <td>₹<?= $o['total_amount'] ?></td>
    <td><?= $o['status'] ?></td>
    <td>
      <form method="POST">
        <input type="hidden" name="id" value="<?= $o['id'] ?>">
        <select name="status">
          <option>Pending</option>
          <option>Completed</option>
          <option>Cancelled</option>
        </select>
        <button name="update_status">Update</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>
