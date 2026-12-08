


<?php
   session_start();
   require('db_connect.php');
      if (!empty($_POST))
      {
            $email=$_POST['email'];
            $q="select * from donor where email='$email'";
            $res=mysqli_query($conn,$q)or die("wrong query");
            $row=mysqli_fetch_assoc($res);
            if(!empty($row))
            {
                if($_POST['password']!=$row['password'])
                {
                    header("Location:donorlogin.php?p=1");
                    
                }
            
                else
                {
                    $_SESSION=array();
                    $_SESSION['email']=$row['email'];
                    $_SESSION['donorId']=$row['donor_id'];
                    $_SESSION['name']=$row['name'];
                    header("Location:donorhome.php");
                }
            
            }
      else 
      {
          header("Location:donorlogin.php?usr=1");
      }
      }
?>    

