<?php
$servername = "localhost";
$username = "root";
$password = "";
$db   = "heenna";

$conn = mysqli_connect($servername, $username, $password, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
	$id =$_POST["id"];
	$email =$_POST["email"];
	$pass =$_POST["pass"];
	
	
	
	
	
	$sql = "INSERT INTO users (id, email, password)
	VALUES('$id', '$email', '$pass')";
	
	echo "you are registered";
	echo $id, $email, $password;
	
	if(mysqli_query($conn, $sql))
	{
		echo "<p style='color:green;'>login successful!</p>";
	}
	else
	{
		echo "<p style='color:red;'Error: ". mysqli_error($conn). "</p>";
	}
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

<h2>Login Page</h2>

<!-- Display an error message if login fails -->
<?php if (isset($error)) { ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php } ?>

<!-- Login Form -->
<form method="POST" action="login.php">
   <input type="id" name="id" placeholder="id" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="pass" placeholder="Password" required><br><br>
	 
	 <div class="clearfix">
	 <a href="shop2.php"><button type="button" class="shopbtn">login</button></a>
	 </div>
   
</form>

</body>
</html>