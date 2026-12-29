<?php
include 'db.php';

// Handle question submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_question'])) {
    $question = trim($_POST['question']);
    
    if (!empty($question)) {
        $stmt = $conn->prepare("INSERT INTO faqs (question) VALUES (?)");
        $stmt->bind_param("s", $question);
        $stmt->execute();
        $success = "Your question has been submitted!";
    } else {
        $error = "Please enter a question";
    }
}

// Get all answered FAQs
$faqs = $conn->query("SELECT * FROM faqs WHERE answer IS NOT NULL ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Rivora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .faq-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .faq-item {
            background: #fff;
            margin-bottom: 1rem;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .faq-question {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .faq-answer {
            color: #555;
            padding-left: 1rem;
            border-left: 3px solid var(--primary-color);
        }
        .faq-form {
            margin-top: 2rem;
            background: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .faq-form textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-bottom: 1rem;
            min-height: 100px;
        }
        .message {
            padding: 0.8rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        .success {
            background: #d4edda;
            color: #155724;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
        <header>
        <div class="logo">
            <img src="images/1.logo.png" alt="Rivora Logo">
        </div>
        <nav>
            <ul>
                <li><a href="home.html">Home</a></li>
                <li><a href="products.php">Shop</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="faq.php">FAQs</a></li>
            </ul>
        </nav>
        
    </header>
    
    <div class="faq-container">
        <h1>Frequently Asked Questions</h1>
        
        <?php if (isset($success)): ?>
            <div class="message success"><?= $success ?></div>
        <?php elseif (isset($error)): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($faqs->num_rows > 0): ?>
            <?php while($faq = $faqs->fetch_assoc()): ?>
                <div class="faq-item">
                    <div class="faq-question">Q: <?= htmlspecialchars($faq['question']) ?></div>
                    <div class="faq-answer">A: <?= htmlspecialchars($faq['answer']) ?></div>
                    <div class="faq-date">Posted on: <?= date('M d, Y', strtotime($faq['created_at'])) ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No FAQs available yet.</p>
        <?php endif; ?>
        
        <div class="faq-form">
            <h2>Ask a Question</h2>
            <form method="POST">
                <textarea name="question" placeholder="Type your question here..." required></textarea>
                <button type="submit" name="submit_question" class="btn-primary">Submit Question</button>
            </form>
        </div>
    </div>
    
    <footer id="footer">
            <p>© 2025 Rivora. All rights reserved.| Designed with ❤️ for fashion lovers</p>
    </footer>
</body>
</html>