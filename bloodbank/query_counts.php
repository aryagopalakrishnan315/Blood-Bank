<?php

include 'db_connect.php';
$q="select count(*) as count from donation_request";
$res=mysqli_query($conn,$q)or die("wrong query");
$row=mysqli_fetch_assoc($res);
if(!empty($row))
    {
       
        $countTr = $row['count'];    
    }

$donationReqAppr="select count(*) as count from donation_request where approved_yn='y'";
$row=mysqli_fetch_assoc(mysqli_query($conn,$donationReqAppr));
if(!empty($row))
    {
       
        $countTrA = $row['count'];    
    }


 $q="select count(*) as count from donor";
$res=mysqli_query($conn,$q);
$row=mysqli_fetch_assoc($res);
if(!empty($row))
    {
       
        $countDonors = $row['count'];    
    }   

?>