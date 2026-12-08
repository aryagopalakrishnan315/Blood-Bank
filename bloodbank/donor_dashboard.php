<?php
include 'header.php';
?>
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body><form action="dashboardprocess.php" method="POST">

<div class="donor-dashboard">
  
  
  <h1>Donors </h1>
    <div class="donation-history">
      <table>
        <tr>
          <th>Donor ID</th>
          <th>Donor Name</th>
          <th>Email</th>
          <th>Blood Group</th>
          <th>Contact Number</th>
         <th>Add Donation Entry</th>
          <th>Donation History</th>
          <th>Add Blood Test Report</th>
          <th>Blood Test Report History</th>
        </tr>
      <?php


include 'db_connect.php';

$queryDonors = "SELECT d.donor_id,d.email,d.contact,d.name,b.group_name,b.group_id FROM donor d inner JOIN blood_group b on d.group_id = b.group_id";

$donorQueryResult = mysqli_query($conn,$queryDonors);

if(mysqli_num_rows($donorQueryResult)>0)
{

   while($row=mysqli_fetch_assoc($donorQueryResult)){

  
   $donorId = $row['donor_id'];
   $email = $row['email'];
   $name = $row['name'];
   $contact = $row['contact'];
   $groupName = $row['group_name'];
   $groupId=$row['group_id'];
   echo "<tr><th>".$donorId."</th><th>".$name."</th><th>".$email."</th><th>".$groupName."</th><th>".$contact."</th><th><a href=\"adddonation.php?donor_id=$donorId&group_id=$groupId\">Add Donation Entry</a></th>
<th><a href=\"donation_history.php?donorId=$donorId\">Donation History</a></th>
<th><a href=\"testresult.php?donorId=$donorId\">Add Blood Test Report</a></th>
<th><a href=\"test_history.php?donorId=$donorId\">Blood Test Report History</a></th>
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

