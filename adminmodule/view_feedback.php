<?php
include('config.php');
$sql="SELECT f.feedback_id,f.rating,f.quality_of_service,f.comfort,f.overall_satisfaction,f.created_at,
      c.cus_name AS user_name,r.shopname AS resource_name,r.shopcategory AS resource_category
      FROM feedback f
      INNER JOIN customer c ON f.user_id=c.cus_id
      INNER JOIN resources r ON f.resource_id=r.resource_id";
$result=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>View feedback</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background-image:url(FOLIAGE2.JPG);
            margin:20px;
        }
        h1{
            text-align:center;
            color:white;
            font-size:35px;
            letter-spacing:5px;
            /* transition:2s; */
        }
        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }
        th,td{
            border:1px solid #ddd;
            padding:8px;
            text-align:left;
        }
        th{
            background-color:black;
            color:bisque;
        }
        td{
            background-color:white;
            color:black;
            text-align:center;
        }
        .delete-btn{
            background-color:white;
            color:blueviolet;
            text-decoration:none;
            padding:16px;
            border:1px solid black;
            border-radius:6px;
            font-size:17px;
            font-weight:bold;
        }
        .delete-btn:hover{
            background-color:blueviolet;
            color:white;
            transition:0.5s;
            box-shadow:0px 4px 6px rgba(0,0,0,0.1);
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
    <body style="background-image:url(Water lilies.jpg)">
        <h1 style="cursor:default">Feedback from Customers</h1>
        <table>
            <tr>
                <th style="cursor:default">Feedback ID</th>
                <th style="cursor:default">Customer Name</th>
                <th style="cursor:default">Shop Name</th>
                <th style="cursor:default">Product Category</th>
                <th style="cursor:default">Rating</th>
                <th style="cursor:default">Quality of Product</th>
                <th style="cursor:default">Comfort</th>
                <th style="cursor:default">Overall Satisfaction</th>
                <th style="cursor:default">Created At</th>
                <th style="cursor:default">Action</th>
    </tr>
    <?php
    if(mysqli_num_rows($result)>0){
        while($row=mysqli_fetch_assoc($result)){?>
        <tr>
        <td style="cursor:default"><?php echo $row['feedback_id']; ?></td>
        <td style="cursor:default"><?php echo $row['user_name']; ?></td>
        <td style="cursor:default"><?php echo $row['resource_name']; ?></td>
        <td style="cursor:default"><?php echo ucfirst($row['resource_category']); ?></td>
        <td style="cursor:default"><?php echo $row['rating']; ?></td>
        <td style="cursor:default"><?php echo $row['quality_of_service']; ?></td>
        <td  style="cursor:default"><?php echo $row['comfort']; ?></td>
        <td style="cursor:default"><?php echo $row['overall_satisfaction']; ?></td>
        <td style="cursor:default"><?php echo $row['created_at']; ?></td>
        <td>
            
            <a href="delete_feedback.php?id=<?php echo $row['feedback_id']; ?>" onclick="return confirm('Are you sure want to delete this feedback column?')"><button class="delete-btn">Delete</button></a> 
        </td>
    </tr>
           <?php }
    }else{
        
        echo"<tr style='cursor:default'><td colspan='9'>No feedback found</td></tr>";
    }
    ?>
    </table>
    <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
</body>
</html>
