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
       .completedbtn{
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
        </style>
        <body> 
        <section class="sec_container">
        <?php 
                $sql="select o.orderid,o.customer_id,o.workdesc,o.orderdate,o.orderstatus,s.ser_id,c.cus_name FROM orders o INNER JOIN ser_pro s ON o.serpro_id = s.ser_id INNER JOIN customer c ON o.customer_id = c.cus_id WHERE o.serpro_id = '$ser_id' AND o.orderstatus ='ACCEPTED' OR o.orderstatus = 'COMPLETED' ";
                $select=mysqli_query($conn,$sql);
                
            ?>
 <h1 style="text-align:center;font-style:italic;">Accepted Orders</h1>
                    <table border="1" style="border:1px solid black;">
                        <tr>
                        <th style="height:100px;width:10%;">OrderID</th>
                            <th style="width:15%;">CustomerID</th>
                            <th style="width:15%;">Customer NAME</th>
                            <th style="width:15%;">ServiceProvider ID</th>
                            <th style="width:15%;">WorkDescription</th>
                            <th style="width:15%;">OrderDate</th>
                            <th style="width:15%;">OrderStatus</th>
                            <th style="width:22%;">Status Change</th>
                            
                        </tr>
                        <?php 
                            while($row=mysqli_fetch_assoc($select))
                            {
                            ?>
                            <tr>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><?php echo $row['orderid']; ?></td>
                            <td><?php echo $row['customer_id']; ?></td>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><?php echo $row['cus_name']; ?></td>
                            <td><?php echo $row['ser_id']; ?></td>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><?php echo $row['workdesc']; ?></td>
                            <td><?php echo $row['orderdate'];?></td>
                            <td style="background-color: rgba(255, 192, 250, 0.30);"><?php echo $row['orderstatus']?></td>
                            <?php if($row['orderstatus']!='COMPLETED'){ ?>
                                
                                <td><button class="completedbtn" order-id='<?php echo $row['orderid'];?>'>COMPLETED</button></td>
                            <?php } else{?> 
                                <td><button class="completedbtn">---</button></td>    
                            <?php } ?>
                               
                            
                        </tr>
                        <?php } ?>
                    </table>



        <script>

                document.querySelectorAll('.completedbtn').forEach(button =>{
                            button.addEventListener("click",function(){
                                // cust_id=this.getAttribute("cust-id");
                                order_id=this.getAttribute("order-id");
                                // ser_id=this.getAttribute("ser-id");
                            
                            // document.querySelector('.feed-container').style.display='block';
                            // document.querySelector('.sec_container').style.display='none';
                            // console.log
                            statuschange(order_id);
                                
                            })
                        });


                function statuschange(order_id)
                {
                    var sh={
                         orderid:order_id,
                    }
                    fetch('../apis/statuschange.php',{
                    method:'POST',
                    headers:{'Content-Type':'application/json'},
                    body:JSON.stringify(sh)
                    }).then(response=>response.json())
                        .then(data=>{
                            console.log(data.status);
                            if(data.status=='changed')
                            {
                                location.reload();
                                            
                            }
                            else if(data.status=='not')
                            {
                                alert("Cannot be completed");
                            }
                           
        });
                }
         </script>
    </section>
  