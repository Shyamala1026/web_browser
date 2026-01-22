<?php
include 'includes/db.php';
include 'includes/phpqrcode/qrlib.php,;


if ($conn) {
    echo "Database connected successfully!";
} else {
    echo "Failed to connect to the database.";
}
?>
<?php
$host = "localhost";
$dbname = "ecommerce";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?><?php
include '../includes/phpqrcode/qrlib.php';
QRcode::png("Test QR Code");
?>
