<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $quantity = (int)$_POST['quantity'];
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);

    // Fetch product details
    $query = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        // Determine correct price
        $price = (!empty($product['sale_price']) && $product['sale_price'] > 0) 
                 ? $product['sale_price'] 
                 : $product['original_price'];
        
        // Unique key for the cart item (Product ID + Weight)
        $cart_id = $product_id . "_" . $weight;

        // Create the item array
        $item_array = array(
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $price,
            'weight' => $weight,
            'quantity' => $quantity,
            'image' => $product['image_url']
        );

        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Add to cart or update quantity
        if (isset($_SESSION['cart'][$cart_id])) {
            $_SESSION['cart'][$cart_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cart_id] = $item_array;
        }

        /* LOGIC FOR REDIRECTION
           Check which button was pressed in product-view.php
        */
        if (isset($_POST['buy_now'])) {
            // User wants to purchase immediately
            header("Location: checkout.php");
            exit();
        } else {
            // User just wants to add to cart and stay on product page
            header("Location: product-view.php?id=$product_id&status=added");
            exit();
        }
    } else {
        // If product doesn't exist, go back to shop
        header("Location: shop.php");
        exit();
    }
} else {
    // Redirect if page is accessed directly without POST
    header("Location: index.php");
    exit();
}
?>