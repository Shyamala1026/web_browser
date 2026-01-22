<?php
session_start();
include '../includes/db.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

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

// Handle Pay Now
if (isset($_POST['pay_now']) && !empty($cart_items)) {
    
    // Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt->execute([$user_id, $total]);
    $order_id = $conn->lastInsertId();

    // Insert into order_items
    foreach ($cart_items as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
    }
    if (!empty($cart_items)) {
    $upi_id = "merchant@upi"; // Replace with your UPI ID
    $amount = $total;
    $qr_data = "upi://pay?pa=$upi_id&pn=StoreHub&am=$amount&cu=INR";
    $qr_file = "../images/payment_qr.png";  // save image
    QRcode::png($qr_data, $qr_file, QR_ECLEVEL_L, 6, 4); // generates QR code
}

    // Clear user's cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    $success_message = "Payment Successful! Your Order ID is #$order_id";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment</title>
<style>
body { font-family: Arial; }
.container { max-width:600px; margin:50px auto; padding:20px; border:1px solid #ccc; border-radius:8px; }
button { padding:10px 15px; background:#27ae60; color:white; border:none; border-radius:4px; cursor:pointer; }
button:hover { background:#16a085; }
</style>
</head>
<body>
<div class="container">
<h2>Payment Page</h2>

<?php if(!empty($success_message)): ?>
<p style="color:green; font-weight:bold;"><?= $success_message; ?></p>
<a href="index.php">Back to Home</a>
<?php elseif(empty($cart_items)): ?>
<p>Your cart is empty.</p>
<a href="index.php">Shop Now</a>
<?php else: ?>
<form method="POST">
    <p>Total Amount: $<?= number_format($total,2); ?></p>
    <button type="submit" name="pay_now">Pay Now</button>
</form>
<?php endif; ?>

</div>
</body>
</html>
