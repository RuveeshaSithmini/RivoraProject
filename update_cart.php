<?php
session_start();

if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $_POST['product_id']) {
            $item['quantity'] = max(1, (int)$_POST['quantity']);
            break;
        }
    }
}

header('Location: cart.php');
exit;
?>