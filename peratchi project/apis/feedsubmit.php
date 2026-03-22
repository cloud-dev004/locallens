<?php 
header('Content_Type:application/json');
include '../db.php';
$json_data=file_get_contents("php://input");
$data=json_decode($json_data,true);
if($conn)
{
if($data)
{
    $serid=$data['serid'];
    $custid=$data['custid'];
    $orderid=$data['orderid'];
    $star=$data['star'];
    $review=$data['review'];

    $sql="INSERT INTO serprofeedback(cust_id,ser_id,order_id,star_rating,review)VALUES('$custid','$serid','$orderid','$star','$review')";
    if(mysqli_query($conn,$sql))
    {
        
        echo json_encode(['success'=>true]);
    }
    else
    {
           echo json_encode(['success'=>false]);
    }
    
}
else{

    echo json_encode(['success'=>false]);
}
}
?>