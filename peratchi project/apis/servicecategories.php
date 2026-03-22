<?php
    session_start();
    include '../db.php';
    $occupation=[];
    $sql="SELECT DISTINCT occupation FROM `ser_pro`";
    $select=mysqli_query($conn,$sql);
    while($row=mysqli_fetch_assoc($select))
    {   
        $pushing=$row['occupation'];
        $pushing=ucfirst($pushing);
   
        array_push($occupation,ucfirst($pushing));
    }

   json_encode($occupation);
   echo json_encode($occupation);
?>