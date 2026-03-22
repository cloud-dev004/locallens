<?php
include './db.php';
session_start();
echo $_SESSION['login'];
if($_SESSION['login'] == 1 && $_SERVER["REQUEST_METHOD"]=="POST")
{
        $plan=$_POST["plans"];
        $name=$_POST["NAME"];
        $email=$_POST["email"];
        $cusid=$_SESSION['customerid'];
        $sql="Select cus_email From customer where cus_id='$cusid'";
        $select=mysqli_query($conn,$sql);
        $row=mysqli_fetch_assoc($select);
        $compareemail=$row['cus_email'];
     echo $compareemail;
     echo $email;
        if($email == $compareemail)
        {
                $sql2 ="UPDATE customer SET subscription = 'ok' WHERE customer.cus_id = '$cusid'";
                if(mysqli_query($conn,$sql2))
                {
                    $_SESSION['subscribe']=1;
                    header('location:fullprofile.php');
                }
                else
                {
                    echo $conn->error;
                }
                
            
        }
        else
        {
            
        }
}

?>