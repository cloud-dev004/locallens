<?php   
    session_start();
    session_destroy();
    $data=array("destroy"=>"true");
    // json_encode($data);
    echo json_encode($data);
?>