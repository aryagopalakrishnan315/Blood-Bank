<?php

include 'db_connect.php';
$q="SELECT test_id FROM `test` ORDER BY test_id desc limit 1";
$res=mysqli_query($conn,$q)or die("wrong query");
$row=mysqli_fetch_assoc($res);
if(!empty($row))
    {
       
        $testId = $row['test_id'];    
    }

$donationReqAppr="SELECT request_id FROM `donation_request` ORDER BY request_id desc limit 1";
$row=mysqli_fetch_assoc(mysqli_query($conn,$donationReqAppr));
if(!empty($row))
    {
       
        $requestId = $row['request_id'];    
    }

  

?>