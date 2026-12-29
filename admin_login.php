<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validate credentials
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.html');
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>

<html>

<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: white;
            justify-content: center;
            gap: 20px;
        }

        .login-container{
            flex-direction: column;
        }

        .admin-btn {
            display: block;
            text-align: center;
            margin-top: 15px;
            padding: 12px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            }

        .admin-btn:hover {
            background-color: #000;
        }

    </style>
</head>


<body>
    <div class="login-container">
        <div class="header">
            
            <h1>Rivora Admin Dashboard!</h1>
        </div>
        <div>
            <form method="POST">
                <h2>Welcome to Rivora</h2>
                <p>Admin Login</p>

                <?php if (isset($error)): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>


    </div>
</body>

</html>