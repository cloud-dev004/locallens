<?php
    header('Content-Type:application/json');
    include '../db.php';
    $json_data=file_get_contents("php://input");
    $data=json_decode($json_data,true);
    $cus=$data['custid'];

        $qry="SELECT orderstatus,COUNT(*) AS count FROM orders where serpro_id='13' GROUP BY orderstatus";
        $select=mysqli_query($conn,$qry);
        $data=array();
        $data['label']=array();
        $data['count']=array();
        if($select)
        {
               
                // echo $select;
                while($row=mysqli_fetch_assoc($select))
                {
                    array_push($data['label'],$row['orderstatus']);
                    array_push($data['count'],intval($row['count']));
                }
                echo json_encode($data);
    }
    else{
        echo json_encode($data);
    }

   
    ?>