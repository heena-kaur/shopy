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
    $user = $_POST["user"];
  $pass = $_POST["pass"];
  //$email = $_POST["email"];

    // --- 3. query to match username $ password
    $sql = "SELECT * from users WHERE username= '$user' AND password= '$pass'";
	$result = mysqli_query($conn, $sql);
			
	

    if (mysqli_num_rows($result)>0) 
	{
        header("Location:logi.php");
		exit();
    } 
	else 
	{
        echo "<p style='color:red;'>Invalid username or password!</p>";
    }
}
?>
