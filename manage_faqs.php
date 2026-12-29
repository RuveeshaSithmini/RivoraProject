<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}

include 'db.php';

// Handle answer submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_answer'])) {
    $faq_id = (int)$_POST['faq_id'];
    $answer = trim($_POST['answer']);
    
    if (!empty($answer)) {
        $stmt = $conn->prepare("UPDATE faqs SET answer = ?, updated_at = NOW() WHERE faq_id = ?");
        $stmt->bind_param("si", $answer, $faq_id);
        
        if ($stmt->execute()) {
            $success = "Answer submitted successfully!";
        } else {
            $error = "Error submitting answer: " . $conn->error;
        }
    } else {
        $error = "Please enter an answer";
    }
}

// Get unanswered questions (where answer IS NULL or empty string)
$unanswered = $conn->query("SELECT * FROM faqs WHERE answer IS NULL OR answer = '' ORDER BY created_at DESC");

// Get answered questions (where answer IS NOT NULL and not empty)
$answered = $conn->query("SELECT * FROM faqs WHERE answer IS NOT NULL AND answer != '' ORDER BY updated_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage FAQs - Admin Panel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 40px;
            padding: 20px;
            background-color: #fff;

            box-shadow: 2px 2px 10px rgb(13, 13, 13)
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        body{
             background-color:rgb(239, 224, 208)
        }
        .admin-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .faq-section {
            margin-bottom: 3rem;
        }
        .faq-item {
            background: #fff;
            margin-bottom: 1rem;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.6);
        }
        .faq-question {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .faq-answer-form textarea {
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
            background:rgba(239, 179, 130, 0.81);
            color:rgb(10, 11, 10);
        }
        .error {
            background:rgba(239, 179, 130, 0.81);;
            color:rgb(220, 121, 131);
        }
        .tabs {
            display: flex;
            margin-bottom: 1rem;
            border-bottom: 1px solid #ddd;
        }
        .tab {
            padding: 0.8rem 1.5rem;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        .tab.active {
            border-bottom-color: var(--primary-color);
            font-weight: 600;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="images/1.logo.png">
        </div>

        <h1>Manage FaQs</h1> 
        <nav>
            <ul>
                <li><a href="admin.html">AdminDashboard</a></li>
                <li><a href="manage_shipments.php">ManageShipments</a></li>
                <li><a href="manage_orders.php">ManageOrders</a></li>
                <li><a href="manage_customers.php">Manage Users</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="admin-container">
        
        
        <?php if (isset($success)): ?>
            <div class="message success"><?= $success ?></div>
        <?php elseif (isset($error)): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>
        
        <div class="tabs">
            <div class="tab active" onclick="switchTab('unanswered')">
                Unanswered Questions 
                <?php if ($unanswered->num_rows > 0): ?>
                    <span class="badge"><?= $unanswered->num_rows ?></span>
                <?php endif; ?>
            </div>
            <div class="tab" onclick="switchTab('answered')">
                Answered Questions
                <?php if ($answered->num_rows > 0): ?>
                    <span class="badge"><?= $answered->num_rows ?></span>
                <?php endif; ?>
            </div>
        </div>
        
        <div id="unanswered" class="tab-content active">
            <h2>Unanswered Questions</h2>
            
            <?php if ($unanswered->num_rows > 0): ?>
                <?php while($faq = $unanswered->fetch_assoc()): ?>
                    <div class="faq-item unanswered">
                        <div class="faq-meta">
                            <span class="faq-id">#<?= $faq['faq_id'] ?></span>
                            <span class="faq-date">Posted: <?= date('M d, Y h:i A', strtotime($faq['created_at'])) ?></span>
                        </div>
                        <div class="faq-question"><?= htmlspecialchars($faq['question']) ?></div>
                        
                        <form method="POST" class="faq-answer-form">
                            <input type="hidden" name="faq_id" value="<?= $faq['faq_id'] ?>">
                            <textarea name="answer" placeholder="Type your answer here..." required></textarea>
                            <button type="submit" name="submit_answer" class="btn-primary">Submit Answer</button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-questions">
                    <i class="fas fa-check-circle"></i>
                    <p>All questions have been answered!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div id="answered" class="tab-content">
            <h2>Answered Questions</h2>
            
            <?php if ($answered->num_rows > 0): ?>
                <?php while($faq = $answered->fetch_assoc()): ?>
                    <div class="faq-item answered">
                        <div class="faq-meta">
                            <span class="faq-id">#<?= $faq['faq_id'] ?></span>
                            <span class="faq-date">Answered: <?= date('M d, Y h:i A', strtotime($faq['updated_at'])) ?></span>
                        </div>
                        <div class="faq-question"><?= htmlspecialchars($faq['question']) ?></div>
                        <div class="faq-answer"><?= htmlspecialchars($faq['answer']) ?></div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-questions">
                    <i class="fas fa-info-circle"></i>
                    <p>No questions have been answered yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function switchTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabId).classList.add('active');
            
            // Update tab styles
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
        }
    </script>
    

</body>
</html>
