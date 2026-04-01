<?php
include 'databasecon.php';

$cart_id = $_GET['id'];

$sql = "DELETE FROM cart WHERE id = $cart_id";
mysqli_query($conn, $sql);

header("Location: cart.php");
exit;
?>
