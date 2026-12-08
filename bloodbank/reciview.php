
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="donor-dashboard">
  <h1>Recipient Requests</h1>
  <div class="dashboard-content">
    <div class="recipient-dashboard">
      <table>
        <tr>
                                         
          
          <th>Recipient Name</th>
         <th>Date</th>
          <th>Date Needed</th>
          
          <th>Group Name</th>
          
           <th>Blood Type Name</th>
          <th>Status</th>
          
        </tr>
<?php
include 'db_connect.php';
session_start();
$RECIPIENTId=$_SESSION['RECIPIENTId'];

$queryRecipient = "SELECT d.reci_request_id,d.recipient_id,r.name,d.date,d.date_needed,d.group_id,d.blood_type_id,d.approved_yn,(select group_name from blood_group where group_id = d.group_id) as group_name,(select blood_component from blood_type_details where blood_type_id = d.blood_type_id) as blood_type_name FROM recipient_request d inner join recipient r on d.recipient_id=r.recipient_id where r.recipient_id=$RECIPIENTId";
$ReciQueryResult = mysqli_query($conn,$queryRecipient);
if(mysqli_num_rows($ReciQueryResult)>0)
{
   while($row=mysqli_fetch_assoc($ReciQueryResult)){
      $recipient_id = $row['recipient_id'];
      $reci_request_id = $row['reci_request_id'];
      $date = $row['date'];
      $date_needed=$row['date_needed'];
      $group_id=$row['group_id'];
      $blood_type_id=$row['blood_type_id'];
      $Approved_yn = $row['approved_yn'];
       $name = $row['name'];  
        $group_name = $row['group_name'];   
         $blood_type_name = $row['blood_type_name'];    
      echo "<tr><th>".$name."</th><th>".$date."</th><th>".$date_needed."</th><th>".$group_name."</th><th>".$blood_type_name."</th><th>".$Approved_yn."</th>
      

      </th>
    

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

