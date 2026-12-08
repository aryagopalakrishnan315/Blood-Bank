<!DOCTYPE html>
<html>
<head>
	<title>Admin Login</title>
	<link rel="stylesheet" href="style.css">
</head>
 
<body>
	<div class="login-container">
	 
		<h1>BLOOD CONNECT</h1>
		<h2>Welcome ADMIN</h2>
		<form action="adminprocess.php" method="POST">
			 <label for="login id">Login ID<span>*</span></label>
			 <input type="number" id="login id" name="login_id" placeholder="Enter LoginID...">			
			 <label for="password">Password<span>*</span></label>
			 <input type="password" id="password" name="password" placeholder="Enter Password...">
			 <br>
			 <button type="submit">Login</button>
		</form>
		<?php
if(isset($_GET['usr']))
	{

        echo '<font color="black" font face="arial" size="3">Incorrect Login ID...</font>';
			echo '<br><br>';
	}
	if(isset($_GET['p']))
	{

        echo '<font color="black" font face="arial" size="3">Incorrect password...</font>';
			echo '<br><br>';
	}
  
	
?>
	</div>
</body>
</html>