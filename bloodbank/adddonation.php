<html>
<head>
	<title>Donation Form</title>
	<link rel="stylesheet" href="style.css">
</head>
 
<body>
	<div class="login-container">
		<h1> Donation Form for Donor :  <?php echo $_GET['donor_id'];?></h1>
		
		<form>
			 <label for="date">DONATION DATE</label>
			 <input type="date" id="date" name="date">			
			 <label for="quantity">QUANTITY (In Mililitre)</label>
			 <input type="number" id="quantity" name="quantity">
			 <input type="hidden" name="donor_id" value=<?php echo $_GET['donor_id']; ?>>
			 <input type="hidden" name="group_id" value=<?php echo $_GET['group_id']; ?>>

			 <br><br>
			 <button type="submit">SUBMIT</button>
		</form></div></body></html>

 <?php
	
if(isset($_GET['date']))
{
include 'db_connect.php';
include 'query_request_test_id.php';

$Donationdate=$_GET['date'];
$Quantity=$_GET['quantity'];

$donorId=$_GET['donor_id'];
$groupid=$_GET['group_id'];

    		

$sql="INSERT INTO donation(donor_id,date,quantity,group_id,test_result_id,request_id)VALUES($donorId,'$Donationdate',$Quantity,$groupid,$testId,$requestId)";

$db=mysqli_query($conn,$sql);
if(!$db){
     echo "Error occured !".mysqli_error($conn);   

}else{
       header("Location: addbloodinv.php?groupId=".urlencode($groupid)."&date=".urlencode($Donationdate)."&quantity=".urlencode($Quantity)."&donorId=".urlencode($donorId));
}

mysqli_close($conn);


        
	}		


?>