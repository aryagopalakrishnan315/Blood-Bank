<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: lightcoral;
      color: #fff;
      padding: 20px;
    }
    .logo {
      width: 75px;
      height: 75px;
    }
    .logo img {
      width: 100%;
      height: 100%;
      background-clip: padding-box;
    }
    nav {
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 20px 0;
    }
    nav a {
      text-decoration: none;
      color: black;
      padding-right: 50px;
      font-family: serif;
      font-weight: bold;
    }
    nav a:hover {
      color: saddlebrown;
    }
    nav a:active {
      color: white;
    }
    select {
      padding: 5px;
      font-family: serif;
      font-weight: bold;
      color: black;
    }
  </style>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
<header>
  <div class="logo">
    <img src="logoorg.jpg" alt="Blood bank logo">
  </div>  
  <nav>
    <a href="home.php">Home</a>
    <a href="1.php">How To Donate?</a>
    <a href="2.php">Benefits Of Donation</a>
    <a href="3.php">Who Can Donate Blood?</a>
    <a href="recipientlogin.php">Request Blood</a>
    <a href="4.php">About Us</a>
    <select id="loginSelect" onchange="handleSelectChange()">
      <option value="">Login as...</option>
      
      <option value="donorlogin.php">Donor</option>
      <option value="recipientlogin.php">Recipient</option>
    </select>
  </nav>
</header>
<script>
  function handleSelectChange() {
    const select = document.getElementById('loginSelect');
    const selectedValue = select.value;
    if (selectedValue) {
      window.location.href = selectedValue;
    }
  }
</script>

</body>
</html>
