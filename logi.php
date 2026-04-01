<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>login Form</title>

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

  
    <h1>create a account</h1>
   
	<div class="input-group">
  <label for="id"><b>id</b></label>
    <input type="text" placeholder="Enter id" name="id" required>
	</div>
	<div class="input-group">
 <label for="email"><b>email</b></label>
    <input type="text" placeholder="Enter email" name="email" required>
	</div>
	
<div class="input-group">
    <label for="pass"><b>password</b></label>
    <input type="text" placeholder="Enter password" name="pass">
</div>

   
   <button type="submit">login</button>
   
   
   
   <a href="shop1.php.php">
   <button> Back to signup</button></a>
   </form>
   
   
</body>
</html>