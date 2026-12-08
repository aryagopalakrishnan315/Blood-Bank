<?php
session_start();
?>

<html>
<head>
  <style>
  header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: lightcoral;
  color: #fff;
  padding: 20px;
}

.container {
  width: 300px;
  margin: 50px auto;
  padding: 20px;
  backdrop-filter: blur(9px);
  border: 1px solid #ddd;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}
.logo{
  width: 75px;
  height: 75px;
}
.logo img{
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
nav a:hover
{
  color: saddlebrown;
}
nav a:active{
  color: white;
}
button {
  width: 50%;
  height: 40px;
  background-color: #ff3737;
  color: #fff;
  padding: 10px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  margin-left: 70px;
}
button:hover {
  background-color: green;
}
</style>
</head>
<header>
	<div class="logo">
		<img src="logoorg.jpg" alt="Blood bank logo">
     
	</div><h2> WELCOME!!!! <?php echo $_SESSION['name']; ?></h2>
 

  <nav>
    
    <a href="home.php">logout<i class='bx bxs-user'></a></i>
        <a href="donorview.php">view status<i class='bx bxs-user'></a></i>
         <a href="donorhistory.php">view history<i class='bx bxs-user'></a></i>

  </nav>
</header>
<body>
  <div class="container">
   <h2>DO YOU WANT TO DONATE</h2>
  <label for="date">date of donation</label>
  <form>
        <input type="date" id="date" name="date">
      <br><br>
       
       <button type="submit">Request to admin</button> 
     </form>
</div>

</body><html>
<?php

if(isset($_GET['date']))
{
include 'db_connect.php';
$DATE=$_GET['date'];


$donorId=$_SESSION['donorId'];


    
$sql="INSERT INTO donation_request(donor_id,date,approved_yn) VALUES($donorId,'$DATE','n')";

$db=mysqli_query($conn,$sql);
if(!$db){
     echo "Error occured !";   

}else{
     echo "Request Sent Successfully - Please Visit the Centre on that Day";  
}

mysqli_close($conn);


        
  }   

?>