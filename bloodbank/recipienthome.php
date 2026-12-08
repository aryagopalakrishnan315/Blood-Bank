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
    <a href="reciview.php">view status<i class='bx bxs-user'></a></i>
    <a href="recitransaction.php">view transaction<i class='bx bxs-user'></a></i>
    <a href="home.php">logout<i class='bx bxs-user'></a></i>
  </nav>
</header>
<body>
  <div class="container">
   <h2>BLOOD REQUEST</h2>
  <form>
      <label for="date">Required Date</label>
  
      <input type="date" id="date" name="date"><br><br>
      <label for="bloodGroup">Required Blood Group</label>
      <select id="bloodGroup" name="bloodGroup">
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
      </select><br><br>
        <label for="blood_type">Required Blood Type</label>
        <select id="blood_type" name="blood_type">
        <option value="Plasma">Plasma</option>
        <option value="RBC">RBC</option>
        <option value="WBC">WBC</option>
        <option value="Platelets">Platelets</option>
       <option value="Wholeblood">Wholeblood</option>

      </select><br><br>
          
    <label>Quantity</label>
  
      <input type="number" id="quantity" name="quantity"><br>
       
       
       <button type="submit">Request to admin</button> 
     </form>
</div>

</body><html>
<?php


if(isset($_GET['date']))
{
       
include 'db_connect.php';

$bloodgroup=$_GET['bloodGroup'];
$bloodtype=$_GET['blood_type'];
$date = $_GET['date'];
$quantity=$_GET['quantity'];
$currentDate=date('Y-m-d');
$RECIPIENTId=$_SESSION['RECIPIENTId'];
$queryBloodGroup = "SELECT group_id from blood_group where group_name='$bloodgroup'";

$bgQueryResult = mysqli_query($conn,$queryBloodGroup);

if(mysqli_num_rows($bgQueryResult)>0)
{

   $row=mysqli_fetch_assoc($bgQueryResult);
   $bloodGroupId = $row['group_id'];
$querybloodtype = "SELECT blood_type_id from blood_type_details where blood_component='$bloodtype'";

$btQueryResult = mysqli_query($conn,$querybloodtype);

if(mysqli_num_rows($btQueryResult)>0)
{
   $row=mysqli_fetch_assoc($btQueryResult);
   $bloodtypeId = $row['blood_type_id'];
    
$sql="INSERT INTO recipient_request (recipient_id,date,date_needed,group_id,blood_type_id,approved_yn,quantity) VALUES($RECIPIENTId,'$currentDate','$date',$bloodGroupId,$bloodtypeId,'n',$quantity)";

$db=mysqli_query($conn,$sql);
if(!$db){
     echo "Error occured ".mysqli_error($conn);   

}else{
     echo "Request Sent Successfully - Please Visit the Centre on that Day";  
}

mysqli_close($conn);

 }
  }
  }   

?>