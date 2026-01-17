<?php
session_start();
require "db.php";

// User must be logged in
if (!isset($_SESSION['customer_id'])) {
    die("Please log in to place an order.");
}

$customer_id = $_SESSION['customer_id'];

if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $item) {

        $drawing_id = $item['id'];
        $quantity = $item['quantity'];

        $sql = "INSERT INTO orders (customer_id, drawing_id, quantity, order_date)
                VALUES ('$customer_id', '$drawing_id', '$quantity', NOW())";

        $conn->query($sql);
    }

    // Clear cart after saving
    unset($_SESSION['cart']);
}

// Redirect to thank you page
header("Location: thankyou.php");
exit;
?>
