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

if($_SERVER['REQUEST_METHOD']==="POST" && isset($_POST['edit_resource'])){
    $resource_id=$_POST['resource_id'];
    // $name=$_POST['shopname'];
    // $category=$_POST['category'];
    // $type=$_POST['type'];
    $availability=$_POST['availability']?1:0;
    $stmt=$conn->prepare("UPDATE resources SET availability=? WHERE resource_id=?");
    $stmt->bind_param("ii",$availability,$resource_id);
    $stmt->execute();
    $stmt->close();
    header("Location:manage_resources.php");
    exit;
}
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['delete_resource'])){
    $resource_id=$_POST['resource_id'];
    $stmt=$conn->prepare("DELETE FROM resources WHERE resource_id=?");
    $stmt->bind_param("i",$resource_id);
    $stmt->execute();
    $stmt->close();
    header("Location:manage_resources.php");
    exit;
}
$result=$conn->query("SELECT * FROM resources");
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Manage Resources</title>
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
    <h1 style="cursor:default">Manage resources</h1>
    
    <table>
        <tr>
            <th style="cursor:default">ID</th>
            <th style="cursor:default">Shopname</th>
            <th style="cursor:default">shopCategory</th>
            <!-- <th>Type</th> -->
            <th style="cursor:default">Availability</th>
            <th style="cursor:default">Created At</th>
            <th style="cursor:default">Actions</th>
        </tr>
        <?php while($row=$result->fetch_assoc()){?>
            <tr>
                <td style="cursor:default"><?=$row['resource_id']?></td>
                <td style="cursor:default"><?=$row['shopname']?></td>
                <td style="cursor:default"><?=$row['shopcategory']?></td>
               
                <td style="cursor:default"><?=$row['availability']?'Yes':'No'?></td>
                <td style="cursor:default"><?=$row['created_at']?></td>
                <td>
                    <form action="edit_resource.php" method="GET">
                        <input type="hidden" name="resource_id" value="<?=$row['resource_id']?>">
                        <button type="submit" class="btn-edit">Edit</button>
                    </form>
                    <form method="post">
                        <input type="hidden" name="resource_id" value="<?=$row['resource_id']?>">
                        <button type="submit" name="delete_resource" onclick="return confirm('Are you sure want to delete this resource column?')" class="btn-delete">Delete</button>
        </form>
        </td>
        </tr>
        <?php } ?>
        </table>
        <a href="admin_dashboard.php" class="back-btn" style="text-decoration:none">back to dashboard</a>
        </body>
        </html>
