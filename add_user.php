<?php
header('Content-Type: application/json');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $address = $_POST['address'] ?? '';
    
    // Validate inputs
    if (empty($email) || empty($password) || empty($mobile) || empty($address)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password_db = "";
    $dbname = "website";
    
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password_db);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $conn->prepare("INSERT INTO user (email, password, mobile, address) VALUES (:email, :password, :mobile, :address)");
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':mobile', $mobile);
        $stmt->bindParam(':address', $address);
        
        if ($stmt->execute()) {
            // Get the ID of the newly inserted user
            $lastId = $conn->lastInsertId();
            echo json_encode([
                'success' => true, 
                'message' => 'User added successfully',
                'userId' => $lastId
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add user']);
        }
    } catch(PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            echo json_encode(['success' => false, 'message' => 'Email already exists']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>