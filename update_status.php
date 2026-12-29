<?php
//to update the status of the order(proccessing, ontheway, delivered)
$host = "localhost";
$username = "root";
$password = "";
$database = "website";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$order_id = $_POST['order_id'];
$status = $_POST['status'];

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt->bind_param("si", $status, $order_id);
$stmt->execute();
$stmt->close();

$conn->close();

// Redirect back to manage_orders.php
header("Location: manage_orders.php");
exit;
?>
