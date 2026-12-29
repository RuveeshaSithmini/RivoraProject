<?php
session_start();

// Connect to the database
$conn = new mysqli("localhost", "root", "", "website");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form inputs
$email = $_POST['email'];
$password = $_POST['password'];

// Check if user exists
$sql = "SELECT * FROM user WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    
    // Verify password
    if (password_verify($password, $row['password'])) {
        // Login successful
        $_SESSION['email'] = $email;
        header('Location: products.php');
        exit;
    } else {
        echo "Incorrect password!";
    }
} else {
    echo "User not found!";
}

$conn->close();
?>
