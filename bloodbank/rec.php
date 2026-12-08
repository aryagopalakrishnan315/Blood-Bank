
<?php
include 'home1.php';
?>
<!DOCTYPE html>
<html>
<head>
   <title>Recipient Login</title>
  <link rel="stylesheet" href="ex1.css">
  <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>
<div class="container">
  <h1>Recipient Login</h1>
  <form>
    <br>
    <label for="Email">
      <input type="text" id="username" name="username" placeholder="enter EmailID">
    </label>
    <br>
    <label for="password">
      <input type="password" id="password" name="password" placeholder="Enter Password">
    </label>
    <label class="save"><input type="checkbox">Save password</label><br> 
    <div class="link">
    <a href="forgotpwd.html">Forgot Password?</a></div><br><br>
    <input type="submit" value="Login">
    <p>Don't have an account? <a href="">Register here</a></p>
  </form>

    <?php
if(isset($_GET['usr']))
  {

        echo '<font color="red" font face="verdana" size="2">Incorrect username...</font>';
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