<?php

header('Content_Type:application/json');
include '../db.php';
$json_data=file_get_contents("php://input");
$data=json_decode($json_data,true);
$order_id=$data['orderid'];
if($conn)
{
    $sql="UPDATE orders SET orderstatus = 'COMPLETED' WHERE orders.orderid = '$order_id';";
    $select=mysqli_query($conn,$sql);
    if($select)
    {
        echo json_encode(["status"=>"changed"]);
        exit();
    }
    else
    {
        echo json_encode(["status"=>"not"]);
        exit();
    }
}

?>