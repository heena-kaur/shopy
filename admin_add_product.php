<?php include 'heder.php'; ?>

<h2 style="text-align:center;">Add New Product</h2>

<form action="admin_save_product.php" method="POST" enctype="multipart/form-data" class="admin-form">

    <label>Product Name</label>
    <input type="text" name="name" required>

    <label>Price</label>
    <input type="number" name="price" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Product Image</label>
    <input type="file" name="image" required>

    <button type="submit">Save Product</button>

</form>

<?php include 'footer.php'; ?>
