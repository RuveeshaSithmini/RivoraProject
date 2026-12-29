<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'message' => 'Only POST requests are allowed']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate required fields
$required = ['id', 'email', 'mobile', 'address'];
foreach ($required as $field) {
    if (empty($input[$field])) {
        http_response_code(400); // Bad Request
        echo json_encode(['success' => false, 'message' => "$field is required"]);
        exit;
    }
}

// Database connection
try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=website", 
        "root", 
        ""
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare update query
    $query = "UPDATE user SET email = :email, mobile = :mobile, address = :address";
    $params = [
        ':email' => $input['email'],
        ':mobile' => $input['mobile'],
        ':address' => $input['address'],
        ':id' => $input['id']
    ];

    // Add password update if provided
    if (!empty($input['password'])) {
        $query .= ", password = :password";
        $params[':password'] = password_hash($input['password'], PASSWORD_DEFAULT);
    }

    $query .= " WHERE id = :id";

    // Execute update
    $stmt = $conn->prepare($query);
    $stmt->execute($params);

    // Check if any row was affected
    if ($stmt->rowCount() > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'User updated successfully',
            'updatedFields' => array_keys($input)
        ]);
    } else {
        http_response_code(404); // Not Found
        echo json_encode(['success' => false, 'message' => 'No user found or no changes made']);
    }
} catch(PDOException $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'success' => false, 
        'message' => 'Database error: ' . $e->getMessage(),
        'errorCode' => $e->getCode()
    ]);
}
?>