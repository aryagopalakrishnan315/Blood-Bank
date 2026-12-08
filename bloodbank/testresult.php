<html>
<head>
	<title>TEST RESULT</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<div class="login-container">
		<h1> Add Blood Test for Donor : <?php echo $_GET['donorId'];?></h1>
		
		<form>
			 <label for="testdate">TEST DATE</label>
			 <input type="date" id="testdate" name="testdate">			
			 <label for="test_result">TEST RESULT</label>
			 <input type="enum" id="test_result" name="test_result">
			 <label for="issue_found">ISSUE FOUND</label>
			  <input type="issue_found" id="issue_found" name="issue_found">
			  <input type="hidden" name="donorId" value=<?php echo $_GET['donorId']; ?>>
			 <br><br>
			 <button type="submit">SUBMIT</button>
		</form></div></body></html>

  <?php

if(isset($_GET['test_result']))
{
include 'db_connect.php';
$TEST_DATE=$_GET['testdate'];
$TEST_RESULT=$_GET['test_result'];
$ISSUE_FOUND=$_GET['issue_found'];
$donorId=$_GET['donorId'];

    
$sql="INSERT INTO test(donor_id,test_date,test_result,issue_found) VALUES($donorId,'$TEST_DATE','$TEST_RESULT','$ISSUE_FOUND')";

$db=mysqli_query($conn,$sql);
if(!$db){
     echo "Error occured !";   

}else{
       header("Location: test_history.php?donorId=".urlencode($donorId));
}

mysqli_close($conn);


        
	}		

?>