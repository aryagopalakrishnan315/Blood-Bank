
<html>
<head><title>Players</title>
</head>
<body><form>
  
  
  <h1>Players</h1>
    
      <table>
        <tr>
          <th>User Id</th>
          <th> Name</th>
          <th>Email</th>
          <th>Phone</th>
        
        </tr>
      <?php


include 'dbconnect.php';

$queryPlayers = "SELECT user_id,name,e_mail,ph_no from player";

$playerQueryResult = mysqli_query($conn,$queryPlayers);

if(mysqli_num_rows($playerQueryResult)>0)
{

   while($row=mysqli_fetch_assoc($playerQueryResult)){

  
   $user_id = $row['user_id'];

   $name = $row['name'];
    $email = $row['e_mail'];
   $phno = $row['ph_no'];
   
   echo "<tr><th>".$user_id."</th><th>".$name."</th><th>".$email."</th><th>".$phno."</th>
   </tr>";
   }
  
?>




      
      </table>

</form>
</body>
</html>

