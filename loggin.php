<?php
// --- 1. CONNECT TO DATABASE ---
$servername = "localhost";
$username = "root";   // your DB username
$password = "";       // your DB password
$db   = "heenna";   // your database name

$conn = mysqli_connect($servername, $username, $password, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// --- 2. CHECK IF FORM SUBMITTED ---
if ($_SERVER["REQUEST_METHOD"] == "POST") 

{
	
	$id = $_POST["id"];
  $email = $_POST["email"];
  $pass = $_POST["pass"];

// --- 3. query to match email $ password
    $sql = "SELECT * from users WHERE email= '$email' AND password= '$pass'";
	$result = mysqli_query($conn, $sql);
			  if (mysqli_num_rows($result)>0) 
	{
        header("Location:shop1.php");
		exit();
    } 
	else 
	{
        echo "<p style='color:red;'>Invalid email or password!</p>";
    }
}  

?>
	

  
