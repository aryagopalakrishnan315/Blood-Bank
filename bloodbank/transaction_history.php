<?php
include 'header.php';
?>
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="donor-dashboard">
  <h1>Transcation History</h1>
  <div class="dashboard-content">
    <div class="recipient-dashboard">
      <table>
        <tr>
          <th>Recipient Request Id</th>                                
          <th>Recipient Id</th>
          <th>Recipient Name</th>
         <th>Date</th>
          
          <th>Group Id</th>
          <th>Group Name</th>
          <th>Blood Type Id</th>
           <th>Blood Type Name</th>
           <th>Quantity</th>
          
        </tr>
<?php
$recipient_id=$_GET['recipient_id'];
include 'db_connect.php';


$querytransaction = "SELECT t.reci_request_id,t.recipient_id,r.name,t.date,t.group_id,t.blood_type_id,t.quantity, (select group_name from blood_group where group_id = t.group_id) as group_name,(select blood_component from blood_type_details where blood_type_id = t.blood_type_id) as blood_type_name FROM transaction t inner join recipient r on t.recipient_id=r.recipient_id where r.recipient_id=$recipient_id";
$ReciQueryResult = mysqli_query($conn,$querytransaction);
if(mysqli_num_rows($ReciQueryResult)>0)
{
   while($row=mysqli_fetch_assoc($ReciQueryResult)){
      $recipient_id = $row['recipient_id'];
      $reci_request_id = $row['reci_request_id'];
      $date = $row['date'];
      
      $group_id=$row['group_id'];
      $blood_type_id=$row['blood_type_id'];
    
       $name = $row['name'];  
        $group_name = $row['group_name'];   
         $blood_type_name = $row['blood_type_name']; 
         $quantity = $row['quantity'];    
      echo "<tr><th>".$reci_request_id."</th><th>".$recipient_id."</th><th>".$name."</th><th>".$date."</th><th>".$group_id."</th><th>".$group_name."</th><th>".$blood_type_id."</th><th>".$blood_type_name."</th><th>".$quantity."</th>
      

      </tr>";
   }  
}
?>
      </table>
    </div>
  </div>
</div>

</body>
</html>

