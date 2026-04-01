<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* Add to cart */
if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][] = [
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'quantity' => $_POST['quantity']
    ];
}

/* Delete item */
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
}

/* Place order */
if (isset($_POST['place_order'])) {
    $_SESSION['order_placed'] = true;
    $_SESSION['cart'] = []; // empty cart
    header("Location: order_success.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f3f6;
        }
        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #2874f0;
            color: white;
        }
        .btn-delete {
            background: red;
            color: white;
            border: none;
            padding: 6px 10px;
            cursor: pointer;
        }
        .btn-order {
            background: green;
            color: white;
            padding: 12px 20px;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">🛒 Your Cart</h2>

<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

<?php
$grandTotal = 0;

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $index => $item) {
        $total = $item['price'] * $item['quantity'];
        $grandTotal += $total;

        echo "<tr>
                <td>{$item['name']}</td>
                <td>₹{$item['price']}</td>
                <td>{$item['quantity']}</td>
                <td>₹$total</td>
                <td>
                    <a href='dellete.php?delete=$index'>
                        <button class='btn-delete'>Delete</button>
                    </a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>Cart is empty</td></tr>";
}
?>

<tr>
    <th colspan="3">Grand Total</th>
    <th colspan="2">₹<?php echo $grandTotal; ?></th>
</tr>
</table>

<?php if (!empty($_SESSION['cart'])) { ?>
<form method="post" style="text-align:center;">
    <button class="btn-order" type="submit" name="place_order">
        Place Order
    </button>
</form>
<?php } ?>

<div style="text-align:center; margin-top:20px;">
    <a href="shop.php">⬅ Continue Shopping</a>
</div>

</body>
</html>