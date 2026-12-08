
<html><head>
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

.test-history {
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

</style></head>

<body>

<div class="donor-dashboard">
  <div class="dashboard-content">
  
    <div class="test_history">
      <h2>Test History</h2>
      <table>
        <tr>
          <th>Test ID</th>
          <th>Donor ID</th>
          <th>Test Date</th>
          <th>Test Result</th>
          <th>Issue Found</th>
          
        </tr>
      <?php

$donorId = $_GET['donorId'];
include 'db_connect.php';

$queryTest = "SELECT d.test_id,d.donor_id,
d.test_date,d.test_result,d.issue_found FROM test d where d.donor_id=$donorId";

$TestQueryResult = mysqli_query($conn,$queryTest);

if(mysqli_num_rows($TestQueryResult)>0)
{

   while($row=mysqli_fetch_assoc($TestQueryResult)){
   $testid = $row['test_id'];
   $donorId = $row['donor_id'];
  $TEST_DATE=$row['test_date']; 
   $TEST_RESULT=$row['test_result'];
$ISSUE_FOUND=$row['issue_found'];


   
   echo "<tr><th>".$testid."</th><th>".$donorId."</th><th>".$TEST_DATE."</th><th>".$TEST_RESULT."</th><th>".$ISSUE_FOUND."</th></tr>";
   }
  
}




      ?>
      </table>
    </div>
  </div>
</div>

</body>
</html>


 