<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db.php';

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Check if product exists in database to get current price/name
    $query = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        // If product is already in cart, just increase quantity
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            // Add new item to cart session
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['sale_price'],
                'image' => $product['image_url'],
                'weight' => $product['weight_options'],
                'quantity' => $quantity
            ];
        }
        
        // Redirect back to the page they came from with a success message
        header("Location: " . $_SERVER['HTTP_REFERER'] . "?status=added");
        exit();
    }
}

// Logic for removing an item
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    header("Location: cart.php");
    exit();
}

// If accessed directly without POST data, send them to shop
header("Location: shop.php");
exit();