<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Signup Form</title>

<style>
body {
  font-family: Arial, sans-serif;
  background: #f0f0f0;
  padding: 40px;
}

form {
  width: 350px;
  margin: auto;
  background:pink;
  padding: 20px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

input[type=text], input[type=password] {
  width: 100%;
  padding: 10px;
  margin: 8px 0 16px 0;
  border: 1px solid #ccc;
  border-radius: 5px;
}

button {
  padding: 10px;
  border: 8px;
  cursor: pointer;
  border-radius: 5px;
}

.cancelbtn {
  width: 48%;
  background: black;
  color: white;
}

.signupbtn {
  width: 48%;
  background: black;
  color: white;
}

.clearfix {
  display: flex;
  justify-content: space-between;
}

h1 {
  text-align: center;
}

p {
  text-align: center;
}
</style>
</head>
<body>


<form action="shop1.php" method= "post">

  
    <h1>Sign Up</h1>
    <p>Please fill in this form to create an account.</p>
    <hr>
	<div class ="container">
  <label for="id"><b>id</b></label>
    <input type="text" placeholder="Enter id" name="id" required>
 <label for="user"><b>username</b></label>
    <input type="text" placeholder="Enter username" name="user" required>

    <label for="pass"><b>password</b></label>
    <input type="text" placeholder="Enter password" name="pass">
	<button type="submit" class="signupbtn">Sign Up</button>
	
	<button type="submit" class="shop">Shop</button>
   
   <p>By creating an account you agree to our <a href="#" style="color:dodgerblue">Terms & Privacy</a>.</p>

    <div class="clearfix" style="background-color:pink>
     
    </div>
	</div>
 
</form>
</body>