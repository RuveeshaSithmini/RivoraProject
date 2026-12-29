<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "website";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM shipments";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Shipments</title>
    <link rel="stylesheet" href="admin.css"> <!-- Same theme -->
    <link rel="stylesheet" href="style.css">
    <style>
        header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: #ffffff;
    z-index: 1000;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Push content below navbar */
table {
    margin-top: 140px;
}

    </style>
</head>
<body>
    <header>
    <div class="logo">
            <img src="images/1.logo.png">
        </div>
        <h1>Manage Shipments</h1>
        <nav>
            <ul>
                <li><a href="admin.html">AdminDashboard</a></li>
                <li><a href="manage_faqs.php">FaQs</a></li>
                <li><a href="customer_updates.php">CustomerUpdates</a></li>
                <li><a href="manage_customers.php">Manage Users</a></li>
            </ul>
        </nav>
    </header>
    
    <table>
        <tr>
            <th>Shipment ID</th>
            <th>Order ID</th>
            <th>Courier Name</th>
            <th>Tracking Number</th>
            <th>Status</th>
            <th>Shipped Date</th>
            <th>Delivered Date</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['shipment_id'] ?></td>
            <td><?= $row['order_id'] ?></td>
            <td><?= $row['courier_name'] ?></td>
            <td><?= $row['tracking_number'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['shipped_date'] ?></td>
            <td><?= $row['delivered_date'] ?></td>

        </tr>
        <?php endwhile; ?>
    </table>
    
</body>
</html>
