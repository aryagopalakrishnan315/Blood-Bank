<?php
include 'header.php';
?>
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body><form action="dashboardprocess.php" method="POST">

<div class="donor-dashboard">
  <h1>Recipients </h1>
  <div class="dashboard-content">
  
    <div class="donation-history">
      <table>
        <tr>
          <th>Recipient ID</th>
          <th>Recipient Name</th>
          <th>Email</th>
          <th>Group Id</th>
          <th>Blood Group</th>
          <th>Contact Number</th>
         
        </tr>
      <?php


include 'db_connect.php';

$queryRecipient = "SELECT r.recipient_id,r.email,r.contact,r.name,r.group_id ,(select group_name from blood_group where group_id = r.group_id) as group_name FROM recipient r ";

$recipientQueryResult = mysqli_query($conn,$queryRecipient);

if(mysqli_num_rows($recipientQueryResult)>0)
{
   while($row=mysqli_fetch_assoc($recipientQueryResult)){

    

     $recipientId = $row['recipient_id'];
   $email = $row['email'];
   $name = $row['name'];
   $contact = $row['contact'];
   $group_id = $row['group_id'];
   $groupName = $row['group_name'];
   echo "<tr><th>".$recipientId."</th><th>".$name."</th><th>".$email."</th><th>".$group_id."</th><th>".$groupName."</th><th>".$contact."</th>

   </tr>";
   }
  
}




      ?>
      </table>
    </div>
  </div>
</div>
</form>
</body>
</html>

