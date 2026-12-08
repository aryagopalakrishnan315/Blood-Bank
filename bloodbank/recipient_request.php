<?php
include 'header.php';
?>
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="">
  <h1>Blood Requests</h1>
  <div class="dashboard-content">
    <div class="recipient-dashboard">
      <table>
        <tr>
          <th>Recipient Request Id</th>                                
          <th>Recipient Id</th>
          <th>Recipient Name</th>
         <th>Date</th>
          <th>Date Needed</th>
          <th>Group Id</th>
          <th>Group Name</th>
          <th>Blood Type Id</th>
           <th>Blood Type Name</th>
           <th>Quantity</th>
          <th>Approved yn</th>
          <th>Actions</th>
          <th>Add Transaction</th>
          <th>Transaction History</th>
        </tr>
<?php
include 'db_connect.php';

if(isset($_GET['reci_request_id']))
{
   $reci_requestId = $_GET['reci_request_id'];
   $sql = "UPDATE recipient_request set approved_yn='y' WHERE reci_request_id = $reci_requestId";
   
   if ($conn->query($sql) === TRUE) {
   
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


}

$queryRecipient = "SELECT d.reci_request_id,d.recipient_id,r.name,d.date,d.date_needed,d.group_id,d.blood_type_id,d.approved_yn,d.quantity, (select group_name from blood_group where group_id = d.group_id) as group_name,(select blood_component from blood_type_details where blood_type_id = d.blood_type_id) as blood_type_name FROM recipient_request d inner join recipient r on d.recipient_id=r.recipient_id";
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
         $quantity = $row['quantity'];    
      echo "<tr><th>".$reci_request_id."</th><th>".$recipient_id."</th><th>".$name."</th><th>".$date."</th><th>".$date_needed."</th><th>".$group_id."</th><th>".$group_name."</th><th>".$blood_type_id."</th><th>".$blood_type_name."</th><th>".$quantity."</th><th>".$Approved_yn."</th>
      <th>
      <form action = adminmenu.php>
      <input type=hidden name=reci_request_id value=$reci_request_id>
      <input type=hidden name=page value=recipient_request>

      <button type=submit>Approve</button>
      </form>

      </th>
    
<th><a href=\"add_transaction.php?recipient_id=$recipient_id&reci_request_id=$reci_request_id&group_id=$group_id&blood_type_id=$blood_type_id\">Add Transaction</a></th>
   <th><a href=\"transaction_history.php?recipient_id=$recipient_id\">Transaction History</a></th>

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

