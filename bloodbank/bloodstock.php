<?php
include 'header.php';
?>
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body><form action="dashboardprocess.php" method="POST">

<div class="donor-dashboard">
  <h1>Blood Stock</h1>
  <div class="dashboard-content">
  
    <div class="donation-history">
      
      <table>
        <tr>
           <th>Group Id</th>
           <th>Group Name</th>
           
          <th>Blood Type ID</th>
           <th>Component Name</th>
          <th>Quantity</th>
          
        </tr>
      <?php


include 'db_connect.php';
$queryBlood ="SELECT bi.group_id,bg.group_name,bi.blood_type_id,bt.blood_component,SUM(quantity) as quantity FROM `blood_inventory` bi
inner join blood_type_details bt on bi.blood_type_id = bt.blood_type_id inner join blood_group bg on bg.group_id = bi.group_id
group by group_id,bt.blood_type_id;";
$bloodQueryResult = mysqli_query($conn,$queryBlood);

if(mysqli_num_rows($bloodQueryResult)>0)
{

   while($row=mysqli_fetch_assoc($bloodQueryResult)){
    $groupId = $row['group_id'];
   $blood_typeId= $row['blood_type_id'];
   $bloodcomponent= $row['blood_component'];
   $quantity = $row['quantity'];
      $groupname = $row['group_name'];

   
   echo "<tr><th>".$groupId."</th><th>".$groupname."</th><th>".$blood_typeId."</th><th>".$bloodcomponent."</th><th>".$quantity."</th>";
   }
  
}
    ?>



  
      </table>
    </div>
  </div>
</div>

</body>
</html>

