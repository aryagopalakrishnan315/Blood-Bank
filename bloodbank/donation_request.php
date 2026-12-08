<?php
include 'header.php';
?>
<html>
<head>
<style>.donor-dashboard {
  width: 900px;
  margin: 50px auto;
  padding: 20px;
  border: 1px blue;
  border-radius: 5px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 1.0);
  background-color:whitesmoke;
  
}

.dashboard-content {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
}

.donor-info {
  width: 40%;
}

.donation-history {
  width: 60%;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  border: 1px solid #ccc;
  padding: 10px;
}

th {
  background-color: lightsalmon;
}
button{
  background-color: pink;
}

</style></head>
<body>

<div class="donor-dashboard">
  <h1>Donation Requests</h1>
  <div class="dashboard-content">
  
    <div class="donation-request">
      <table>
        <tr>
          <th>Request Id</th>                                
          <th>Donor Id</th>
          <th>Donor Name</th>
`         <th>Date</th>
          <th>Approved yn</th>
        
          <th>Blood Test Report History</th>
<th>Actions</th>
        </tr>
<?php



include 'db_connect.php';

if(isset($_GET['request_id']))
{
   $requestId = $_GET['request_id'];
   $sql = "UPDATE donation_request set approved_yn='y' WHERE request_id = $requestId";
   
   if ($conn->query($sql) === TRUE) {
   
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


}


$queryDonors = "SELECT dr.request_id,dr.donor_id,dr.date,dr.approved_yn ,d.name FROM `donation_request` dr inner join `donor` d on dr.donor_id=d.donor_id ";
$donorQueryResult = mysqli_query($conn,$queryDonors);
if(mysqli_num_rows($donorQueryResult)>0)
{
   while($row=mysqli_fetch_assoc($donorQueryResult)){
      $donor_id = $row['donor_id'];
      $request_id = $row['request_id'];
      $date = $row['date'];
      $Approved_yn = $row['approved_yn'];   
      $name=$row['name']; 
      echo "<tr><th>".$request_id."</th><th>".$donor_id."</th><th>".$name."</th><th>".$date."</th><th>".$Approved_yn."</th>
<th><a href=\"test_history.php?donorId=$donor_id\">Blood Test Report </a></th>
 <th>
      <form action=adminmenu.php>
      <input type=hidden name=request_id value=$request_id>
      <input type=hidden name=page value=donation_request>
      <button type=submit>Approve</button>
      </form>

      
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

