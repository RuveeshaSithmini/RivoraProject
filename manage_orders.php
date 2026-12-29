<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "website";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM orders";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="style.css">
    <style>
        select {
            padding: 5px;
            border-radius: 5px;
        }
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
        <h1>Manage Orders</h1>
        <nav>
            <ul>
                <li><a href="admin.html">AdminDashboard</a></li>
                <li><a href="manage_shipments.php">ManageShipments</a></li>
                <li><a href="manage_faqs.php">FaQs</a></li>
                <li><a href="manage_customers.php">ManageUsers</a></li>
            </ul>
        </nav>
    </header>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer ID</th>
            <th>Product ID</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Order Date</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['order_id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= $row['product_id'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['total_price'] ?></td>
            <td>
                <form method="POST" action="update_status.php">
                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                    <select name="status" onchange="this.form.submit()">
                        <?php
                        $statuses = ["Processing", "On the Way", "Delivered"];
                        foreach ($statuses as $status) {
                            $selected = ($row['status'] == $status) ? "selected" : "";
                            echo "<option value='$status' $selected>$status</option>";
                        }
                        ?>
                    </select>
                </form>
            </td>
            <td><?= $row['order_date'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
