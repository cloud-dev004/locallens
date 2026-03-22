<?php
include '../db.php';

$json_data=file_get_contents("php://input");
$data=json_decode($json_data,true);
if(!$conn)
{
    die("Connection falied");

}
$searchby=$data['searchby'];
$pin=$data['pin'];
$sql="";
if($searchby!="NOT" && $pin=="NOT")
{
    $shoploc=$searchby;
    $sql="select * from resource where shoplocation='$shoploc'";
}
elseif($searchby=="NOT" && $pin!="NOT")
{
    $shoppin=$pin;
    $sql="select * from resource where shoppin='$shoppin'";
}
elseif($searchby!="NOT" && $pin!="NOT")
{
    $shoploc=$searchby;
    $shoppin=$pin;
    $sql="select * from resource where shoppin='$shoppin' AND shoplocation='$shoploc'";
}
else
{
    $sql="select * from resource";
}
$shop_data=array();
$result=mysqli_query($conn,$sql);
if(isset($result))
{
    if($result->num_rows>0)
    {
         while($row=mysqli_fetch_assoc($result))
            {
                $shop_data[]=array(
                    "shop_name"=>$row["shopname"],
                    "shop_category"=>$row["shopcategory"],
                    "shop_image"=>$row["shopname"],
                    "shop_location"=>$row["shoplocation"],
                    "shop_pincode"=>$row["shoppin"],
                    "shop_id"=>$row["resource_id"],

                );
            }
    }
    else
    {
        $shop_data[]=array(
            "message"=>"yes"
        );
        
    }
}


header('Content-Type:application/json');
echo json_encode($shop_data);
?>