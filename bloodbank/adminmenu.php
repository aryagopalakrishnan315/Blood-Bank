


<!DOCTYPE html>
<html lang="en">
<head>
    <title>BLOOD CONNECT</title>
    <link rel="stylesheet" type="text/css" href="sample.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <style type="text/css">
        
        .main{
            flex-grow: 1;
            padding: 20px;
        }
    </style>
</head>   
<body>
    <div class="container">
        <div class="sidebar">
            <ul>
                <li><a href="?page=adminhome"><i class="bx bx-home-alt"></i>Home</a></li>
                <li><a href="?page=donor_dashboard"><i class="bx bxs-user"></i>Donors</a></li>
                <li><a href="?page=recipient_dashboard"><i class="bx bxs-user"></i>Recipients</a></li>
                <li><a href="?page=donations"><i class="bx bxs-donate-blood"></i>Donations</a></li>
                <li><a href="?page=donation_request"><i class="bx bx-git-pull-request"></i>Donation Requests</a><li>
                <li><a href="?page=recipient_request"><i class='bx bx-history' ></i>Blood Requests</a></li>
                <li><a href="?page=transaction"><i class="bx bxs-donate-blood"></i>Transactions</a></li>
                <li><a href="?page=bloodstock"><i class='bx bxs-store' ></i>Blood Stock</a></li>
            </ul>
        </div>

        <div class="main">
            
        <?php

            if(isset($_GET['page'])){
                $page = $_GET['page'];
                include($page.'.php');
            }

        ?>   
        </div>
        </div>
    </div>
</body>
</html>