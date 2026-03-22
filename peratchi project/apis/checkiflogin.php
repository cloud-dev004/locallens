<?php
    session_start();
    include '../db.php';
    if(isset($_SESSION['customerid']))
    {
       
        $custid=$_SESSION['customerid'];
        echo json_encode(['login'=>true,'serproid'=>false,'custid'=>true]);
        exit();
    }
    elseif(isset($_SESSION['serproid']))
    {
        echo json_encode(['login'=>true,'serproid'=>true,'custid'=>false]);
        exit();
    }
    else{
        $logininfo=array();
        echo json_encode(['login'=>false]);
        exit();
    }
?>