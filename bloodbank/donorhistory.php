
<html>
<head><link rel="stylesheet" href="dashboard.css">
</head>
<body><form action="dashboardprocess.php" method="POST">

<div class="donor-dashboard">
  <h1>Donation History</h1>
  <div class="dashboard-content">
  
    <div class="donation-history">
      
      <table>
        <tr>
           
         
           <th>Donor Name</th>
          <th>Donation Date</th>
          
          <th>Group Name</th>
          <th>Quantity</th>
          
           <th>Test Result </th>
        </tr>
      <?php


include 'db_connect.php';
session_start();

$donorId=$_SESSION['donorId'];

$queryDonors = "SELECT d.donation_id,d.donor_id,dr.name,d.date,d.group_id,d.quantity,d.test_result_id,(select group_name from blood_group b where group_id=d.group_id) as group_name,(select test_result from test t where t.test_id=d.test_result_id ) as test_result
FROM donation d inner join donor dr on d.donor_id=dr.donor_id where d.donor_id = $donorId";


$donorQueryResult = mysqli_query($conn,$queryDonors);

if(mysqli_num_rows($donorQueryResult)>0)
{

   while($row=mysqli_fetch_assoc($donorQueryResult)){
    $donationId = $row['donation_id'];
   $donorId = $row['donor_id'];
   $dod = $row['date'];
   $group_id = $row['group_id'];
   $group_name = $row['group_name'];
   $quantity = $row['quantity'];
   $test_result_id = $row['test_result_id'];
   $name=$row['name'];
   $test_result= $row['test_result'];
   echo "<tr><th>".$name."</th><th>".$dod."</th><th>".$group_name."</th><th>".$quantity."</th><th>".$test_result."</th></tr>";
   }
  
}




      ?>
      </table>
    </div>
  </div>
</div>

</body>
</html>

