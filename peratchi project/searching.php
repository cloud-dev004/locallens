<?php
        include 'db.php';
        session_start();
        // echo $_SESSION['customerid'];
        $city=strtoupper($_COOKIE['city']);
        $jobcategory=strtoupper($_COOKIE['jobcategory']);
        $sql="select * from ser_pro where city='$city' AND occupation='$jobcategory'";
        $select=mysqli_query($conn,$sql);
?>
<?php 

$uname=$pwd="";
if(isset($_POST['login']))
{
        $conn=mysqli_connect("localhost","root","","locallens");
        $uname=$_POST["uname"];
        $pwd=$_POST["pwd"];
        $sql="select * from customer where cus_email='$uname'";
        $select=mysqli_query($conn,$sql);
        $row=mysqli_fetch_assoc($select);
        if($row)
        {
            if($row['passwords'] == $pwd)
            {
                // session_start();
                session_start();
                    $_SESSION['login']= 1;
                    $_SESSION['customerid']=$row['cus_id'];
                    $_SESSION['subscribe'] = "Not";

                    if($row['subscription']=='ok')
                    {
                        $_SESSION['subscribe']=1;
                    }
                    else
                    {
                        $_SESSION['subscribe']=0;
                    }
                header('location:searching.php');
            }
            
        }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalLens</title>
    <style>
                /*header styles*/
                :root{
                    --madder:#A31621;
                    --snow:#FCF7F8;
                    --desertsand:#F87060;
                    --darkblue:#102542;
                }
                
                .head
            {
                margin:0;
                padding:0;
                display:flex;
                flex-wrap: wrap;
                justify-content: space-between;
                align-items: center; 
                color:var(--snow);
                background-color:var(--madder);
                z-index:1;
                position:sticky;
                top:0px;
                box-shadow:7px 2px 10px white;
                margin-top:0px;
                padding:10px;
                margin-bottom:2px;
            }
            .head h1
            {
                font-size: 2.1rem;
                margin-left: 0.4em;
                font-style: italic;
                font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
                flex-grow: 2;
                flex-shrink: 1;
            }
            .navigationbar
            {
                display:flex;
                
                justify-content: space-evenly; 
                flex-wrap: wrap;
                
                    min-width: auto;
                    flex-grow:1;
                    flex-shrink: 2;
                    
            }
            .navigationbar li{
                
                list-style: none;
                flex-grow: 1;
                
            }
            .navigationbar  li a
            {
                    text-decoration: none;
                    font-weight: 900;
                    color:inherit;
            }
            .navigationbar li a:hover
            {
                    color:rgb(241, 185, 54);
                    text-decoration:underline;
                    
                    
            }
        body
        {
            /* background-color:rgba(180, 190, 89, 0.692); */
            background-color:black;
            color:white;
            height:max-content;
            font-family:'Courier New', Courier, monospace;
            margin-left:0px;
            margin-right:0px;
            margin-top:2px;
        }
        .card{
           
            width:300px;
            height:300px;
            margin:auto;
            text-align:center;
            background-color:white;
            padding:4px;
            /* border:1px groove white; */
            border-radius:9px;
            color:black;
            box-shadow: inset -2px -2px 9px grey,
                        inset 2px 2px 9px grey;
        }
        .title
        {
            color:grey;
            font-size:18px;
        }
        .card button{
            border:none;
            outline:0;
            display:inline-block;
            padding:8px;
            color:white;
            /* border:1px; */
            background-color:#000;
            text-align:center;
            cursor:pointer;
            width:90%;
            font-size:18px;
            transition:0.8s;

        }
        a{
            text-decoration:none;
            font-size:22px;
            color:black;
        }
       .card button:hover,.card a:hover{
            
            
            letter-spacing:8px;
            font-weight:bold;
            
          
        }
        .card img{
            min-height:100px;
            max-height:100px;
            min-width:100px;
            border:1px solid red;
            align-self:center;
            margin-top:10px;
        }
        /* //grid */

        #result_container{
           
            display:grid;
            margin:0 auto;
            grid-template-columns:repeat(auto-fill,minmax(200px,300px));
            row-gap: 20px;
            column-gap:10px;
            justify-content: space-evenly;
            align-items:center;
           
            padding-top:30px;
            padding-bottom:30px;
            
        }
        #result_container::-webkit-scrollbar{
            width:20px;
        }

        /*loginpage*/

        .container{
    min-width:30%;
    max-width:400px;
    height:max-content;
    margin:100px auto;
    display:none;
    border-radius:15px;
    padding:30px;
    background-color:inherit;
    opacity:1;
    color:white;
    position:relative;
    
}
.container h1{
    font-size:1.8rem;
    background:linear-gradient(to left,#cca849,#f46b45,#f46b45);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
      
}
.container::after,.container::before{
    
    content:'';
    position: absolute;
    height:100%;
    width:100%;
    background-image: conic-gradient(from 42deg ,violet,blue);
    top:50%;
    left:50%;
    translate:-50% -50%;
    z-index: -1;
    padding:2px;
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
    75%{--angle:270deg;}
    100%{--angle:360deg;}
}
.main{
    display:block;
}
</style>
</head>
<body>
<div id="main" style="display:block;">
<nav class="head">
        <h1>LocalLens</h1>
        <ul class="navigationbar">
                <li><a href="./firstpage.php" class="firstlink">HOME</a></li>
                <li><a href="">ABOUT US</a></li>
                <li><a href="">CONTACT US</a></li>
                <li><a href="./login.php" class="lastlink" style="font-size:inherit;">LOGIN</a></li>
        </ul>
    </nav>
   <section  > <center> <div style="position:sticky;left:50%;top:0px;"><h2 ><?php echo strtoupper($_COOKIE["jobcategory"]).'S';?></h2></div></center>
   <div  id="result_container" style="overflow-y:scroll;">
   <?php while($row=mysqli_fetch_assoc($select)){ ?>
         
        <div class="card">
            <img src="" alt="john" width="100" height="100"> 
            <h1><?php echo $row["ser_name"]; ?></h1>       
            <p class="title"><?php echo strtoupper($row["occupation"]); ?></p>
            <p><?php echo $row["city"] ?></p>
            <p><button  class="view"  name="view" data-id="<?php echo $row['ser_id'];?>">View</button></p>
   </div>
   <?php }
   if(!isset($select))
   {?>
       <center> <h1>No user found</h1>    </center>
   <?php } ?></div>
   </section>
   </div>

   

   <div class="container" id="log">
           <form method="post" action="" >
            <h1>LOGIN</h1>
            <br><br>
            <div class="user_container">
                <label class="lable1">UserName:</label><br>
                <input type="text" class="input_box" name="uname" placeholder="Enter the username" value="<?php echo $uname; ?>"></div><br><br>
                <div class="pwd_container">
                    <label class="lable1">Password:</label><br>
                    <input type="password" class="input_box" name="pwd" id="pwd" placeholder="Enter the password" ></div><br><br>
                <center><button  id="login_btn" name="login" class="login_btn">LOGIN</button></center>
                <p style="display:inline-block; font-size:1rem;">New User<a href="userregform.php" class="reglink" >Register here</a></p><p style="display:inline-block;">New Service Provider<a href="./bsc312/employee_form.php" class="reglink">Register here</a></p>
        </form>
    </div>



   <script language="javascript">
        function setCookie(name,value,days)
        {
            var expires="";
            if (days) {
                var date=new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 1000));
                expires=";expires=" + date.toUTCString();
          }
          document.cookie=name + "=" + (value || "") + expires + ";path=/";
          return true;
        }


        document.querySelectorAll('.view').forEach(button =>{
            button.addEventListener("click",function(){
                let profileid=this.getAttribute("data-id");
                setCookie("ID",profileid,7);
                checkinglogin();
            })
        });
     
        
        function checkinglogin()
        {
           
            fetch('./apis/checkiflogin.php').then(response=>response.json())
            .then(data=>{
                    console.log(data.login);
                    if(data.login == false || data.custid == false) 
                    {
                        confirm("Please login to View your profile");
                        console.log(document.getElementById('main'));
                        document.getElementById('main').style.display='none';
                        document.getElementById('log').style.display='block';
                    
                    }
                    else{
                        document.getElementById('log').style.display='none';
                        window.location.href='./fullprofile.php';
                    }
                    
        });
        }




        //login animation
        const logbtn=document.getElementById('login_btn');
       const inputbox=document.getElementById('pwd');
        inputbox.addEventListener('input',()=>{
        const inp_len=inputbox.value.length;
        
        if((inp_len>=8))
       {
            logbtn.style.visibility="visible";
       }
       else
       {
            logbtn.style.visibility="hidden";
        }
       });




//        document.addEventListener('DOMContentLoaded',()=>{fetchAndInclude('headwrapper','./title/mainhead.html')})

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
            else if(data.login==true && data.serproid==true)
            {
                const link=document.querySelector('.lastlink');
                link.href='./serprofile/serProfile.html';
                link.innerText='SERVICE PROVIDER PROFILE';
            }



            });
}
   </script>
</body>
</html>