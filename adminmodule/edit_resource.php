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
if(isset($_GET['resource_id'])){
    $resource_id=$_GET['resource_id'];
    $stmt=$conn->prepare("SELECT * FROM resources WHERE resource_id=?");
    $stmt->bind_param("i",$resource_id);
    $stmt->execute();
    $result=$stmt->get_result();
    $resource=$result->fetch_assoc();
    $stmt->close();
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['edit_resource'])){
    // $name=$_POST['shopname'];
    // $category=$_POST['shopcategory'];
    // $type=$_POST['type'];
    $availability=$_POST['availability']?1:0;
    // $stmt=$conn->prepare("UPDATE resources SET shopname=?,shopcategory=?,availability=? WHERE resource_id=?");
    
    $stmt=$conn->prepare("UPDATE resources SET availability=? WHERE resource_id=?");
    $stmt->bind_param("ii",$availability,$resource_id);
    $stmt->execute();
    $stmt->close();
    header("Location:manage_resources.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Edit Resource</title>
        <style>
            body{
                font-family:Arial,sans-serif;
                background-image:url(CoralBackground.JPG);
            }
            h2{
                text-align:center;
                margin-top:20px;
                color:white;
                letter-spacing:5px;
                font-size:35px;

            }
            .form-container{
                width:60%;
                margin:30px auto;
                background:white;
                padding:30px;
                border-radius:10px;
                box-shadow:0 4px 8px rgba(0,0,0.1);
            }
            .form-container form{
                display:flex;
                flex-direction:column;
                gap:15px;
            }
            .form-container input,.form-container select,.form-container button{
                padding:12px;
                font-size:16px;
                border:1px solid #ddd;
                border-radius:5px;
            }
            .form-container button{
                background-color:#4CAF50;
                color:white;
                cursor:pointer;
            }
            .form-container button:hover{
                background-color:#45a049;
            }
            label{
                font-size:16px;
            }
            .back-btn{
                margin-top:30px;
                padding:12px 25px;
                background-color:#007bff;
                color:white;
                border-radius:5px;
                text-align:center;
                cursor:pointer;
                display:block;
                width:220px;
                margin-left:auto;
                margin-right:auto;
            }
            .back-btn:hover{
                background-color:#0056b3;
            }
            .checkbox-container{
                display:flex;
                align-items:center;
                gap:10px;
            }
            </style>
            </head>
            <body>
                <!-- <h1>Edit Resource</h1> -->
                <h2 style="cursor:default">Edit Orders-ID:<?php echo $resource_id;?></h2>
                <div class="form-container">
                    <form method="POST">
                        <input type="hidden" name="shopname" value="<?=$resource['shopname']?>" placeholder="resource name" required>
                        <input type="hidden" name="shopcategory" value="<?=$resource['shopcategory']?>" placeholder="resource category" required>
                        
                        <div class="checkbox-container">
                            <label>
                                <input type="checkbox" style="margin-left:20em" name="availability"<?=$resource['availability']?'checked':''?>>Available(☑:Yes,⬜:No)
                            </label>
                        </div>
                        <button type="submit" name="edit_resource">Update Resource</button>
                    </form>
                </div>
                <a href="manage_resources.php" class="back-btn" style="text-decoration:none">Back to Manage Resources</a>
        </body>
        </html>

