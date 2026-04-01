<?php
include 'databasecon.php';

$product_id = $_GET['id'];

// Check if product already in cart
$check = "SELECT * FROM cart WHERE product_id = $product_id";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    // Increase quantity
    $sql = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = $product_id";
} else {
    // Insert new product
    $sql = "INSERT INTO cart (product_id, quantity) VALUES ($product_id, 1)";
}

mysqli_query($conn, $sql);

header("Location: cart.php");
exit;
?>

