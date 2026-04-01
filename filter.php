<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ShopEase | Filters</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        background: grey to pink;
    }

   
    /* FILTER SECTION */
    .filters {
        width: 250px;
        background: white;
        padding: 20px;
        border-radius: 5px;
    }

    .filters h3 {
        margin-bottom: 10px;
    }

    .filters label {
        display: block;
        margin-bottom: 8px;
        cursor: pointer;
    }

</style>
</head>

<body>


<div class="dropdown">

    <!-- FILTERS -->
    <div class="dropdown">
        <h3>Category</h3>
        <label><input type="checkbox" class="category" value="clothing"> Clothing</label>
        <label><input type="checkbox" class="category" value="electronics"> Electronics</label>
        <label><input type="checkbox" class="category" value="shoes"> Shoes</label>

        <h3>Price</h3>
        <label><input type="radio" name="price" value="all" checked> All</label>
        <label><input type="radio" name="price" value="0-50"> Under $50</label>
        <label><input type="radio" name="price" value="50-100">$50 - $100</label>
    </div>

   
</div>

<script>
    const categoryCheckboxes = document.querySelectorAll('.category');
    const priceRadios = document.querySelectorAll('input[name="price"]');
    const products = document.querySelectorAll('.product');

    function filterProducts() {
        const selectedCategories = Array.from(categoryCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.value);

        const selectedPrice = document.querySelector('input[name="price"]:checked').value;

        products.forEach(product => {
            const category = product.dataset.category;
            const price = parseInt(product.dataset.price);

            let categoryMatch = selectedCategories.length === 0 || selectedCategories.includes(category);
            let priceMatch = true;

            if (selectedPrice === "0-50") priceMatch = price <= 50;
            if (selectedPrice === "50-100") priceMatch = price > 50 && price <= 100;

            product.style.display = categoryMatch && priceMatch ? "block" : "none";
        });
    }

    categoryCheckboxes.forEach(cb => cb.addEventListener('change', filterProducts));
    priceRadios.forEach(rb => rb.addEventListener('change', filterProducts));
</script>

</body>
</html>