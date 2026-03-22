<?php 
    include 'db.php';
    session_start();
    $ser_id=$_COOKIE['ID'];
    $cus_id=$_SESSION['customerid'];
    // $_session['subscribe']=1;
    // echo $_SESSION['subscribe'];
    $sql="select * from ser_pro where ser_id='$ser_id'";
    $select=mysqli_query($conn,$sql);
    $row=mysqli_query($conn,$sql);
    $row=mysqli_fetch_assoc($select);
    if(isset($_POST['book']))
    {
        $work_desc=$_POST['workdesc'];
        if($_SESSION['subscribe'] == 1)
        {

                $sql="Insert into orders(customer_id,serpro_id,workdesc,orderstatus)VALUES('$cus_id','$ser_id','$work_desc','PENDING')";
                if(mysqli_query($conn,$sql))
                {
                    $path="userprofile/";
                    $filename="UserProfile.html";
                    $loc=$path.$filename;
                    header("Location:".$loc);
                    
                }
                else
                {
                    echo"booking not accepted";
                }
        }
        else
        {
           echo "<script>
              
           alert('Subscribe to book orders');
           
            
           </script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOCALLENS</title>
    <link rel="stylesheet" href="./title/mainhead.css"/>
    <style>

        body{
            font-size:1.3rem;
            background-color:rgba(180, 190, 89, 0.692);
            font-family:'Courier New', Courier, monospace;
            margin-left:0px;
            margin-right:0px;
            margin-top:2px;
         }
         .container{
            border: 2px solid black;
            width:40%;
            position:relative;
            /* z-index:1; */
            top:150px;
            left:350px;
            min-height:500px;
            max-height:fit-content;
            min-width: 600px;
            max-width:600px;
            padding:20px;
            background-color:white;
            opacity:0.8;
            margin-bottom:100px;
         }
         .details{
            display:flex;
            flex-direction:column;
            align-items:flex-start;
            justify-content:center;
            margin-left:50px;
         }
         .details p{
            align-self:flex-start;
         }
         .group1{
            font-family:verdana,Geneva,Tahoma,sans-serif;
         }
         .img_container{
            background-color:white;
            /* opacity:0.8; */
            min-height:150px;
            max-height:fit-content;
            min-width:150px;
            max-width:100px;
            border:2px solid black;
            border-radius:80px;
            text-align:center;
            position:absolute;
            z-index:-1;
            top:-70px;
            left:500px;
         }
         .details button{
            align-self:center;
            width:120px;
            padding:10px;
            font-size:1rem;
            font-style:italic;
            font-weight:700;
            background-color:black;
            color:white;
            opacity:0.9;
            margin-bottom:10px;
         }
         .details textarea{
            padding:10px;
            width:80%;
            border:1.5px solid black;
            font-size:inherit;
         }
         .deatils textarea:focus{
            border:2px;
         }
         a{
            text-decoration:none;
            color:white;
         }
          /*header styles*/
        
    </style>
</head>
<body>
    
<nav class="head">
        <h1>LocalLens</h1>
        <ul class="navigationbar">
                <li><a href="./firstpage.php" class="firstlink">HOME</a></li>
                <li><a href="">ABOUT US</a></li>
                <li><a href="">CONTACT US</a></li>
                <li><a href="./login.php" class="lastlink" style="font-size:inherit;">LOGIN</a></li>
        </ul>
    </nav>








    <div class="container">
    
        <img src="AG00038_.GIF" alt="image here" class="img_container">
        <h2>NAME:<?php echo $row['ser_name'];?></h2><br>
        <form method="post">
                <div class="details">
                    <p><span class="group1">Servide provider ID:</span><span class="group2"><?php echo $row['ser_id']; ?></span></p>
                    <p><span class="group1">Gender:</span><span class="group2"><?php echo $row['gender']; ?></span></p>
                    <p><span class="group1">Occupation:</span><span class="group2"><?php echo $row['occupation']; ?></span></p>
                    <p><span class="group1">Experience:</span><span class="group2"><?php echo $row['experience']; ?></span></p>
                    <p><span class="group1">Native city:</span><span class="group2"><?php echo $row['city']; ?></span></p>
                     
                    <?php if($_SESSION['subscribe'] == 1)
                    {?>
                        
                        <p>WorkDescription:</p>
                        <p style="width:100%;"><textarea  name="workdesc"></textarea></p>
                        <button name="book">BOOK</button>
                     <?php
                     } 
                     else{ ?>
                        
                        <p><button><a href="./subscription.html" >Subscribe</a></button></p>
                    
                    <?php }?>
                   
                </div>
        </form>
    </div>
           
    



    <script>
//          document.addEventListener('DOMContentLoaded',()=>{fetchAndInclude('headwrapper','./title/mainhead.html')})

// //header include function
// async function fetchAndInclude(targetId,url){
//     try{
//         const response=await fetch(url);
//         if(!response.ok)
//         {
//             throw new Error('http error!');
//         }
//         const html=await response.text();
//         console.log(html);
//         document.getElementById(targetId).innerHTML=html;
//     }
//     catch(error)
//     {
//         console.log('Error fetchin or include header:',error);
//     }
// }









document.addEventListener('DOMContentLoaded',()=>{changelinks()});



function changelinks()
{
    console.log("changelinks");
        fetch('./apis/checkiflogin.php').then(response=>response.json()).then(data=>{

            console.log(data);
            if(data.login==true && data.custid==true)
            {
                const link=document.querySelector('.lastlink');
                link.href='./userprofile/UserProfile.html';
                link.innerText='PROFILE';
            }




            });
}
    </script>
</body>
</html>