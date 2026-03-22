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
    $sql="select o.customer_id,c.cus_name,o.orderid,o.workdesc,o.orderdate,o.orderstatus,s.ser_id,s.ser_name FROM orders o INNER JOIN ser_pro s ON o.serpro_id = s.ser_id INNER JOIN customer c ON o.customer_id = c.cus_id WHERE o.customer_id = '$cus_id'";
    $select=mysqli_query($conn,$sql);

                
?>

    <head>
    <meta charset="UTF-8">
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
       

    </head>
<body>
<section class="sec_container">
<h1 style="background-color:white;border-bottom:2px dashed black;padding:20px;margin-top:5px;text-align:center;font-style:itlaic;position:sticky;top:0px;">HISTORY</h1>

                    <table border="1" style="border:1px solid black;">
                        <tr>
                            <th style="height:100px">OrderID</th>
                            <th style="width:30%;">CustomerName</th>
                            <th>ServiceProvider NAME</th>
                            <th style="width:15%;">WorkDescription</th>
                            <th stylle="width:15%;">OrderDate</th>
                            <th  style="width:25%">OrderStatus</th>
                            <th  style="width:100%">Feedback</th>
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
                            <td><?php echo $row['orderdate'];?></td>
                            <td><?php echo $row['orderstatus']?></td>
                            <?php 
                                if($row['orderstatus']=='COMPLETED')
                                {?>
                                    <td><button class="feedback" cust-id="<?php echo $row['customer_id']?>" order-id="<?php echo $row['orderid']?>" ser-id="<?php echo $row['ser_id']?>" style="margin-top:8px;" >Feedback</button></td>
                                <?php }else
                                {?>
                                    <td></td>                                        
                                <?php }
                            ?>
                        </tr>
                        <?php } ?>
                    </table>
            
 
 
    
    </section>



    <div class="feed-container">
        <div class="feed-container2">
        <center><h1 id="feed-heading">FEEDBACK</h1></center>
        <div>

            <label class="feed-label">Customer Id:</label>
            <input type="text" id="custid" />

        </div>
        <div>

            <label class="feed-label">Serviceprovider Id:</label>
            <input type="text" id="serproid"/>

        </div>
        <div>

            <label class="feed-label">order Id:</label>
            <input type="text" id="orderid"/>

        </div>
        <div>
            <label class="feed-label">Star Rating</label>
            <div class="star-widget">
                <input type="radio" name="rate" id="rate-5"  onclick="rating(5);"/>
                <label class="rating" value="5" for="rate-5"></label>
                <input type="radio" name="rate" id="rate-4"  onclick="rating(4);"/>
                <label class="rating" value="4" for="rate-4"></label>
                <input type="radio" name="rate" id="rate-3"  onclick="rating(3);"/>
                <label  class="rating" value="3" for="rate-3"></label>
                <input type="radio" name="rate" id="rate-2"  onclick="rating(2);"/>
                <label class="rating" value="2" for="rate-2"></label>
                <input class="rating" type="radio" name="rate"  id="rate-1" onclick="rating(1);" />
                <label for="rate-1"></label>
            </div>
            
        </div>
        <div>

            <label class="feed-label">Quality of Service:</label>
            <input type="text" id="qualityofservice" />

        </div>
        <div>
            <center><button id="feed-submit" >Submit</button></center>
        </div>
                                </div>
    </div>



    <script>
        var cust_id;
        var order_id;
        var ser_id;
        var star_rat="";
        var review_com;
        console.log(document.querySelector('input'));
        function rating(a)
        {
            star_rat=a;
            
        }
       
             
        document.querySelectorAll('.feedback').forEach(button =>{
            button.addEventListener("click",function(){
                cust_id=this.getAttribute("cust-id");
                order_id=this.getAttribute("order-id");
                ser_id=this.getAttribute("ser-id");
              
              document.querySelector('.feed-container').style.display='block';
              document.querySelector('.sec_container').style.display='none';
              console.log
              feedcontainer();
                
            })
        });

        function feedcontainer()
        {
            
            document.getElementById('custid').value=cust_id;
            document.getElementById('serproid').value=ser_id;
            document.getElementById('orderid').value=order_id;
        }
       
        document.getElementById('feed-submit').addEventListener("click",()=>{
            review_com=document.getElementById('qualityofservice').value;
            console.log(star_rat);
             const data={
                serid:ser_id,
                custid:cust_id,
                orderid:order_id,
                star:star_rat,
                review:review_com
             };
             console.log(data);
             fetch('../apis/feedsubmit.php',{
                    method:'POST',
                    headers:{'Content-Type':'application/json'},
                    body:JSON.stringify(data)
             }).then(response=>response.json()).then(data=>{
                if(data.success==true){
                    alert('Feedback Submited Successfully!');
                      document.querySelector('.feed-container').style.display='none';
                    document.querySelector('.sec_container').style.display='block';
                }
                else
                {
                    alert('Feedback Submittion error');
                    document.querySelector('.feed-container').style.display='none';
                    document.querySelector('.sec_container').style.display='block';
                }
             })
            //  .catch(response=>{console.log('error')})
            
        });
        
        </script>
</body>