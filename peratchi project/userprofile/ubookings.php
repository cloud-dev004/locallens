<?php 
include '..\db.php';
session_start();
if(isset($_SESSION['customerid']))
    { 
        $cus_id=$_SESSION['customerid'];
    }
    else
    {
        echo"<script>alert('login to view your profile');
        window.location.href='login.php';
        </script>";
    }
    $sql="select o.customer_id,c.cus_name,o.orderid,o.workdesc,o.orderdate,o.orderstatus,s.ser_id,s.ser_name FROM orders o INNER JOIN ser_pro s ON o.serpro_id = s.ser_id INNER JOIN customer c ON o.customer_id=c.cus_id WHERE o.customer_id = '$cus_id' AND o.orderstatus='PENDING'";
    $select=mysqli_query($conn,$sql);
                
?>

    <head>
        <style>
 /*TALES*/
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
        </style>

    </head>
<body>
<section class="sec_container">
<h1 style="background-color:white;border-bottom:2px dashed black;padding:20px;margin-top:5px;text-align:center;font-style:itlaic;position:sticky;top:0px;">BOOKINGS</h1>

                    <table border="1" style="border:1px solid black;">
                        <tr>
                            <th style="height:100px;width:10%;">OrderID</th>
                            <th style="width:15%;">CustomerName</th>
                            <th style="width:15%;">ServiceProvider NAME</th>
                            <th style="width:15%;">WorkDescription</th>
                            <th style="width:15%;">OrderDate</th>
                            <th style="width:15%;">OrderStatus</th>
                            <th style="width:15%;">Cancel</th>
                        </tr>
                        <?php 
                            while($row=mysqli_fetch_assoc($select))
                            {
                            ?>
                            <tr>
                            <td><?php echo $row['orderid']; ?></td>
                            <td><?php echo $row['cus_name']; ?></td>
                            <td><?php echo $row['ser_name']; ?></td>
                            <td><?php echo $row['workdesc']; ?></td>
                            <td ><?php echo $row['orderdate'];?></td>
                            <td><?php echo $row['orderstatus']?></td>
                            <td><button class="feedback" order-id="<?php echo $row['orderid']?>" style="margin-top:8px;">CANCEL</button></td>
                            <td>
                        </tr>
                        <?php } ?>
                    </table>
    
    </section>
    <script>
            document.querySelectorAll('.feedback').forEach(button =>{
            button.addEventListener("click",function(){
                
                order_id=this.getAttribute("order-id");
                const a={
                    order:order_id,
                }
                fetch('../apis/cancelorder.php',{
                    method:'POST',
                    headers:{'Content-Type':'application/json'},
                    body:JSON.stringify(a)
                }).then(response=>response.json())
                .then(data=>{
                    if(data.state=='success')
                    {
                        confirm('Order Canceled successfully');
			window.location.reload();
                        
                    }
                    else{
                        confirm("Sorry!Order can't be cancel");
                    }
                });
              
             
                
            })
        });
    </script>
                            </body>