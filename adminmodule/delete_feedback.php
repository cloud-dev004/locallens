<?php
include('config.php');
if(isset($_GET['id'])){
    $feedback_id=$_GET['id'];
    $sql="DELETE FROM feedback WHERE feedback_id=$feedback_id";
    if(mysqli_query($conn,$sql)){
        echo"feedback deleted successfully";
    }else{
        echo"error deleting feedback:".mysqli_error($conn);
    }
}else{
    echo"invalid feedback ID.";
}
header("Location:view_feedback.php");
exit();
?>