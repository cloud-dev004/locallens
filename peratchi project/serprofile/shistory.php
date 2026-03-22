<?php include '..\db.php';
    session_start();
    if(isset($_SESSION['serproid']))
    {
       
        $ser_id=$_SESSION['serproid'];
   }
    else
    {
        echo"<script>alert('login to view your profile');
        window.location.href='login.php';
        </script>";
    }
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width, initial-scale=1.0">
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
            display:block;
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
        .feedback,#feed-submit{
            padding:10px;
            font-size:inherit;
            font-weight:bold;
            background-image:linear-gradient(120deg,blue,skyblue);
            width:70%;
            transition: 1ms;
            color:white;
            outline:none;
            border:1px;
            margin-top:40px;
        }
        .feedback:hover,#feed-submit:hover{
            background-image:linear-gradient(100deg,skyblue,blue);
        }
        .feed-container{
            border:10px solid red;
            border-image:linear-gradient(120deg,blue,skyblue);
            max-width:fit-content;
            height:auto;
            margin-top:90px;
            margin-left:auto;
            margin-right:auto;
            padding:10px 60px;
            display:none;
            background-color:black;
            color:white;
            
        }
        .feed-container2{
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }
        .feed-label{
            font-size:1.2rem;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }
        .feed-container2>div{
            margin-top:9px;
            margin-bottom:9px;
        }
        .feed-container2>div input{
            padding:10px;
            width:95%;
        }
        /* .feed-container2>div input{
                border:2px solid skyblue;
        } */

        .star-widget input{
            display:none;
        }
        .star-widget label{
            font-size:40px;
            color:#444;
            padding:10px;
            float:right;
            transition:all 0.25 ease;
        }
        input:not(:checked)~label:hover,input:not(:checked)~label:hover~label{
            color:#fd4;
        }
        input:checked~label{
            color:#fd4;
        }
        input #rate-5:checked~label{
            color:#fe7;
            text-shadow:0 0 20px #952;
        }
        .star-widget label::before{
            content:'\2606';
            
        }
        </style>
        <body> 
        <section class="sec_container">
        <?php 
                 $sql="select o.orderid,o.customer_id,o.workdesc,o.orderdate,o.orderstatus,s.ser_id,c.cus_name,r.star_rating FROM orders o INNER JOIN ser_pro s ON o.serpro_id = s.ser_id INNER JOIN customer c ON o.customer_id = c.cus_id INNER JOIN serprofeedback r ON o.orderid = r.order_id WHERE o.serpro_id = '$ser_id' AND o.orderstatus='COMPLETED' ";
                 $select=mysqli_query($conn,$sql); 
                
            ?>
            <h1 style="text-align:center;font-style:italic;">History</h1>
                    <table  border="1" style="border:1px solid black;">
                        <tr>
                        <th style="height:100px;width:10%;">OrderID</th>
                            <th style="width:15%;">CustomerID</th>
                            <th style="width:15%;">Customer NAME</th>
                            <th style="width:15%;">ServiceProvider ID</th>
                            <th style="width:15%;">WorkDescription</th>
                            <th style="width:15%;">OrderDate</th>
                            <th style="width:15%;">OrderStatus</th>
                            <th>RATING</th>
                            
                        </tr>
                        <?php 
                            while($row=mysqli_fetch_assoc($select))
                            {
                            ?>
                            <tr>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><h4><?php echo $row['orderid']; ?></h4></td>
                            <td><h4><?php echo $row['customer_id']; ?></h4></td>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><h4><?php echo $row['cus_name']; ?></h4></td>
                            <td><h4><?php echo $row['ser_id']; ?></h4></td>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><h4><?php echo $row['workdesc']; ?></h4></td>
                            <td><h4><?php echo $row['orderdate'];?></h4></td>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><h4><?php echo $row['orderstatus'];?></h4></td>

                            <td><h4><?php echo $row['star_rating'];?><h4></td>
                        </tr>
                 <?php } ?>
                            </table>
    </section>
  