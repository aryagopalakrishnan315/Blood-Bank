 <!DOCTYPE html>
<html>
<head>
	<title>Forgot Password</title>
	<link rel="stylesheet" type="text/css" href="forgotpwd.css">
</head>
<body>
	<div class="container">
		<h2>Forgot Password</h2>
		<form action="changepwd.php" method="POST">
			<label>Select User Type:<span>*</span></label>
			<select name="user_type">
				<option value="donor">Donor</option>
				<option value="recipient">Recipient</option>
			</select><br><br>
			<label>Username or Email:<span>*</span></label>
			<input type="text" name="username_or_email"><br><br>
			<input type="submit" value="Submit">
		</form>
	</div>
</body>
</html>
