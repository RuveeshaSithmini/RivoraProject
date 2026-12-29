<?php
session_start();
include 'db.php';

$sql = "SELECT * FROM products"; //get Products from database
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rivora - Accessories</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>

</head>
<body>
    <header>
        <div class="logo">
            <img src="images/1.logo.png">
        </div>
        <nav>
            <ul>
                <li><a href="home.html">Home</a></li>
                <li><a href="products.php">Shop</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="login.html">Login/Register</a></li>
                <li><a href="faq.php">LogQuestions</a></li>
            </ul>
        </nav>
        <div class="search-bar">
            <input type="text" id="search" placeholder="Search for products...">
            <button onclick="searchProducts()">Search</button>
        </div>
    </header>

    <section class="category-products">

        <section id="categories" class="categories">
            <h2>Pick Your Fashion</h2>
            <div class="category-grid">
                <a href="beauty.php" class="category">Beauty</a>
                <a href="jewelry.php" class="category">Jewelry</a>
                <a href="fashion.php" class="category">Fashion</a>
                <a href="wellness.php" class="category">Wellness</a>
                <a href="accessories.php" class="category">Accessories</a>
            </div>
        </section>

        <h2>Accessories</h2>

        <div class="product-grid">
            <?php while ($row = $result->fetch_assoc()) : ?>
            <div class="product" data-category="accessories">

                <?php
                    $picture = htmlspecialchars($row['picture']);
                    if (strpos($picture, 'images/') === 0) {
                        $imgPath = $picture;
                    } else {
                        $imgPath = "images/" . $picture;
                    }
                    echo "<!-- Trying to load: $imgPath -->";
                ?>

                <img src="<?= $imgPath ?>" alt="<?= htmlspecialchars($row['name']); ?>"
                    onerror="this.onerror=null;this.src='images/placeholder.png';" />



                <h3><?= htmlspecialchars($row['name']); ?></h3>
                <p class="product-price">LKR <?= number_format((float)$row['price'], 2); ?></p>

                <!--product display loop -->
                <form method="post" action="cart.php">
                    <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
                    <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']); ?>">
                    <!-- Force float type when sending price -->
                    <input type="hidden" name="price" value="<?= (float)$row['price']; ?>">
                    <input type="hidden" name="picture" value="<?= htmlspecialchars($row['picture']); ?>">
                    <button type="submit" name="add_to_cart">Add to Cart</button>
                </form>

                <button class="buy-now">Buy Now</button>
            </div>
            <?php endwhile; ?>

        </div>

        <footer id="footer">
            <p>© 2025 Rivora. All rights reserved.| Designed with ❤️ for fashion lovers</p>
        </footer>
    
</body>
</html>