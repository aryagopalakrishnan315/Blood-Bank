
<?php

include 'db_connect.php';
if(!$conn){
    die("Connection Failed :".mysqli_connect_error());
}

echo "Connected successfully</br>";
$Name=$_POST['name'];
$Gender=$_POST['gender'];
$Contact=$_POST['contactNumber'];
 $Age=$_POST['age'];
    $House_Name=$_POST['housename'];
    $District=$_POST['district'];
    $Pincode=$_POST['pincode'];
    $Location=$_POST['location'];
    $Password=$_POST['password'];
    $Email=$_POST['email'];
    $bloodGroup = $_POST['bloodGroup'];


$queryBloodGroup = "SELECT group_id from blood_group where group_name='$bloodGroup'";

$bgQueryResult = mysqli_query($conn,$queryBloodGroup);

if(mysqli_num_rows($bgQueryResult)>0)
{

   $row=mysqli_fetch_assoc($bgQueryResult);
   $bloodGroupId = $row['group_id'];
   

$sql="INSERT INTO recipient(name,gender,contact,age,house_name,district,pincode,password,email,group_id,location) VALUES('$Name','$Gender','$Contact',$Age,'$House_Name','$District','$Pincode','$Password','$Email','$bloodGroupId','$Location')";

$db=mysqli_query($conn,$sql);
if(!$db){
     echo "Error: ". mysqli_error($conn);   
     

}else{
 header("Location:recipientlogin.php");
}

mysqli_close($conn);
}




   
?>
