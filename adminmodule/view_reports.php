<?php
include('config.php');
$query="SELECT r.resource_id,r.shopname AS resource_name,r.shopcategory AS resource_category,AVG(f.rating) AS avg_rating,COUNT(f.feedback_id) AS feedback_count 
        FROM feedback f
        INNER JOIN resources r ON f.resource_id=r.resource_id
        GROUP BY f.resource_id
        ORDER BY feedback_count DESC
        ";
        $result=mysqli_query($conn,$query);
        if(!$result){
            die('error:'.mysqli_error($conn));
        }
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reports</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            margin:0px;
            background-image:url('23.jpg');
            /* background-size:100%; */
            background-repeat:no-repeat;
        }
        table{
            width:100%;
            border-collapse:collapse;
            /* margin-bottom:20px; */
        }
        table,th,td{
            border:2px solid #ddd;
        }
        th,td{
            padding:8px 12px;
            text-align:center;
            /* opacity:0.8; */
        }
        th{
            background-color:tan;
        }
        td{
            background-color:rgb(233,229,229);
        }
        .prog{
            background-color:rgb(233,229,229);
            /* opacity:0.2; */
        }
        .btn{
            padding:6px 12px;
            background-color:red;
            color:white;
            border:none;
            cursor:pointer;
        }
        h1{
            text-align:center;
            font-size:35px;
            letter-spacing:5px;
            color:white;
            background-color:tan;
            padding:20px;
            margin-top:0px;

        }
        .btn:hover{
            background-color:darkred;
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
            .action{
            padding:10px;
            background-color:burlywood;
            color:black;
            font-weight:bold;
            font-size:14px;
            border-radius:10px;
            margin-right:10px;
        }
        .action:hover{
            background-color:magenta;
            color:white;
        }
        </style>
</head>
<body>
    <h1 style="cursor:default">Product Feedback Reports</h1>
    <table>
        <thead>
            <tr>
                <th style="cursor:default">Shop name</th>
                <th style="cursor:default">Product category</th>
                <th style="cursor:default">Average rating</th>
                <th style="cursor:default">Feedback count</th>
                <th style="cursor:default">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row=mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td style="cursor:default" class="prog"><?php echo $row['resource_name'];?></td>
                    <td style="cursor:default" class="prog"><?php echo $row['resource_category'];?></td>
                    <td style="cursor:default" class="prog"><?php echo $row['avg_rating'];?></td>
                    <td style="cursor:default" class="prog"><?php echo $row['feedback_count']; ?></td>
                    <td>
                        <a href="view_feedback.php?resource_id=<?php echo $row['resource_id']; ?>">
                        <button class="action">View Feedback</button>
            </a>
            
            </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
            </table>
            <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
            </body>
            </html>
            <?php
               mysqli_close($conn);
            ?>