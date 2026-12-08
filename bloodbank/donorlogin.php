<!DOCTYPE html>
<html>
<head>
  <title>Donor Login</title>
  <link rel="stylesheet" href="ex.css">
  <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
<div class="container">
  <h1>Donor Login</h1>
  <form action="donorlogin_process.php" method="POST">
    <br>
    <label for="Email">
      <i class="bx bx-envelope"></i>
      <input type="email" id="email" name="email" placeholder="email">
    </label>
    <br>
    <label for="password">
      <i class="bx bx-lock-alt"></i>
      <input type="password" id="password" name="password" placeholder="Password">
    </label>
    <label><input type="checkbox">Save password</label><br> 
    <div class="link">
    <a href="forgotpwd.php">Forgot Password?</a></div><br><br>
    <input type="submit" value="Login">
    <p>Don't have an account? <a href="donorreg.php">Register here</a></p>
  </form>

    <?php
if(isset($_GET['usr']))
  {

        echo '<font color="black" font face="verdana" size="3">Incorrect username...</font>';
      echo '<br><br>';
  }
  if(isset($_GET['p']))
  {

        echo '<font color="black" font face="verdana" size="3">Incorrect password...</font>';
      echo '<br><br>';
  }
  
  
?>
  </div>
</body>
</html>