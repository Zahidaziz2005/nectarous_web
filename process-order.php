<?php
session_start();
include 'config/db.php';

// Check this in your checkout processing file
// $user_id = $_SESSION['user_id']; // This comes from your login.php

// $sql = "INSERT INTO orders (user_id, first_name, last_name, total_amount, status) 
//         VALUES ('$user_id', '$f_name', '$l_name', '$total', 'Pending')";



if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    // 1. Collect and Sanitize Customer Data
    $user_id = $_SESSION['user_id']; // This comes from your login.php
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);

    // 2. Calculate Final Total
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    $shipping = 150.00;
    $total_amount = $subtotal + $shipping;

    // 3. Insert into 'orders' table
    $order_query = "INSERT INTO orders (user_id,email, first_name, last_name, address, city, phone, total_amount, payment_method) 
                    VALUES ('$user_id', '$email', '$first_name', '$last_name', '$address', '$city', '$phone', '$total_amount', '$payment_method')";

    if (mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn); // Get the ID of the order just created

        // 4. Insert each item into 'order_items' table
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $p_id = $product_id;
            // $p_id = $item['id'];
            $p_name = mysqli_real_escape_string($conn, $item['name']);
            $p_weight = mysqli_real_escape_string($conn, $item['weight']);
            $p_qty = $item['quantity'];
            $p_price = $item['price'];

            $item_query = "INSERT INTO order_items (order_id, product_id, product_name, weight, quantity, price) 
                           VALUES ('$order_id', '$p_id', '$p_name', '$p_weight', '$p_qty', '$p_price')";
            mysqli_query($conn, $item_query);
        }

        // 5. Success! Clear the cart and redirect
        unset($_SESSION['cart']);
        header("Location: order-success.php?order_id=" . $order_id);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit();
}
?>