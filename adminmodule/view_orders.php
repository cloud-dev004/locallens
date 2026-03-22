<?php
include('config.php');
$query="SELECT o.order_id,u.cus_name AS user_name,r.shopcategory AS shopcategory,r.shopname AS resource_name,o.status,o.created_at,o.total_amount
        FROM res_order o
        JOIN customer u ON o.user_id=u.cus_id
        JOIN resources r ON o.resource_id=r.resource_id";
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
            /* background-image:url('77.jpg'); */
            background-color:tan;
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
            /* border-radius:15px; */
            text-align:center;
        }
        .value{
            background-color:white;
            color:black;
            /* opacity:0.8; */
            /* border-collapse:collapse; */
            /* border:2px solid black; */
            padding:20px;
            font-size:20px;
            font-weight:bold;
            text-align:center;
            transition:0.4s ease-in-out;
            /* border-radius:15px; */
        }
        .value:hover{
            background-color:blueviolet;
            color:gold;
            transform:scale(1.1);
            letter-spacing:1px; 
            border-radius:2px solid black;
            transition:1s ease-in-out;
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
            background-color:white;
            color:bisque;
            /* border-collapse:collapse; */
            /* border:2px solid black; */
            padding:20px;
            font-size:20px;
            font-weight:italic;
            text-align:center;
            border:2px solid #ddd;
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
                <th style="cursor:default">Shop name</th>
                <th style="cursor:default">Resource Type</th>
                <th style="cursor:default">Status</th>
                <th style="cursor:default">Order date</th>
                <th style="cursor:default">Total amount</th>
                <th style="cursor:default">Actions</th>
            </tr>
    </thead>
    </tbody>
    <?php while($row=$result->fetch_assoc()){?>
    <tr>
        <td style="cursor:default" class="value"><?php echo $row['order_id']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['user_name']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['resource_name']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['shopcategory']; ?></td>
        <td style="cursor:default" class="value"><?php echo ucfirst($row['status']); ?></td>
        <td style="cursor:default" class="value"><?php echo $row['created_at']; ?></td>
        <td style="cursor:default" class="value"><?php echo $row['total_amount']; ?></td>
        
        <td>
            
            <a href="edit_order.php?id=<?php echo $row['order_id'];?>"><button class="action">Edit</button></a>
            <a href="delete_order.php?id=<?php echo $row['order_id']; ?>" onclick="return confirm('Are you sure want to delete this order column?')"><button class="action">Delete</button></a> 
        </td>
    </tr>
<?php }?>
    </tbody>
    </table>
    <?php } else { ?>
        <center><p style="font-size:2em;cursor:default;">No orders found</p></center>
        <?php } ?>
        <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
    </body>
    </html>
    <?php $conn->close();?>