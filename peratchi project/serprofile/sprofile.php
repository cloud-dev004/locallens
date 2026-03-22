<?php include '..\db.php';
    session_start();
    if(isset($_SESSION['serproid']))
    {
       
        $ser_id=$_SESSION['serproid'];
   }
    else
    {
        // echo"<script>alert('login to view your profile');
        // window.location.href='../login.php';
        
        // </script>";
    }
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locallens-Dashboard</title>
    <style>
       .body{
    margin:0;
    padding:0p;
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
            /* margin-right:5px; */
            /* padding: 50px 0px; */
            /* box-shadow:inset 2px 1px 15px black; */
            
        }
        .sec_container::-webkit-scrollbar{
            width:10px;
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
        </style>
        <body> 
        <section class="sec_container">
        <?php 
                $sql="select * from ser_pro where ser_id='$ser_id'";
                $select=mysqli_query($conn,$sql);
                $row=mysqli_fetch_assoc($select);
                
            ?>
            <h1 style="text-align:center;font-style:itlaic;">Profile</h1>
            <table  style="border:1px solid black;">
                <tr>
                    <td width=40% style="background-color:rgba(255, 192, 250, 0.76);">SERVICE PROVIDER ID</td>
                    <td><?php echo $row["ser_id"];?></td>
                </tr>
                <tr>
                    <td>SERVICE PROVIDER NAME</td>
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["ser_name"];?></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(255, 192, 250, 0.76);">Email</td>
                    <td><?php echo $row["ser_email"];?></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["phone"];?></td>
                </tr>
                <tr>
                    <td style="background-color:rgba(255, 192, 250, 0.76);">Experience</td>
                    <td><?php echo $row["experience"];?></td>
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
                    <td style="background-color:rgba(255, 192, 250, 0.76);"><?php echo $row["password"];?></td>
                </tr>
            </table>
            <p><button name="edit" class="edit">EDIT</button></p>
    </section>
  