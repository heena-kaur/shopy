<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        body 
		{
            font-family: Arial, sans-serif;
            background: pink;
        }

        .container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            padding: 20px;
        }

        .card {
            background: white;
            width: 220px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            padding: 15px;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 180px;
            height: 160px;
            object-fit: contain;
        }

        .product-name {
            font-weight: bold;
            margin: 10px 0;
        }

        .price {
            color: green;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .qty {
            width: 60px;
            padding: 5px;
        }

        .btn {
            background: #ff9f00;
            border: none;
            padding: 10px;
            width: 100%;
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
            border-radius: 4px;
        }

        .btn:hover {
            background: #fb641b;
            color: white;
        }

        .cart-link {
            margin: 20px;
            display: inline-block;
            font-size: 16px;
        }
    </style>
</head>
<body>

<a class="cart-link" href="dellete.php">🛒 View Cart</a>

<div class="container">

    <!-- Product 1 -->
    <div class="card">
        <form method="post" action="dellete.php">
            <img src=".watch.jpg" alt="Watch">
            <div class="product-name">Watch</div>
            <div class="price">₹80,00</div>

            <input type="hidden" name="name" value="Watch">
            <input type="hidden" name="price" value="8000">

            Quantity:
            <input class="qty" type="number" name="quantity" value="1" min="1">

            <button class="btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
        </form>
    </div>

    <!-- Product 2 -->
    <div class="card">
        <form method="post" action="dellete.php">
            <img src="led..jpg" alt="LED">
            <div class="product-name">Smart TV</div>
            <div class="price">₹30,000</div>

            <input type="hidden" name="name" value="Smart TV">
            <input type="hidden" name="price" value="30000">

            Quantity:
            <input class="qty" type="number" name="quantity" value="1" min="1">

            <button class="btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
			</form>
			</div>
			 <!-- Product 3 -->
    <div class="card">
        <form method="post" action="dellete.php">
            <img src="sneak.jpg" alt="Sneakers">
            <div class="product-name">Sneakers</div>
            <div class="price">₹3,000</div>

            <input type="hidden" name="name" value="Sneakers">
            <input type="hidden" name="price" value="3000">

            Quantity:
            <input class="qty" type="number" name="quantity" value="1" min="1">

            <button class="btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
			</form>
			</div>
			<!-- Product 4 -->
    <div class="card">
        <form method="post" action="dellete.php">
            <img src="mobile.jpg" alt="Reno 11">
            <div class="product-name">Mobile Phone</div>
            <div class="price">₹30,000</div>

            <input type="hidden" name="name" value="Mobile Phone">
            <input type="hidden" name="price" value="30000">

            Quantity:
            <input class="qty" type="number" name="quantity" value="1" min="1">

            <button class="btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
			</form>
			</div>
			<!-- Product 5 -->
    <div class="card">
        <form method="post" action="dellete.php">
            <img src="hair clips.jpg" alt="Hair Clips">
            <div class="product-name">Hair Clips</div>
            <div class="price">₹300</div>

            <input type="hidden" name="name" value="Hair Clips">
            <input type="hidden" name="price" value="300">

            Quantity:
            <input class="qty" type="number" name="quantity" value="1" min="1">

            <button class="btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
			</form>
			</div>
			<!-- Product 6 -->
    <div class="card">
        <form method="post" action="dellete.php">
            <img src="Men shirts.jpg" alt="Shirt">
            <div class="product-name">Shirt</div>
            <div class="price">₹1000</div>

            <input type="hidden" name="name" value="Shirt">
            <input type="hidden" name="price" value="1000">

            Quantity:
            <input class="qty" type="number" name="quantity" value="1" min="1">

            <button class="btn" type="submit" name="add_to_cart">
                Add to Cart
            </button>
			</form>
			</div>
        </form>
    </div>

</div>

</body>
</html>