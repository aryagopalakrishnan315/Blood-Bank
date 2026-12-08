<?php
include('query_counts.php');

?>
<div class="header">
                <div class="title">BLOOD CONNECT</div>
                <div class="logout">
                    <a href="admin.php">Logout</a>
                    <i class='bx bx-log-out' ></i>
                </div>
            </div>
             <div class="content">
                <div class="card">
                    <div class="grp">A+</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">B+</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">O+</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">AB+</div>
                    <div class="icon"><i class='bx bxs-droplet'></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">A-</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">B-</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">O-</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
                <div class="card">
                    <div class="grp">AB-</div>
                    <div class="icon"><i class='bx bxs-droplet' ></i></div>
                    <div class="value"></div>
                </div>
            
                <div class="card1">
                    <div class="grp">Total Donors</div>
                    <div class="icons"><i class='bx bxs-group' ></i></div>
                    <div class="value"><?php echo  $countDonors; ?></div>
                </div>
                <div class="card1">
                    <div class="grp">Total Donation Requests</div>
                    <div class="icons"><i class='bx bx-git-pull-request' ></i></div>
                    <div class="value"><?php echo  $countTr; ?></div>
                </div>
                <div class="card1">
                    <div class="grp">Approved Donation Requests</div>
                    <div class="icons"><i class='bx bxs-check-circle' ></i></div>
                    <div class="value"><?php echo  $countTrA; ?></div>
                </div>