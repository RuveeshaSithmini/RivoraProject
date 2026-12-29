<?php
session_start();

if (isset($_POST['add_to_cart'])) {
    $item = array(
        'id' => $_POST['product_id'],
        'name' => $_POST['name'],
        'price' => (float)$_POST['price'], // Ensure price is float
        'picture' => $_POST['picture'], // Store just the filename
        'quantity' => 1
    );

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$cart_item) {
        if ($cart_item['id'] == $item['id']) {
            $cart_item['quantity'] += 1;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
}

// Handle remove item
if (isset($_GET['remove'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $_GET['remove']) {
            unset($_SESSION['cart'][$key]);
            break;
        }
    }
    // Reindex array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header('Location: cart.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rivora - Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color:rgb(18, 17, 16);
            --secondary-color:rgb(238, 183, 125);
            --dark-color: #333;
            --light-color:rgb(251, 239, 221);
            --gray-color:rgb(110, 107, 100);
            --white-color: #fff;
            --border-radius: 5px;
            --box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color:rgb(232, 212, 177);
            color: var(--dark-color);
            line-height: 1.6;
        }

        header {
            background-color: var(--white-color);
            box-shadow: var(--box-shadow);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 50px;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 1.5rem;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: var(--primary-color);
        }

        .cart-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .cart-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .cart-header h2 {
            font-size: 2rem;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .cart-items {
            background-color: var(--white-color);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 1.5rem;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: var(--border-radius);
        }

        .cart-item-details {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .cart-item-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }

        .cart-item-price {
            font-size: 1rem;
            color: var(--gray-color);
            margin-bottom: 0.5rem;
        }

        .cart-item-subtotal {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark-color);
        }

        .cart-item-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 1rem;
        }

        .quantity-control {
            display: flex;
            align-items: center;
        }

        .quantity-control input {
            width: 60px;
            text-align: center;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            margin: 0 0.5rem;
        }

        .quantity-control button {
            background-color: var(--light-color);
            border: 1px solid #ddd;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .quantity-control button:hover {
            background-color:rgb(241, 208, 182);
        }

        .remove-item {
            color: var(--primary-color);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .remove-item:hover {
            text-decoration: underline;
        }

        .cart-summary {
            background-color: var(--white-color);
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .cart-total {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--dark-color);
        }

        .checkout-btn {
            background-color: var(--primary-color);
            color: var(--white-color);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: var(--border-radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.6s;
        }

        .checkout-btn:hover {
            background-color: var(--secondary-color);
        }

        .empty-cart {
            text-align: center;
            padding: 3rem 0;
        }

        .empty-cart p {
            font-size: 1.2rem;
            color: var(--gray-color);
            margin-bottom: 1rem;
        }

        .empty-cart a {
            display: inline-block;
            background-color: var(--primary-color);
            color: var(--white-color);
            padding: 0.8rem 1.5rem;
            border-radius: var(--border-radius);
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.6s;
        }

        .empty-cart a:hover {
            background-color: var(--secondary-color);
        }

        footer {
            background-color: var(--dark-color);
            color: var(--white-color);
            text-align: center;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .cart-item-actions {
                align-items: center;
            }

            .cart-item-img {
                margin: 0 auto;
            }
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
                <li><a href="faq.php">LogQuestions</a></li>
            </ul>
        </nav>
    </header>
    
    <div class="cart-container">
        <div class="cart-header">
            <h2>Your Shopping Cart</h2>
        </div>
        
        <div class="cart-items">
            <?php
            $total = 0;
            
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $item) {
                    $item_total = $item['price'] * $item['quantity'];
                    $total += $item_total;
                    
                    // Debug output (remove in production)
                    echo "<!-- Item Debug: ";
                    print_r($item);
                    echo " -->";
                    
                    // Construct image path
                    $imagePath = htmlspecialchars($item['picture']);
                    $fallbackImage = 'images/placeholder.png';
                    
                    // Check if image exists
                    if (!file_exists($imagePath)) {
                        $imagePath = $fallbackImage;
                    }
                    ?>
                    <div class="cart-item">
                        <img src="<?= $imagePath ?>" 
                             alt="<?= htmlspecialchars($item['name']) ?>" 
                             class="cart-item-img"
                             onerror="this.onerror=null;this.src='<?= $fallbackImage ?>';">
                        
                        <div class="cart-item-details">
                            <h3 class="cart-item-name"><?= htmlspecialchars($item['name']) ?></h3>
                            <p class="cart-item-price">Price: LKR <?= number_format($item['price'], 2) ?></p>
                            <p class="cart-item-subtotal">Subtotal: LKR <?= number_format($item_total, 2) ?></p>
                        </div>
                        
                        <div class="cart-item-actions">
                            <form method="post" action="update_cart.php" class="quantity-control">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <button type="button" class="quantity-decrease">-</button>
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1">
                                <button type="button" class="quantity-increase">+</button>
                            </form>
                            
                            <a href="cart.php?remove=<?= $item['id'] ?>" class="remove-item">
                                <i class="fas fa-trash-alt"></i> Remove
                            </a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="empty-cart">
                    <p>Your cart is empty</p>
                    <a href="products.php">Continue Shopping</a>
                </div>';
            }
            ?>
        </div>
        
        <?php if (!empty($_SESSION['cart'])) : ?>
            
        <div class="cart-summary">
            
            <div class="cart-total">
                <p>Cart Summery</p>
                Total: LKR <?= number_format($total, 2) ?>
            </div>
            <button class="checkout-btn">Proceed to Checkout</button>
        </div>
        <?php endif; ?>
    </div>
    
    <footer>
        <p>© 2025  Rivora. All rights reserved.| Designed with ❤️ for fashion lovers</p>
    </footer>

    <script>
        // Quantity controls
        document.querySelectorAll('.quantity-increase').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type=number]');
                input.stepUp();
                this.parentNode.submit();
            });
        });

        document.querySelectorAll('.quantity-decrease').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentNode.querySelector('input[type=number]');
                input.stepDown();
                this.parentNode.submit();
            });
        });

        // Auto-submit when quantity changes
        document.querySelectorAll('input[name="quantity"]').forEach(input => {
            input.addEventListener('change', function() {
                this.form.submit();
            });
        });
    </script>
</body>
</html>