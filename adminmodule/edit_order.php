<?php
include('config.php');
if(isset($_GET['id'])){
    $order_id=$_GET['id'];
    $query="SELECT * FROM res_order WHERE order_id=?";
    $stmt=$conn->prepare($query);
    $stmt->bind_param("i",$order_id);
    $stmt->execute();
    $result=$stmt->get_result();
    if($result->num_rows==1){
        $order=$result->fetch_assoc();
    }else{
        echo"order not found";
        exit;
    }
}
if(isset($_POST['update'])){
    $status=$_POST['status'];
    // $total_amount=$_POST['total_amount'];
    // $update_query="UPDATE res_order SET status=?,total_amount=? WHERE order_id=?";
    
    $update_query="UPDATE res_order SET status=? WHERE order_id=?";
    $update_stmt=$conn->prepare($update_query);
    $update_stmt->bind_param("si",$status,$order_id);
    if($update_stmt->execute())
    {
        echo"order updated successfully!";
        header("Location:view_orders.php");
        exit;

    }else{
        echo"error updating order.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Edit order</title>
        <style>
            body{
                font-family:Arial,sans-serif;
                margin:20px;
                background-image:url('17.jpg');
            }
            h2{
                color:#333;
                text-align:center;
                color:black;
                letter-spacing:5px;
                font-size:35px;
                margin-bottom:2em;
            }
            form{
                max-width:500px;
                margin:20px auto;
            }
            input[type="number"],select{
                width:100%;
                padding:8px;
                margin:8px 0;
            }
            input[type="submit"]{
                background-color:#28a745;
                color:white;
                padding:10px 15px;
                border:none;
                cursor:pointer;
            }
            input[type="submit"]:hover{
                background-color:#218838;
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
        <h2>Edit Orders-ID:<?php echo $order_id;?></h2>
        <form action="edit_order.php?id=<?php echo $order_id;?>" method="post">
        <label for="status" style="font-weight:bold;font-size:30px;color:gold">order status:</label>
        <select name="status" id="status" style="padding:17px;border-radius:10px;font-size:20px;" >
            <option value="pending" <?php if($order['status']=='pending') echo 'selected'; ?>>Pending</option>
            <option value="completed" <?php if($order['status']=='completed') echo 'selected'; ?>>Completed</option>
            <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
        </select><br>
        <!-- <label for="total_amount" style="font-weight:bold;font-size:30px;color:gold">Total amount:</label> -->
        <input type="hidden" name="total_amount" id="total_amount"><br><br>
        <center><input type="submit" name="update" value="update order" style="border-radius:10px;padding:17px;font-size:17px;"></center>
        </form>
        <a href="view_orders.php" class="back-btn" style="text-decoration:none;">back to order table</a>
        <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
        </body>
        </html>
        <?php $conn->close(); ?>
