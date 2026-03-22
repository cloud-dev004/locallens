<?php

include '../db.php';
$json_data=file_get_contents("php://input");
$data=json_decode($json_data,true);
$orderid=$data['order'];
$sql="UPDATE orders SET orderstatus='CANCEL' WHERE orderid='$orderid'";
if(mysqli_query($conn,$sql))
{
    echo json_encode(['state'=>'success']);
}
else{
   echo json_encode(['state'=>'failure']);
}

?>