<?php
session_start();
include 'db.php';

if (isset($_POST['checkout'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $user_id = $_SESSION['user_id'];
    $total = $_SESSION['total_amount']; // from cart

    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, name, address, phone, total_amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $name, $address, $phone, $total]);

    echo "<p style='color:green;'>Order placed successfully!</p>";
}
?>
<?php
session_start();
if (!isset($_SESSION['user_id']) && !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>
<form method="POST" action="">
  <h2>Checkout</h2>
  <label>Name:</label>
  <input type="text" name="name" required><br>
  <label>Address:</label>
  <textarea name="address" required></textarea><br>
  <label>Phone:</label>
  <input type="text" name="phone" required><br>
  <button type="submit" name="checkout">Place Order</button>
</form>
