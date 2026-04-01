

<!DOCTYPE html>
<html lang="en">
<head>
   

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopEase | E-Commerce</title>
 <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

       

        /* HEADER */
        header {
            background: white;
            color: black;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
            letter-spacing: 1px;
        }

        nav a {
            color: black;
            text-decoration: none;
            margin-left: 20px;
            font-size: 16px;
        }

        nav a:hover {
            color: red;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
            }

            nav {
                margin-top: 10px;
            }
        }
    </style>
	
</head>

<?php if (!isset($_SESSION['user_id'])) { ?>
    <a href="logi.php">LOGIN TEST</a>
        <a <button type="button">Login</button>
    </a>
<?php } else { ?>
    <a href="logout.php">
        <button type="button">Logout</button>
    </a>
<?php } ?>
<body>

<!-- HEADER -->
<header>
    <h1>ShopEase</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About</a>
        <a href="dellete.php">Cart 🛒</a>
		<a href="logi.php">login</a>
		<a href="signup.php">signup</a>
    </nav>
</header>

</body>
</html>