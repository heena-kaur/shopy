<?php
session_start();
?>
<?php
include 'databasecon.php';
include 'heder.php';
include 'slide.php'; 

// Get filters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';

// Base query
$sql = "SELECT * FROM products WHERE 1";

// Apply filters
if (!empty($search)) {
    $sql .= " AND name LIKE '%$search%'";
}

if (!empty($min_price)) {
    $sql .= " AND price >= $min_price";
}

if (!empty($max_price)) {
    $sql .= " AND price <= $max_price";
}

$result = mysqli_query($conn, $sql);
?>

<!-- FILTER FORM -->
<form method="GET" style="margin:20px;">
    <input type="text" name="search" placeholder="Search product"
           value="<?php echo $search; ?>">

    <input type="number" name="min_price" placeholder="Min Price"
           value="<?php echo $min_price; ?>">

    <input type="number" name="max_price" placeholder="Max Price"
           value="<?php echo $max_price; ?>">

    <button type="submit">Apply</button>
    <a href="shop1.php"><button type="button">Clear</button></a>
</form>


<!-- PRODUCTS -->
<div class="products">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="product-card">
        <img src="uploads/<?php echo $row['image']; ?>" width="150">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹ <?php echo $row['price']; ?></p>
        <p><?php echo $row['description']; ?></p>

      
    <a href="add_to_cart.php?id=<?php echo $row['id']; ?>">
        <button>Add to Cart</button>
    </a>

    
 
    </div>
<?php
    }
} else {
    echo "<p>No products found</p>";
}
?>
</div>

<?php include 'footer.php'; ?>
