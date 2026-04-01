<?php
include 'databasecon.php';

$name = $_POST['name'];
$price = $_POST['price'];
$description = $_POST['description'];

$imageName = $_FILES['image']['name'];
$tmpName   = $_FILES['image']['tmp_name'];

$uploadPath = "uploads/" . $imageName;
move_uploaded_file($tmpName, $uploadPath);

$sql = "INSERT INTO products (name, price, image, description)
        VALUES ('$name', '$price', '$imageName', '$description')";

mysqli_query($conn, $sql);

header("Location: shop1.php");
exit;
?>
