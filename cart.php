<?php
include 'databasecon.php';
include 'heder.php';
?>

<h2 style="text-align:center;">My Cart</h2>

<table border="1" width="80%" align="center" cellpadding="10">
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Price</th>
    <th>Qty</th>
    <th>Total</th>
    <th>Action</th>
</tr>

<?php
$sql = "
SELECT cart.id AS cart_id, products.*
FROM cart
JOIN products ON cart.product_id = products.id
";

$result = mysqli_query($conn, $sql);
$grandTotal = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $total = $row['price'] * 1;
    $grandTotal += $total;
?>
<tr>
    <td>
        <img src="uploads/<?php echo $row['image']; ?>" width="60">
    </td>
    <td><?php echo $row['name']; ?></td>
    <td>₹<?php echo $row['price']; ?></td>
    <td>1</td>
    <td>₹<?php echo $total; ?></td>
    <td>
        <a href="delete_cart.php?id=<?php echo $row['cart_id']; ?>">
            <button>Remove</button>
        </a>
    </td>
</tr>
<?php } ?>

<tr>
    <td colspan="4" align="right"><strong>Grand Total</strong></td>
    <td colspan="2"><strong>₹<?php echo $grandTotal; ?></strong></td>
</tr>
</table>
   <a href="shop1.php">
            <button>Continue Shopping </button>
        </a>
<?php include 'footer.php'; ?>
