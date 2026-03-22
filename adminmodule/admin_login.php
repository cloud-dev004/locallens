<?php
session_start();
$conn=new mysqli('localhost','root','','local');
if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $query="SELECT * FROM admins WHERE username= ?";
    $stmt=$conn->prepare($query);
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result=$stmt->get_result();
    if($result->num_rows===1)
    {
        $admin=$result->fetch_assoc();
        if(password_verify($password,$admin['password']))
        {
            $_SESSION['admin_id']=$admin['admin_id'];
            $_SESSION['username']=$admin['username'];
            header("Location:admin_dashboard.php");
            exit;
        }else{
            echo"invalid password.";
        }
    }else{
        echo"invalid username.";
}
$stmt->close();
}
$conn->close();
?>