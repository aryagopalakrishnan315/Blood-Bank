
<head>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <style>
        .main {
            flex: 1;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background-color: #f00;
            color: #fff;
            padding: 10px;
        }

.header .title {
            font-size: 30px;
            font-weight: bold;
            font-family: serif;
            color: ghostwhite;
        }

.header .logout {
            display: flex;
            align-items: center;
            cursor: pointer; 
            font-size: 15px;
            font-family: monospace;
            color: palevioletred;
            text-decoration: none;
        }
.header .logout :hover{
    color: white;
}
.header .logout i {
            margin-left: 10px;
            color:floralwhite;
        }
 </style>
</head> 
 <body>    
 <div class="main">   
 <div class="header">
                <div class="title">BLOOD CONNECT</div>
                <div class="logout">
                    <a href="?page=adminhome">Logout</a>
                    <i class='bx bx-log-out' ></i>
                </div>
            </div>
           </div> 
        </body>
        </html>