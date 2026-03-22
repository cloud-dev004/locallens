<?php 
        session_start();
        if(isset($_POST['login']))
        {
        if(isset($_SERVER['HTTP_REFERER']))
        {
            $previouspageurl=$_SERVER['HTTP_REFERER'];
            $parseurl=parse_url($previouspageurl);
            $path=$parseurl['path'];
            $previousfileName=basename($path);
            setcookie("previouspage",$previousfileName,time()+36000);
            header('location:login.php');
        }
        }
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LocalLens-Home</title>
    <link rel="stylesheet" href="./title/mainhead.css"/>
    <link rel="stylesheet" href="./title/mainfooter.css"/>
    <style>
        *{
            font-family:'Times New Roman', Times, serif ;
            box-sizing: content-box;
            padding:0;
            margin:0;
        }
        body{
            margin-left:0px;
            margin-right:0px;
            margin-top:2px;
            margin-bottom:0px;
            background-color:var(--snow);
          
        }
        #welcome{
            
            /* flex-grow:1; */
            width:50%;
            padding:20px;
            
        }
        #aboutus{
            /* flex-grow:1; */
            width:50%;
        
        }
        #welcome,#shopresources{
            margin-top:8px;
            border-right:2px solid white;
        }
        #welcome,#aboutus,#explore{
            text-align:center;
            /* background-color:rgba(107,136,58,0.432); */
            padding:1.4em 0px;
            /* margin-left:10px;
            margin-right:10px; */
            margin:0.2em;
        }
        #welcome{
            
            /* flex-grow:1; */
            width:50%;
            padding:20px;
            
        }
        #aboutus{
            /* flex-grow:1; */
            width:50%;
        
        }
        #welcome h2,#aboutus h2,#explore h3{
            text-shadow:1.5px 1.5px white;
        }
        #welcome p{
            font-size:1.5rem;
            font-family:'Times New Roman', Times, serif;
        }

        #aboutus p{
            padding:0px 1.3em;
            font-size:1.5rem;
            font-family: 'Times New Roman', Times, serif;
        }
        #explore{
            margin-bottom:20px;
        }
        #explore button{
            background-color:rgba(123,148,79,0.856);
            color:white;
            padding:0.8rem;
            width:15%;
            border-radius:19px;
            border:1.9px solid white;
            font-size:1.2rem;
            transition:0.5s;
            text-shadow:0.2px 0.1px white;
            font-family:inherit;
            font-weight:700;
            letter-spacing:2.5px;

        }
        #explore button:hover{
            background-color:cornsilk;
            color:black;
            box-shadow:8px 5px rgba(123,148,79,0.856);

        }
        
        #profilepict{
            display:flex;
            flex-direction: row;
            flex-wrap: wrap;
            gap:8px;
           
            padding:1.4em 0px;
            margin-left:10px;
            margin-right:10px;
            
        }
        #profilepict img{
          
            border:1px;
            text-align: center;
            flex-grow:1;
            border:none;
            border-radius:8px;
            background-color:var(--desertsand);
        }
        /*header styles*/
        
        /*FININS*/
        .founder{
            height:fit-content;
           
            /* border:2px solid black; */
           
        }
        .founderpro{
            width:100%;
            /* position:relative; */
            display:flex;
            justify-content:space-around;
            align-content:center;
            align-items: center;
            margin-bottom:30px;
            /* border:2px solid white; */
            flex-wrap:wrap;
           
        }
        .founderpic{

            min-width:200px;
            width:200px;
            /* min-height:100px; */
            height:200px;
            /* border:1px solid black; */
            border-radius:50%;
            flex-basis:20%;
            /* position:absolute;
            left:70px; */
            
           
        }
        .founderpic img{
            height:100%;
            width:100%;
            border-radius:50%;

        }
        .founderdet{
            /* position:absolute; */
            /* top:100px; */
            /* right:100px;  */
            /* /* top:90px; */
            flex-basis:60%;
           
        }
       
        /*resource styles*/
        .resource-container{
            /* border:2px solid red; */
        }
        .resources{
                display:grid;
                grid-template-columns:repeat(auto-fill,minmax(200px,18%));
                /* grid-template-rows:repeat(auto-fill,minmax(1fr,2fr)); */
                /* place-content:center; */
                gap:15px;
                justify-content:center;
                /* padding-left:20px; */
                margin-bottom:20px;
                
        }
        .res-box{
            display:flex;
            flex-direction:column;
            justify-content:space-evenly;
            align-items:center;
            border:1px groove ;
            /* border-style:; */
            padding:2px;
            height:250px;
            
            box-shadow: inset -2px -2px 4px grey,
                        inset 2px 2px 4px grey;
        }
        .res-box:hover{
            box-shadow: inset -3px -3px 9px grey,
                        inset 3px 3px 9px grey;
        }
        .res-box p{
            font-size:1.2rem;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color:black;
            font-weight:500;
            text-align:center;
        }
        .res-box img{
            /* width:200px; */
            height:100px;
            width:100px;
            /* height:50%; */
            border-radius:50%;
        }
        .resources a{
            text-decoration:none;
        }
        .welwrapper{
            display:flex;
            background-color:var(--desertsand);
            flex-wrap:nowrap;
            
            
        }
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



    <div class="welwrapper">
    <section id="welcome">
        <h1>Welcome To The New Era</h1><br>
        <p>Is is difficult to seeking the local service provider? Don't Worry!!! Here we help you to locate the service provider near by your location</p>
    </section>
    <section id="aboutus">
        <h1>About us</h1><br>
        <p>We are the leading service allotment organization. We are both profitable for the customer in the way of reducing the mediator fees for each worker allotment for your work and there also profit for the service provider to get more orders...</p>
    </section></div>
    <section id="profilepict">
        <img src="AG00038_.GIF" alt="Achivements here" width="200" height="200">
        <img alt="Achivements here" width="200" height="200">
        <img alt="Achivements here" width="200" height="200">
        <img alt="Achivements here" width="200" height="200">
        <img alt="Achivements here" width="200" height="200">
        <img alt="Achivements here" width="200" height="200">
       
    </section>
    <br>
   

    
    <section id="shopresources">
        <div class="resource-container">
                <center><h1>Find your nearest shops and dealers</h1></center><br>
                <div class="resources">
                <a href="resourcesearch.html">
                    <div class="res-box">
                        <img src="car.jpg" alt="image here"/>
                        <p>Electronics & Applicances</p>
                       
                    </div>
                </a>
                <a href="resourcesearch.html">
                    <div class="res-box">
                        <img src="car.jpg" alt="image here"/>
                        <p>Furniture & readymades</p>
                     
                    </div>
                </a>
                <a href="resourcesearch.html">    
                    <div class="res-box">
                        <img src="car.jpg" alt="image here"/>
                        <p>Hotels and resorts</p>
                        
                    </div>
                </a>
                <a href="resourcesearch.html">
                <div class="res-box">
                        <img src="car.jpg" alt="image here"/>
                        <p>Super Market</p>
                     
                    </div>
                </a>
                <a href="resourcesearch.html">   
                  <div class="res-box">
                        <img src="car.jpg" alt="image here"/>
                        <p>Hyper Market</p>
                        
                    </div>
                </a>
                </div>
        </div>
    </section>


    <section id="explore">
        <h3>let's start our journey here!!!</h3>
        <a href="userexplorepage.html" style="text-decoration:none;color:inherit;"><button>Explore</button></a>
    </section>
    <section class="founder">
            <center><h1 style="letter-spacing:5px; font-family: Arial, Helvetica, sans-serif; text-decoration:underline;">FOUNDERS & DEVELOPERS</h1></center><br><br>
            <div class="founderpro">
                <div class="founderpic"><img src="Car.jpg"/></div>
                <div class="founderdet" style="margin-right:50px;">
                    <h1>Peratchi Manikandan</h1>
                    <p>UG student of St.Xavier's College.<br>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti magni, possimus repudiandae eum obcaecati inventore deleniti rem ut quaerat blanditiis commodi repellat ipsum accusamus excepturi reiciendis molestiae sed fuga aliquam?</p>
                </div>
            </div>
            <div class="founderpro">
                <div class="founderdet" style="margin-left:50px;">
                    <h1>G BALAJI</h1>
                    <p>UG student of St.Xavier's College.<br>Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti magni, possimus repudiandae eum obcaecati inventore deleniti rem ut quaerat blanditiis commodi repellat ipsum accusamus excepturi reiciendis molestiae sed fuga aliquam?</p>
                </div>
                <div class="founderpic"><img src="Car.jpg"/></div>
            </div>
    </section>
    <span id="footwrapper">

    </span>
    <script language="javascript">
        function setCookie(name,value,days)
        {
            var expires="";
            if (days) {
                var date=new Date();
                date.setTime(date.getTime() + (days * 24 * 60 * 1000));
                expires=";expires=" + date.toUTCstring();
          }
          document.cookie=name + "=" + (value || "") + expires + ";path=/";
        }




        //header
        // document.addEventListener('DOMContentLoaded',()=>{fetchAndInclude('headwrapper','title/mainhead.html')})
        // document.addEventListener('DOMContentLoaded',()=>{fetchAndInclude('footwrapper','title/mainfooter.html')})
        //header include function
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
                
        //         changelinks();
        //     }
        //     catch(error)
        //     {
        //         console.log('Error fetchin or include header:',error);
        //     }
        // }
       // document.addEventListener('DOMContentLoaded',changelinks());
        //to change the login or profile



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