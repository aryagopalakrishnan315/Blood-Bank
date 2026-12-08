
		
 <?php
	

include 'db_connect.php';

$plasma=$_GET['plasma'];
$RBC=$_GET['RBC'];
$platelets=$_GET['platelets'];
$wbc=$_GET['wbc'];
$wholeblood=$_GET['wholeblood'];
$date=$_GET['date'];
$groupid=$_GET['groupid'];
$donorId=$_GET['donorId'];

function insertBloodInventory($bloodtype,$quantity){
global $date;
global $groupid;
global $conn;

$expiry_date = new DateTime($date);
$expiry_date->modify('+30 days');
$expiry_date_m = $expiry_date->format('Y-m-d');

$sql="INSERT INTO blood_inventory(group_id,blood_type_id,quantity,recieved_date,expiry_date)VALUES($groupid,$bloodtype,$quantity,'$date','$expiry_date_m')";

$db=mysqli_query($conn,$sql);
if(!$db){
     echo "Error occured !".$conn->error."".$sql ;   

}
}

if($wholeblood != 0){
insertBloodInventory(5,$wholeblood);
}
if($plasma != 0){
insertBloodInventory(1,$plasma);
}
if($RBC != 0){
insertBloodInventory(2,$RBC);
}
if($platelets != 0){
insertBloodInventory(4,$platelets);
}
if($wbc != 0){
insertBloodInventory(3,$wbc);
}

header("Location: donation_history.php?donorId=".urlencode($donorId));



mysqli_close($conn);


        
		


?>