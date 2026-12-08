


<?php
   session_start();
   require('db_connect.php');
      if (!empty($_POST))
      {
            $login_id=$_POST['login_id'];
            $q="select * from login where login_id=$login_id";
            $res=mysqli_query($conn,$q)or die("wrong query");
            $row=mysqli_fetch_assoc($res);
            if(!empty($row))
            {
                if($_POST['password']!=$row['password'])
                {
                    header("Location:admin.php?p=1");
                    
                    
                    
                }
            
                else
                {
                    $_SESSION=array();
                    $_SESSION['login_id']=$row['login_id'];
                    header("Location:adminmenu.php?page=adminhome");
                }
            
            }
      else 
      {
          header("Location:admin.php?usr=1");
      }
      }
?>    

