<?php
// Database Connection
$servername = "localhost";
$username = "root"; // default for XAMPP
$password = ""; // leave blank for XAMPP
$dbname = "website";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$email = $_POST['email'];
$password = $_POST['password'];
$confirmPassword = $_POST['confirmPassword'];
$mobile = $_POST['mobile'];
$address = $_POST['address'];

// Check if passwords match
if ($password !== $confirmPassword) {
    echo "Passwords do not match!";
    exit;
}

// Hash the password for security
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$sql = "INSERT INTO user (email, password, mobile, address)
        VALUES ('$email', '$hashedPassword', '$mobile', '$address')";

if ($conn->query($sql) === TRUE) {
    header('Location: login.html');
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
