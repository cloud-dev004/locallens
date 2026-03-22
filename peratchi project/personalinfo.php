<?php 
    include 'db.php';
    session_start();
    static $display=1;
    // if($_SERVER['REQUEST_METHOD'] == 'GET')
    // {
    //     $display=$_GET['display'];
    // }
    if(isset($_POST['logout']))
    {
        echo"<script>alert('Are you sure to logout');</script>";
        session_destroy();
        echo"<script>window.location.href='firstpage.php';</script>";
    }
    if(isset($_POST['edit']))
    {
        header('location:servicepro_reg.php');
    }
    if(isset($_SESSION['customerid']))
    {
       
        $cus_id=$_SESSION['customerid'];
        
        
        if(isset($_POST['profile']))
        {
            $display=1;
        }
        elseif(isset($_POST['mybookings']))
        {
            $display=2;
        }
        elseif(isset($_POST['history']))
        {
            $display=3;
        }
    }
    else
    {
        echo"<script>alert('login to view your profile');
        window.location.href='login.php';
        </script>";

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width, initial-scale=1.0">
    <title>Locallens-Dashboard</title>
    <style>
        *{
            box-sizing:border-box;
            font-family:'Times New Roman', Times, serif ;
           
            
        }
       body{
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
         /* background-color:rgba(180, 190, 89, 0.492); */
         background-color:black;
         /* background-color:white; */
         margin:0;
            padding:0;
    }
       .dashbox{
            display: grid;
            grid-template-columns: 17% auto;
            /* grid-template-rows: auto; */
            padding:2px;
            margin:8px;
            /* margin-right:0px; */
            margin-left:2px;
            column-gap:10px;
            /* height:100vh; */
            width:100%;
            /* position:fixed; */
            
       }
       
       .navigation_bar{
        /* border:1px solid grey; */
        /* border-style:groove; */
        min-height:fit-content;
        background-color:white;
        border:2px solid grey;
        box-shadow:inset 2px 1px 15px black;
        padding:10px;
        
       }
        #navbar1{
            text-align:center;
            margin-top:50px;
            margin-bottom:50px;
            font-weight:bold;  
            /* height:20%; */
        }
        #navbar2{
            text-align:center;
            /* display:flex;
            flex-direction: column;
            justify-content: space-between; */
            /* height:80%; */
            font-weight:700;  
        }
        #navbar2 button{
            outline:none;
            border:none;
            width: 100%;
            background-color:transparent;
            margin-top:20px;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            letter-spacing:1px;
            transition:0.4s;
            font-size:0.8rem;
            
        }
        #navbar2 button:hover{
            /* background-color:black; */
            /* color:white; */
            /* border:1px solid black; */
            opacity:0.9;
            letter-spacing:2.9px;
            font-weight:bolder;
            
        }
        .sec_container{
            background-color:white;
            /* overflow-y:scroll; */
            margin-right:5px;
            padding: 50px 0px;
            box-shadow:inset 2px 1px 15px black;
            
        }
        .sec_container::-webkit-scrollbar{
            /* width:10px; */
        }
        .sec_container table{
            width:97%;
            margin-left:20px;
            border-collapse:collapse;
            border:10px;
            
        }
        .sec_container table th{
            background-color:rgba(255, 192, 250, 0.76);
        }
        .sec_container table td{
            height:5rem;
            /* padding-left:40px; */
            text-align:center;
            font-family:inherit;
            font-size:1rem;
            
        }
        .sec_container table td:nth-child(2)
        {
            width:400px;
        }
        .sec_container p{
            text-align:center;
        }
        .edit{
            width:10%;
            padding:10px;
            outline:none;
            border:none;
            background-color:black;
            color:white;
            font-size: 1rem;
        }
        .sec_container table td:nth-child(1)
        {
            font-size:1.3rem;
            font-family:Arial, Helvetica, sans-serif;
            font-weight:700;
        }
        .sec_container table td:nth-child(2)
        {
            font-size: 1.2rem;
            font-family:Arial, Helvetica, sans-serif;
            font-weight: 500;
            text-align:center;
        }
        
    
        .sec_container h1{
            margin-top:40px;
            margin-bottom:40px;
        }
        /*header styles*/
        .head
        {
            
            display:flex;
            justify-content: space-between;
            align-items: center; 
            color:white;
            background-color:rgb(101, 112, 5);
            /* background-color:rgb(185, 235, 129); */
            /* background-color:khaki; */
            z-index:1;
            position:sticky;
            top:0px;
            box-shadow:7px 2px 10px white;
            margin-top:0px;
        }
        .head h1
        {
            font-size: 3rem;
            margin-left: 1em;
            font-style: italic;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        .navigationbar
        {
               display:flex;
               /* flex-direction: row;*/
               justify-content: space-evenly; 
                margin-right:2em ;
                min-width: auto;
                
        }
        .navigationbar p
        {
                padding:1em;
                font-size: 1.1rem;
        }
        .navigationbar p a
        {
                text-decoration: none;
                color:inherit;
        }
        .navigationbar p a:hover
        {
                color:rgb(245, 165, 165);
        }
    </style>

</head>
<body>
    
    <div class="head">
            <h1>LocalLens</h1>
            <div class="navigationbar">
                    <p><a href="firstpage.php">HOME</a></p>
                    <p><a href="">ABOUT US</a></p>
                    <p><a href="">CONTACT US</a></p>
                    <p><a href="login.php">LOGIN</a></p>
                    <p><a href="personalinfo.php">Profile</a></p>
            </div>
    </div>
    <form method="post">
        <div class="dashbox">
        <section class="navigation_bar">
            <div id="navbar1">
                <h1>Welcome</h1>
                <h2></h2>
            </div><hr style="width:100%;border-width:1px;color:'red';">
            <div id="navbar2">
                <button name="profile"><h1>Profile</h1></button>
                <button name="mybookings"><h1>My Bookings</h1></button>
 
                <button name="history"><h1>History</h1></button>
                <button name="logout"><h1>logout</h1></button>
 
            </div>
        </section>



        <section class="sec_container">
            <?php if($display==1){
                $sql="select * from customer where cus_id='$cus_id'";
                $select=mysqli_query($conn,$sql);
                $row=mysqli_fetch_assoc($select);
                
            ?>
            <h1 style="text-align:center;font-style:itlaic;">Profile</h1>
            <table border="1" style="border:1px solid black;">
                <tr>
                    <td width=40% style="background-color:rgba(255, 192, 250, 0.76);">Customer ID</td>
                    <td><?php echo $row["cus_id"];?></td>
                </tr>
                <tr>
                    <td>Customer Name</td>
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["cus_name"];?></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(255, 192, 250, 0.76);">Email</td>
                    <td><?php echo $row["cus_email"];?></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["phone"];?></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(255, 192, 250, 0.76);">Age</td>
                    <td><?php echo $row["age"];?></td>
                </tr>
                <tr>
                    <td>Gender</td>
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["gender"];?></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(255, 192, 250, 0.76);">City</td>
                    <td><?php echo $row["city"];?></td>
                </tr>
                <tr>
                    <td>Password</td>
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["passwords"];?></td>
                </tr>
            </table>
            <p><button name="edit" class="edit">EDIT</button></p>
            <?php } elseif($display == 2){
                $sql="select o.customer_id,c.cus_name,o.orderid,o.workdesc,o.orderdate,o.orderstatus,s.ser_id,s.ser_name FROM orders o INNER JOIN ser_pro s ON o.serpro_id = s.ser_id INNER JOIN customer c ON o.customer_id=c.cus_id WHERE o.customer_id = '$cus_id' AND o.orderstatus='PENDING'";
                $select=mysqli_query($conn,$sql);
                ?>
                    <h1 style="text-align:center;font-style:italic;">Orders</h1>
                    <table border="1" style="border:1px solid black;">
                        <tr>
                            <th style="height:100px;width:10%;">OrderID</th>
                            <th style="width:15%;">CustomerName</th>
                            <th style="width:15%;">ServiceProvider ID</th>
                            <th style="width:15%;">ServiceProvider NAME</th>
                            <th style="width:15%;">WorkDescription</th>
                            <th style="width:15%;">OrderDate</th>
                            <th style="width:15%;">OrderStatus</th>
                        </tr>
                        <?php 
                            while($row=mysqli_fetch_assoc($select))
                            {
                            ?>
                            <tr>
                            <td><?php echo $row['orderid']; ?></td>
                            <td><?php echo $row['cus_name']; ?></td>
                            <td><?php echo $row['ser_id']; ?></td>
                            <td><?php echo $row['ser_name']; ?></td>
                            <td><?php echo $row['workdesc']; ?></td>
                            <td ><?php echo $row['orderdate'];?></td>
                            <td><?php echo $row['orderstatus']?></td>
                        </tr>
                        <?php } ?>
                    </table>
            
             <?php } elseif($display==3) {
                  $sql="select o.customer_id,c.cus_name,o.orderid,o.workdesc,o.orderdate,o.orderstatus,s.ser_id,s.ser_name FROM orders o INNER JOIN ser_pro s ON o.serpro_id = s.ser_id INNER JOIN customer c ON o.customer_id = c.cus_id WHERE o.customer_id = '$cus_id'";
                  $select=mysqli_query($conn,$sql);
                
                ?>
                    <h1 style="text-align:center;font-style:italic;">Orders</h1>
                    <table border="1" style="border:1px solid black;">
                        <tr>
                            <th style="height:100px">OrderID</th>
                            <th style="width:30%;">CustomerName</th>
                            <th>ServiceProvider ID</th>
                            <th>ServiceProvider NAME</th>
                            <th style="width:30%;">WorkDescription</th>
                            <th stylle="width:30%;">OrderDate</th>
                            <th>OrderStatus</th>
                        </tr>
                        <?php 
                            while($row=mysqli_fetch_assoc($select))
                            {
                            ?>
                            <tr>
                            <td><?php echo $row['orderid']; ?></td>
                            <td><?php echo $row['cus_name']; ?></td>
                            <td><?php echo $row['ser_id']; ?></td>
                            <td><?php echo $row['ser_name']; ?></td>
                            <td><?php echo $row['workdesc']; ?></td>
                            <td><?php echo $row['orderdate'];?></td>
                            <td><?php echo $row['orderstatus']?></td>
                        </tr>
                        <?php } ?>
                    </table>
            <?php } ?>
            
        </section>
    </div></form>
</body>
</html>