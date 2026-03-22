<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location:admin_login.html");
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Admin Dashboard</title>
        <style>
            body{
                font-family:Arial,sans-serif;
                /* background-color:#f7f7f7; */
                /* background-image:url(GreenScreenBG02.jpg); */
                background-image:url(FOLIAGE1.JPG);
                background-size:cover;
                background-repeat:no-repeat;
                /* image:url(Untitled-3.swf) */
                margin:0;
                padding:0;
                /* width:500px; */
            }
            .header{
                background-color:blueviolet;
                color:white;
                padding:15px;
                text-align:center;
            }
            .header h2{
                letter-spacing:3px;
                font-size:35px;
            }
            .container{
                display:flex;
                flex-direction:column; 
                align-items:center;
                margin-top:50px;
            }
            .containerr{
                display:flex;
                flex-direction:row;
              
                
                align-items:center;
                margin-top:50px;
            }
            .card button{
                background:white;
                opacity:0.8;
                border-radius:10px;
                box-shadow:0 4px 6px rgba(0,0,0,0.1);
                width:300px;
                padding:20px;
                margin:15px;
                text-align:center;
                cursor:pointer;
                font-size:20px;
                letter-spacing:2px;
                transition:1s;
            }
            .card a{
                text-decoration:none;
                color:white;
                font-size:30px;
            }
            .card button:hover{
                background-color:blueviolet;
                color:white;
                box-shadow:0 4px 6px rgba(0,0,0,2);
                
            }
            .logout{
                background-color:#e74c3c;
                color:white;
                border:none;
                padding:10px 20px;
                border-radius:5px;
                cursor:pointer;
            }
            .logout:hover{
            background-color:#c0392b;
            }
            .text{ 
            font-size:2em;
            /* float:right; */
            color:white;
            padding-bottom:10px;
            animation:movetext 5s ease-in-out;
        }
        @keyframes movetext{
            0%{transform:translate(570px,0px);}
            /* 25%{transform:translate(0px,100px);} */
            /* 50%{transform:translate(200px,200px);} */
            /* 75%{transform:translate(0px,200px);} */
            /* 100%{transform:translate(0,0);} */

        }
            
            </style>
        </head>
    <body>
        <div class="header">
            <h2 style="cursor:default">Admin Dashboard</h2>
            <p style="cursor:default"></p>
            <form action="admin_logout.php" method="post">
                <button class="logout">Logout</button>
        </form>
        </div>
       
        <div class="container">
        <div  style="cursor:default" class="text">Welcome,<?php echo $_SESSION['username'];?>😊!</div>
            <div class="card">
            <a href="manage_customers.php"><button>Manage Customer</button></a>
            </div>
            <div class="card">
                <a href="manage_resources.php"><button style="margin-left:-10em">resources</button></a>
                <a href="manage_serpro.php"><button style="margin-right:-7em;">service providers</button></a>
            </div>
            <div class="card">
                <a href="view_orders.php"><button style="margin-left:-10em">View orders</button></a>
                <a href="serpro_orders.php"><button style="margin-right:-7em">View orders</button></a>
            </div>
            <div class="card">
                <a href="view_feedback.php"><button style="margin-left:-10em">View Feedback</button></a>
                <a href="serpro_feedback.php"><button style="margin-right:-7em">View Feedback</button></a>
            </div>
           
            <div class="card">
                <a href="view_reports.php"><button style="margin-left:-10em">View Reports</button></a>
                <a href="serpro_reports.php"><button style="margin-right:-7em">View Reports</button></a>
            </div>
            <!-- <markque>hi</markque> -->
        </div>
        </body>
        </html>