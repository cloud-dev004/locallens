<?php
include('config.php');
$sql="SELECT f.feed_id,c.cus_name AS user_name,s.ser_name AS serpro_name,
      s.occupation AS occupation,s.experience AS job_experience,
      f.star_rating,f.review
      FROM serprofeedback f
      INNER JOIN customer c ON f.cust_id=c.cus_id
      INNER JOIN ser_pro s ON f.ser_id=s.ser_id";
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
            background-color:blueviolet;
            color:white;
            text-decoration:none;
            padding:16px;
            border:1px solid black;
            border-radius:6px;
            font-size:17px;
            font-weight:bold;
        }
        .delete-btn:hover{
            background-color:white;
            color:blueviolet;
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
        <h1 style="cursor:default">Feedback from Users</h1>
        <table>
            <tr>
                <th style="cursor:default"><center>Feedback ID</center></th>
                <th style="cursor:default"><center>Customer Name</center></th>
                <th style="cursor:default"><center>Service Provider Name</center></th>
                <th style="cursor:default"><center>Occupation</center></th>
                <!-- <th>Experience</th> -->
                <th style="cursor:default"><center>Star Rating</center></th>
                <th style="cursor:default"><center>Review</center></th>
                <th style="cursor:default"><center>Action</center></th>
    </tr>
    <?php
    if(mysqli_num_rows($result)>0){
        while($row=mysqli_fetch_assoc($result)){?>
        <tr>
        <td style="cursor:default"><?php echo $row['feed_id']; ?></td>
        <td style="cursor:default"><?php echo $row['user_name']; ?></td>
        <td style="cursor:default"><?php echo $row['serpro_name']; ?></td>
        <td style="cursor:default"><?php echo ucfirst($row['occupation']); ?></td>
        <td style="cursor:default"><?php echo $row['star_rating']; ?></td>
        <td style="cursor:default"><?php echo $row['review']; ?></td>
        <td>
            
            <a href="delete_serprofeedback.php?id=<?php echo $row['feed_id']; ?>" onclick="return confirm('Are you sure want to delete this feedback column?')"><button class="delete-btn">Delete</button></a> 
        </td>
    </tr>
           <?php }
    }else{
        echo"<tr><td colspan='9'>No feedback found</td></tr>";
    }
    ?>
    </table>
    <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
</body>
</html>
