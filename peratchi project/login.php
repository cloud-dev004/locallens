<?php 

    $uname=$pwd="";
    if(isset($_POST['login']))
    {
        $conn=mysqli_connect("localhost","root","","locallens");
       
        if($_POST['choice'] == "user")
        {
            $uname=$_POST["uname"];
            $pwd=$_POST["pwd"];
            $sql="select * from customer where cus_email='$uname'";
            $select=mysqli_query($conn,$sql);
            $row=mysqli_fetch_assoc($select);
            if($row)
            {
                if($row['passwords'] == $pwd)
                {
                    session_start();
                    $_SESSION['login']= 1;
                    $_SESSION['customerid']=$row['cus_id'];
                    $_SESSION['subscribe'] = 0;
                    $path="userprofile/";
                    $filename="userprofile.html";
                    $loc=$path.$filename;
                    if($row['subscription']=='ok')
                    {
                        $_SESSION['subscribe']=1;
                    }
                    else
                    {
                        $_SESSION['subscribe']=0;
                    }
                    if(isset($_COOKIE['previouspage']))
                    {
                        $previousfileName=$_COOKIE['previouspage'];
                        header('location:'.$previousfileName);
                         exit();
                    }
                    else{
                    header("location:".$loc);
                }
                }
                
            }

        }
        if($_POST['choice']=="service")
        {
            $uname=$_POST["uname"];
            $pwd=$_POST["pwd"];
            $sql="select * from ser_pro where ser_email='$uname'";
            $select=mysqli_query($conn,$sql);
            $row=mysqli_fetch_assoc($select);
            if($row)
            {
                if($row['password']==$pwd)
                {
                    session_start();
                    $_SESSION['serproid'] = $row['ser_id'];
                    $path="serprofile/";
                    $filename="serprofile.html";
                    $loc=$path.$filename;
                    header("Location:".$loc);
                    // echo"<script>
                    //         window.location.href='../serprofile.html';
                    // <script>";
                }
            }

        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <style>
     
     /* --angle:0deg; */
    body{
            /* font-family:sans-serif; */
            background-color:black;
            color:black;
            height:100vh;
    }

.container{
    min-width:30%;
    max-width:400px;
    height:max-content;
    margin:100px auto;
    
    border-radius:15px;
    padding:30px;
    background-color:inherit;
    /* background-color:rgba(109, 106, 106); */
    opacity:1;

    color:white;
    position:relative;
    
}
.container h1{
    font-size:1.8rem;
    background:linear-gradient(to left,#cca849,#f46b45,#f46b45);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    /* animation-name:headd;
    animation-duration:1s;
    animation-delay:0;
    animation-iteration-count:infinite;
    transition:ease-in; */
    
}
/* .container1{
    /* height:fit-content;
    width:fit-content; 
    position:relative;
    margin:10px;
} */
.container::after,.container::before{
    
    content:'';
    position: absolute;
    height:100%;
    width:100%;
    background-image: conic-gradient(from 42deg ,violet,blue);
    /* background-image:conic-gradient(red,blue,green); */
    /* background-image:linear-gradient(transparent 10%,red,green,yellow) */
    top:50%;
    left:50%;
    translate:-50% -50%;
    z-index: -1;
    padding:2px;
    /* animation-name:spin;
    animation-duration:0.4s;
    animation-delay:0;
    animation-iteration-count:infinite; */
    border-radius:inherit;
}
.container::before{
    filter:blur(1.9rem);
    opacity:1;
}

.user_container{
    display:flex;
    flex-direction:column;
}
.pwd_container{
    display:flex;
    flex-direction:column;
}
.input_box{
    width:auto;
    padding:10px;
    border:0.5px solid black;
    border-radius:8px;
}
.input_box:focus{
    border:1.5px solid rgb(238,12,87);
   
}
input[type='radio']{
    /* height:50px; */
    width:15px;
    border-radius:50%;
}
input[type='radio']:selection{
    background-color:skyblue;
}
.login_btn{
    cursor:pointer;
    width:100px;
    padding:12px;
    background-color:azure;
    border:none;
    border-radius:7px;
    transform:5s;
    visibility: hidden;
}
.login_btn:hover{
    background-color:rgb(216,195,167);
    border-color:bisque;
    font-weight:bold;
    /* letter-spacing:10px; */
    /* width:150px; */
   
}
h1{
    text-align:center;
}
input[type="radio" ];
{
    /* padding:1.5em; */
    /* margin-left:4rem; */
    
}
input,label
{
    font-size: inherit;
    font-family: inherit;
}
.choosebox{
    display:flex;
    align-items:center;
    justify-content:space-evenly;
    align-items:center;
}
.reglink{
    margin-left:5px;
    margin-right:15px;
    text-decoration:none;
    color:lightpink;
    font-size:1rem;
}
@keyframes headd{
    from{background:linear-gradient(from left,#fff8dc,#00ffff);
     -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
    to{background:linear-gradient(to right,#fff8dc,#00ffff);
     -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;}
}
@keyframes spin{
    0%{--angle:0deg;}
    /* 15%{--angle:45deg;} */
    /* 25%{--angle:90deg;} */
    38%{--angle:150deg}
    /* 50%{--angle:180deg;} */
    /* 60%{--angle:220deg;} */
    75%{--angle:270deg;}
    /* 85%{--angle:320deg;} */
    100%{--angle:360deg;}
}
/* @property --angle{
    syntax:"<angle>";
    initial-value:0deg;
    inherits:false;
} */

    </style>
</head>
<body>
    <?php include 'head.html'; ?>
    <div class="container">
        
        <!-- <div class="container1"> -->
            <form method="post" action="" >
            <h1>WELCOME</h1>
            <div class="choosebox">
            <div><input type="radio" name="choice" id="rad1" value="admin">ADMIN</div>
            <div><input type="radio" name="choice" id="rad2" value="user">USER</div>
            <div><input type="radio" name="choice" id="rad3" value="service">SERVICE PROVIDER</div></div><br><br>

            <div class="user_container">
                <label class="lable1">UserName:</label><br>
                <input type="text" class="input_box" name="uname" placeholder="Enter the username" value="<?php echo $uname; ?>"></div><br><br>
                <div class="pwd_container">
                    <label class="lable1">Password:</label><br>
                    <input type="password" class="input_box" name="pwd" id="pwd" placeholder="Enter the password" ></div><br><br>
                <center><button  id="login_btn" name="login" class="login_btn">LOGIN</button></center>
                <p style="display:inline-block; font-size:1rem;">New User<a href="userregform.php" class="reglink" >Register here</a></p><p style="display:inline-block;">New Service Provider<a href="./bsc312/employee_form.php" class="reglink">Register here</a></p>
                

                    
                                

        </form>
    <!-- </div> -->
    </div>
    <script>
        
       const logbtn=document.getElementById('login_btn');
       const inputbox=document.getElementById('pwd');
        inputbox.addEventListener('input',()=>{
        const inp_len=inputbox.value.length;
        const rad1=document.getElementById('rad1').checked;
        const rad2=document.getElementById('rad2').checked;
        const rad3=document.getElementById('rad3').checked;
       if((inp_len>=8) && (rad1===true || rad2===true || rad3===true))
       {
            logbtn.style.visibility="visible";
       }
       else
       {
            logbtn.style.visibility="hidden";
        }
       });
      
      

       

    </script>
</body>
</html>