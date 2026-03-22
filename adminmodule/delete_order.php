<?php
include('config.php');
if(isset($_GET['id'])){
    $order_id=$_GET['id'];
    $delete_query="DELETE FROM orders WHERE orderid=$order_id";
    if(mysqli_query($conn,$delete_query)){
        echo"feedback deleted successfully";
    }else{
        echo"error deleting feedback:".mysqli_error($conn);
    }
}else{
    echo"invalid feedback ID.";
}
header("Location:view_orders.php");
exit();
?>
    
    
    
<!-- //     $stmt=$conn->prepare($delete_query);
//     $stmt->bind_param("i",$order_id);
//     if($stmt->execute()){
//         echo"order deleted successfully!";
//         header("Location:view_orders.php");
//         exit;
//     }else{
//         echo"error deleting order";
//     }
// }
// $conn->close();
// ?> -->