<?php
include('config.php');
$query="SELECT o.orderid,u.cus_name AS user_name,r.ser_name AS agent_name,o.workdesc,o.orderdate,o.orderstatus,o.star_rating,o.total_amount
        FROM orders o
        JOIN customer u ON o.customer_id=u.cus_id
        JOIN ser_pro r ON o.serpro_id=r.ser_id";
    $result=$conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background-color:tan;
            /* background-image:url('77.jpg'); */
            background-repeat:no-repeat;
            background-size:cover;
            margin:20px;
        }
        h2{
            color:white;
            text-align:center;
            letter-spacing:5px;
            font-size:35px;
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin:20px 0;
        }
        th{
            padding:8px;
            /* text-align:left; */
            margin-bottom:10px;
        }
        th{
            background-color:transparent;
            color:#f4f4f4;
            opacity:1.8;
            padding:18px;
            font-size:20px;
            font-weight:italic;
            /* border-collapse:collapse; */
            /* border-right:2px solid black; */
            border-radius:15px;
            text-align:center;
        }
        .value{
            background-color:transparent;
            color:black;
            /* opacity:0.8; */
            /* border-collapse:collapse; */
            /* border:2px solid black; */
            padding:20px;
            font-size:20px;
            font-weight:bold;
            transition:0.4s; 
           
            text-align:center;
            /* border-radius:15px; */
        }
        .value:hover{
            background-color:blueviolet;
            color:gold;
            border-radius:2px solid black;
            transition:2s;

             /* transform:translateY(-10px); */
            transform:scale(1.1);
            

            /* border:2px solid black; */
        }
        a{
            color:#007bff;
            text-decoration:none;

        }
        a:hover{
            text-decoration:underline;
        }
        td{
            background-color:transparent;
            color:bisque;
            /* border-collapse:collapse; */
            /* border:2px solid black; */
            padding:20px;
            font-size:20px;
            font-weight:italic;
            text-align:center;
            border-radius:15px;
        }
        
        .action{
            padding:10px;
            background-color:burlywood;
            color:black;
            font-weight:bold;
            font-size:14px;
            border-radius:10px;
        }
        .action:hover{
            background-color:magenta;
            color:white;
        }
        .back-btn{
                margin-top:20px;
                padding:10px 20px;
                background-color:#007bff;
                color:white;
                border-radius:5px;
                text-align:center;
                cursor:pointer;
                display:block;
                width:200px;
                margin-left:auto;
                margin-right:auto;
            }
            .back-btn:hover{
                background-color:#0056b3;
            }
        </style>
</head>
<body>
    <h2 style="cursor:default">View Orders</h2>
    <?php if($result->num_rows>0){ ?>
    <table>
        <thead>
            <tr>
                <th style="cursor:default">order ID</th>
                <th style="cursor:default">Customer Name</th>
                <th style="cursor:default">Agent name</th>
                <th style="cursor:default">Work Description</th>
                <th style="cursor:default">Order date</th>
                <th style="cursor:default">Status</th>
                <th style="cursor:default">Ratings</th>
                <th style="cursor:default">Total Amount</th>
                <th style="cursor:default">Actions</th>
            </tr>
    </thead>
    </tbody>
    <?php while($row=$result->fetch_assoc()){?>
    <tr>
        <td style="cursor:default" class="value"><?php echo $row['orderid']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['user_name']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['agent_name']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['workdesc']; ?></td>
        <td style="cursor:default" class="value"><?php echo ucfirst($row['orderdate']); ?></td>
        <td style="cursor:default" class="value"><?php echo $row['orderstatus']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['star_rating']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['total_amount']; ?></td>
        <td>
            
            <a href="edit_serproorder.php?id=<?php echo $row['orderid'];?>"><button class="action">Edit</button></a>
            <a href="delete_serproorder.php?id=<?php echo $row['orderid']; ?>" onclick="return confirm('Are you sure want to delete this order?')"><button class="action">Delete</button></a> 
        </td>
    </tr>
<?php }?>
    </tbody>
    </table>
    <?php } else { ?>
        <center><p style="font-size:2em;cursor:default">No orders found</p></center>
        <?php } ?>
        <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
    </body>
    </html>
    <?php $conn->close();?>