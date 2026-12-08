<?php
  include 'home1.php';
?>
<!DOCTYPE html>
<html>
<head>
   <style>
    .container {
  width: 300px;
  margin: 50px auto;
  padding: 20px;
  border: 1px solid #ccc;
  border-radius: 5px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  background-color:whitesmoke;
}
h1{
  text-align: center;
  font-family: monospace;
  color: #ff0033;
  padding:10px;
}
label {
  display: block;
  margin-bottom: 10px;
  margin-left: 20px;
  font-style: italic;
  font-weight: bold;
  color:chocolate;
}
input[type="email"], input[type="password"] {
  width: 80%;
  height: 20px;
  margin-bottom: 20px;
  padding: 10px 30px;
  border: 1px solid #ccc;
  border-radius: 5px;
  color: black;
}
input[type="submit"] {
  width: 100%;
  height: 40px;
  background-color: #4CAF50;
  color: #fff;
  padding: 10px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
input[type="submit"]:hover {
  background-color: #3e8e41;
}
.save , .link{
  text-align: center;
}
p {
  color:firebrick;
  text-align: center;
  margin-top: 20px;
}
a {
  color: black;
  text-decoration: none;
}
a:hover {
  color: rebeccapurple;
}
  </style>
  <title>Recipient Login</title>
  <link rel="stylesheet" href="#">
  <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
<div class="container">
  <h1>Recipient Login</h1>
  <form action="recipientlogin_process.php" method="POST">
    <br>
    <label for="Email">
      <input type="email" id="email" name="email" placeholder="enter EmailID">
    </label>
    <br>
    <label for="password">
      <input type="password" id="password" name="password" placeholder="Enter Password">
    </label>
    <label class="save"><input type="checkbox">Save password</label><br> 
    <div class="link">
    <a href="forgotpwd.php">Forgot Password?</a></div><br><br>
    <input type="submit" value="Login">
    <p>Don't have an account? <a href="recipientreg.php">Register here</a></p>
  </form>
     <?php
if(isset($_GET['usr']))
  {

        echo '<font color="red" font face="verdana" size="2">Incorrect Login ID...</font>';
      echo '<br><br>';
  }
  if(isset($_GET['p']))
  {

        echo '<font color="red" font face="verdana" size="2">Incorrect password...</font>';
      echo '<br><br>';
  }
  
  
?>
</div>
</body>
</html>