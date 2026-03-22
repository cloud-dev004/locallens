<?php
    session_start();
    include '../db.php';
    if(isset($_SESSION['serproid']))
    {
        $serid=$_SESSION['serproid'];
      
        echo json_encode(['login'=>true]);
        
    }
    else{
        
        echo json_encode(['login'=>false]);
        

    }
?>