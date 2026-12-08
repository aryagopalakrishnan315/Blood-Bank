


<?php
   session_start();
   require('db_connect.php');
      if (!empty($_POST))
      {
            $email=$_POST['email'];
            $q="select * from recipient where email='$email'";
            $res=mysqli_query($conn,$q)or die("wrong query");
            $row=mysqli_fetch_assoc($res);
            if(!empty($row))
            {
                if($_POST['password']!=$row['password'])
                {
                    header("Location:recipientlogin.php?p=1");
                    
                }
            
                else
                {
                    $_SESSION=array();
                    $_SESSION['email']=$row['email'];
                    $_SESSION['RECIPIENTId']=$row['recipient_id'];
                    $_SESSION['name']=$row['name'];
                    header("Location:recipienthome.php");
                }
            
            }
      else 
      {
          header("Location:recipientlogin.php?usr=1");
      }
      }
?>    

