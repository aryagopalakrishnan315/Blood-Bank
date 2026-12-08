<!DOCTYPE html>
<html>
<head>
  <title>Blood Bank Management System</title>
  <link rel="stylesheet" href="s.css">
</head>
<body>
  <div class="container">
    <h1>Recipient Registration</h1>
    <form action="recipient_add.php" method="POST">
      <label for="name">Name:<span>*</span></label>
      <input type="text" id="name" name="name"><br>
      <label for="age">Age:</label>
      <input type="text" id="age" name="age"><br>
      <label for="email">Email:<span>*</span></label>
      <input type="email" id="email" name="email"><br>
      <label for="gender">Gender:</label>
      <input type="radio" name="gender" value="male">Male
      <input type="radio" name="gender" value="female">Female
      <input type="radio" name="gender" value="others">Others<br>
      <label for="bloodGroup">Blood Group:</label>
      <select id="bloodGroup" name="bloodGroup">
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
      </select><br>
      <label for="contactNumber">Contact Number:</label>
      <input type="tel" id="contactNumber" name="contactNumber"><br>
      <label for="housename">House Name:</label>
      <textarea rows="2" cols="30" name="housename"></textarea><br>
      <label for="pincode">Pin code:</label>
      <input type="text" id="pincode" name="pincode"><br>
      <label for="location">Location:</label>
      <input type="text" id="location" name="location"><br>
      <label for="district">District:</label>
      <select id="district" name="district">
        <option value="Kasargod">Kasargod</option>
        <option value="Kannur">Kannur</option>
        <option value="Wayanad">Wayanad</option>
        <option value="Kozhikode">Kozhikode</option>
        <option value="Malappuram">Malappuram</option>
        <option value="Palakkad">Palakkad</option>
        <option value="Thrissur">Thrissur</option>
        <option value="Ernakulam" selected>Ernakulam</option>
        <option value="Idukki">Idukki</option>
        <option value="Kottayam">Kottayam</option>
        <option value="Alappuzha">Alappuzha</option>
        <option value="Pathanamthitta">Pathanamthitta</option>
        <option value="Kollam">Kollam</option>
        <option value="Thiruvananthapuram">Thiruvananthapuram</option>
      </select><br>
      <label for="password">Password:<span>*</span></label>
      <input type="password" id="password" name="password"><br>
      <input type="submit" value="Register">
    </form>
  </div>
</body>
</html>
