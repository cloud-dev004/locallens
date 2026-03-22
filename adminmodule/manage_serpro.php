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

if($_SERVER['REQUEST_METHOD']==="POST" && isset($_POST['edit_serpro'])){
    $ser_id=$_POST['ser_id'];
    $name=$_POST['ser_name'];
    $email=$_POST['ser_email'];
    $phone=$_POST['phone'];
    // $gender=$_POST['gender'];
    $occupation=$_POST['occupation'];
    $experience=$_POST['experience'];
    $city=$_POST['city'];
    $address=$_POST['address'];
    $pincode=$_POST['pincode'];
    $password=$_POST['password'];
    $stmt=$conn->prepare("UPDATE ser_pro SET ser_name=?,ser_email=?,phone=?,occupation=?,experience=?,city=?,address=?,pincode=? WHERE ser_id=?");
    $stmt->bind_param("ssisissii",$name,$email,$phone,$occupation,$experience,$city,$address,$pincode,$resource_id);
    $stmt->execute();
    $stmt->close();
    header("Location:manage_serpro.php");
    exit;
}
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['delete_serpro'])){
    $ser_id=$_POST['ser_id'];
    $stmt=$conn->prepare("DELETE FROM ser_pro WHERE ser_id=?");
    $stmt->bind_param("i",$ser_id);
    $stmt->execute();
    $stmt->close();
    header("Location:manage_serpro.php");
    exit;
}
$result=$conn->query("SELECT * FROM ser_pro");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Manage Service Providers</title>
        <style>
            body{
                font-family:Arial,sans-serif;
                background-image:url(FOLIAGE2.JPG);
            }
            h1{
                text-align:center;
                margin-top:20px;
                /* background-color:blueviolet; */
                color:white;
                letter-spacing:5px;
                font-size:35px;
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
                display:inline;
            }
            .btn-delete,.btn-edit{
                padding:5px 10px;
                border-radius:5px;
                opacity:0.8;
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
    <h1 style="cursor:default"> Service providers Information</h1>
    
    <table>
        <tr>
            <th style="cursor:default">ID</th>
            <th style="cursor:default">Name</th>
            <th style="cursor:default">Email</th>
            <th style="cursor:default">Phone</th>
            <th style="cursor:default">Gender</th>
            <th style="cursor:default">Occupation</th>
            <th style="cursor:default">Experience</th>
            <th style="cursor:default">City</th>
            <th style="cursor:default">Address</th>
            <th style="cursor:default">Pincode</th>
            <th style="cursor:default">Action</th>
        </tr>
        <?php while($row=$result->fetch_assoc()){?>
            <tr>
                <td style="cursor:default"><?=$row['ser_id']?></td>
                <td style="cursor:default"><?=$row['ser_name']?></td>
                <td style="cursor:default"><?=$row['ser_email']?></td>
                <td style="cursor:default"><?=$row['phone']?></td>
                <td style="cursor:default"><?=$row['gender']?></td>
                <td style="cursor:default"><?=$row['occupation']?></td>
                <td style="cursor:default"><?=$row['experience']?></td>
                <td style="cursor:default"><?=$row['city']?></td>
                <td style="cursor:default"><?=$row['address']?></td>
                <td style="cursor:default"><?=$row['pincode']?></td>
                <td>
                   
                    <form method="post">
                        <input type="hidden" name="ser_id" value="<?=$row['ser_id']?>">
                        <button type="submit" name="delete_serpro"onclick="return confirm('Are you sure want to delete this agent column? if deleted the details of the service agent in the feedback and orders section will be deleted cascadely(if present)')" class="btn-delete">Delete</button>
        </form>
        </td>
        </tr>
        <?php } ?>
        </table>
        <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
        </body>
        </html>
