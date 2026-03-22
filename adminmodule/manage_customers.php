<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location:admin_login.html");
    exit;
}
$conn=new mysqli('localhost','root','','local');
if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}

// if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit_user'])){
//     $user_id=$_POST['cus_id'];
//     $username=$_POST['cus_name'];
//     $email=$_POST['cus_email'];
//     $phone=$_POST['phone'];
//     $gender=$_POST['gender'];
//     $age=$_POST['age'];
//     $city=$_POST['city'];
//     $stmt=$conn->prepare("UPDATE customer SET cus_name=?,cus_email=?,phone=?,gender=?,age=?,city=? WHERE cus_id=?");
//     $stmt->bind_param("ssiisis",$username,$email,$user_id,$phone,$gender,$age,$city);
//     $stmt->execute();
//     $stmt->close();
//     header("Location:manage_users.php");
//     exit;
// }

if($_SERVER['REQUEST_METHOD']==="POST" && isset($_POST['delete_user'])){
    $user_id=$_POST['cus_id'];
    $stmt=$conn->prepare("DELETE FROM customer WHERE cus_id=?");
    $stmt->bind_param("i",$user_id);
    $stmt->execute();
    $stmt->close();
    header("Location:manage_customers.php");
    exit;
}

$result=$conn->query("SELECT * FROM customer");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage users</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background-image:url(FOLIAGE2.JPG);
        }
        h1{
            text-align:center;
            /* margin-top:-2px; */
            /* background-color:blueviolet; */
            color:white;
            letter-spacing:5px;
            font-size:35px;
            padding-top:10px;
            padding-bottom:10px;

        }
        table{
            width:80%;
            margin:20px auto;
            border-collapse:collapse;
            background:white;
        }
        th,td{
            padding:10px;
            text-align:center;
            border:1px solid #ddd;
        }
        th{
            background-color:#333;
            color:white;
        }
        form{
            /* display:inline; */
        }
        .btn-delete,.btn-edit{
            padding:5px 10px;
            border-radius:5px;
            cursor:pointer;
        }
        .btn-delete{
            background-color:#e74c3c;
            color:white;
        }
        .btn-delete:hover{
            background-color:#c0392b;
        }
        .btn-edit{
            background-color:#3498db;
            color:white;
        }
        .btn-edit:hover{
            background-color:#2980b9;
        }
        .back-btn{
            margin-top:20px;
            padding:10px 20px;
            background-color:#007bff;
            color:white;
            border-radius:5px;
            text-align:center;
            cursor:pointer;
            text-decoration:none;
            /* display:block; */
            width:200px;
            margin-left:auto;
            margin-right:auto;
        }
        .back-btn:hover{
            background-color:#0057b3;
        }
        /* .back-btn{
            text-decoration:none;
        } */
        </style>
    </head>
<body>
    <h1 style="cursor:default">Manage Customer</h1>
   
       <table>
        <thead>
            <tr>
                <th style="cursor:default">Customer ID</th>
                <th style="cursor:default">Customer Name</th>
                <th style="cursor:default">Email</th>
                <th style="cursor:default">Phone number</th>
                <th style="cursor:default">Gender</th>
                <th style="cursor:default">Age</th>
                <th style="cursor:default">Address</th>
                <th style="cursor:default">Action</th>
    </tr>
    </thead>
    <?php while($row=$result->fetch_assoc()): ?>
        <tr>
            <td style="cursor:default"><?php echo $row['cus_id']; ?></td>
            <td style="cursor:default"><?php echo $row['cus_name']; ?></td>
            <td style="cursor:default"><?php echo $row['cus_email']; ?></td>
            <td style="cursor:default"><?php echo $row['phone']; ?></td>
            <td style="cursor:default"><?php echo $row['gender']; ?></td>
            <td style="cursor:default"><?php echo $row['age']; ?></td>
            <td style="cursor:default"><?php echo $row['city']; ?></td>
            <td>
                <form method="POST" style="display:inline">
                <input type="hidden" name="cus_id" value="<?php echo $row['cus_id']; ?>">
                <button type="submit" name="delete_user" onclick="return confirm('Are you sure want to delete this customer column? if deleted the details of the customer in the feedback and orders section will be deleted cascadely(if present)')" class="btn-delete" >Delete</button>
    </form>
    
    </td>
    </tr>
    <?php endwhile; ?>
    </tbody>
    </table>
    <a href="admin_dashboard.php"  style="text-decoration:none">
        <div class="back-btn">Back to dashboard</div>
    </a>
    </body>
    </html>