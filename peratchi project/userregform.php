<?php
$conn=mysqli_connect('localhost','root','','locallens');
$occupation_error=$name_err=$gender_err=$phone_err=$pincode_err="";
$name=$phone=$gender=$age=$email="";
$filePath="hi";
$errorcode=$select=0;
if(isset($_POST['submit']))
{
    // $file_name=$_FILES['image']['name'];
    // $tempname=$_FILES['image']['tmp_name'];
    // $folder="profilephoto/".$file_name;
    // if(move_uploaded_file($tmpname,$folder))
    // {
    //     $filePath=$file_name;
    // }
    if(isset($_POST['name']))
    {
        $pattern='/[A-Za-z]+(?:\s+[A-Za-z]+)*/';
        if(preg_match_all($pattern,$_POST['name']))
        {
            $name=strtoupper($_POST['name']);
        }
        else{
            $name_err="enter a valid name";
            $errorcode=1;
        }
    }
    if(isset($_POST['phone']))
    {
        $pattern='/[0-9]{10}/';
        if(preg_match_all($pattern,$_POST['phone']))
        {
            $phone=$_POST['phone'];
        }
        else{
            $phone_err="enter a valid phone number";
            $errorcode=1;
        }
    }
    if(isset($_POST['gender']))
    {
        $gender=($_POST['gender']);
    }
    else
    {
        $gender_err="choose gender!!!";
        $errorcode=1;
    }
    if(isset($_POST['occupation']))
    {
        $pattern='/[A-Za-z]+(?:\s+[A-Za-z]+)*/';
        if(preg_match_all($pattern,$_POST['occupation']))
        {
            $occupation=strtoupper($_POST['occupation']);
        }
        else{
            $occupation_error="enter your occupation";
            $errorcode=1;
        }
    }
    if(isset($_POST['experience']))
    {
        $experience=$_POST['experience'];
    }
    if(isset($_POST['city']))
    {
        $city=strtoupper($_POST['city']);
    }
    if(isset($_POST['address']))
    {
        $address=$_POST['address'];
    }
    if(isset($_POST['pincode']))
    {
        $pincode=$_POST['pincode'];
        if(strlen($pincode)>=6)
        {
            $pincode=(int)$pincode;
        }
        else{
            $pincode=0;
            $pincode_error="enter the six digit pincode";
            $errorcode=1;
        }
    }
    $password=$_POST['password'];
    if(isset($_POST['email']))
    {
        $email=$_POST['email'];
    }
        $file=$_FILES['image'];
        $fileName=uniqid().'_'.$file['name'];
        $fileTmpName=$file['tmp_name'];
        $fileError=$file['error'];
        $uploadDir='profileimages/';
        
        if(!file_exists($uploadDir))
        {
            mkdir($uploadDir,0777,true);
        }
        $fileDestination=$uploadDir.$fileName;
        
        if(move_uploaded_file($fileTmpName,$fileDestination))
        {
            $filePath=mysqli_real_escape_string($conn,$fileDestination);
                    
        }
        else{
            $filePath="movefaild";
        }
               
    
   
    if($errorcode==0)
    {
        
        $sql1="select * from customer where cus_email='$email'";
        $select=mysqli_query($conn,$sql1);
        $row=mysqli_fetch_assoc($select);
        if($row)
        {
            echo"<script>alert('already registered')</script>";
            // header('location:login.php');
           
        }
        else
        {
            $sql="INSERT INTO customer(cus_name,cus_email,phone,gender,age,city,filepath,passwords)VALUES('$name','$email','$phone','$gender','$age','$city','$filePath','$password')";
            if(mysqli_query($conn,$sql))
            {
                     echo"<script>alert('Register Successfully')</script>";
                   header('location:login.php');
            }
            else
            {
                    echo"data not inserted";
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
    <title>Customer Registration Form</title>
    <link rel="stylesheet" href="./title/mainhead.css"/>
    <link rel="stylesheet" href="./title/mainfooter.css"/>
    <style>
                        body{
                    font-family:Arial,sans-serif;
                            margin:0;
                }
                .containe{
                    width:45%;
                    margin:50px auto;
                    background:antiquewhite;
                    padding-top:20px;
                    padding-bottom:20px;
                    border-radius:8px;
                }
                h2{
                    text-align:center;
                    color:black;
                    
                }
                .form-group{
                    margin-bottom:15px;
                    margin-right:20px;
                    margin-left:20px;
                } 
                label{
                    display:block;
                    font-weight:bold;
                    color:black;
                    margin-bottom:5px;
                }
                input,select{
                    width:95%;
                    padding:10px 0px 10px 0px;
                    margin-right: 1.5em;
                    border:1px white;
                    border-radius:5px;
                    font-size:16px;
                    background:white;
                    box-sizing: border-box;
                }
                .password-container{
                    display:flex;
                }
                .password-container input{
                    flex:1;
                }
                .show-password{
                    background:blue;
                    color:white;
                    border:none;
                    padding:10px;
                    cursor:pointer;
                    border-radius:5px;
                    margin-left:5px;
                    font-size:14px;
                    transition:background 0.3s ease;
                }
                .show-password:hover{
                    background:darkblue;
                }
                input[type="radio"]{
                    width:auto;
                    margin-left:20px;
                    padding:10px;

                }
                .btn{
                    background:blue;
                    color:white;
                    border:none;
                    padding:10px 20px;
                    cursor:pointer;
                    font-size:16px;
                    border-radius:5px;
                    transition:background 0.3s ease;
                }
                .btn:hover{
                    background:blue;
                }
                input:focus,select:focus{
                    border-width: 2px;
                    border-color:#007bff;
                    
                }
    </style>
</head>
<body>
	
<span id="headwrapper" >

</span>
    <br>
    <div class="containe">
        <h2>Customer Registration</h2>
        <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="username">CustomerName:</label>
                    <input type="text" value="<?php echo $name; ?>" name="name" required>
                </div>
                <span><?php echo $name_err; ?></span>
		        <div class="form-group">
                  <label for="email">Email:</label>
                  <input type="text" id="email" name="email" value="<?php echo $email; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <div class="password-container">
                        <input type="password" id="password" name="password" required>
                        <button type="button" class="show-password" onclick="togglePassword('password')">Show</button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirm-password">Confirm password:</label>
                    <div class="password-container">
                        <input type="password" id="confirm-password" name="confirm-password" required>
                        <button type="button" class="show-password" onclick="togglePassword('confirm-password')">Show</button>
                    </div>
                    </div>
                <div class="form-group">
                        <label for="gender">Gender:</label>
                        <input type="radio" id="male" name="gender" value="MALE" required style="dispaly:inline;"><label style="display:inline;">MALE</label><br>
                        <input type="radio" id="female" name="gender" value="FEMALE" style="dispaly:inline;"><label style="dispaly:inline;">FEMALE</label>
                </div>
                <div class="form-group">
                        <label for="city">City:</label>
                        <select id="city" name="city" required>
                            <option value="Chennai">Chennai</option>
                            <option value="Coimbatore">Coimbatore</option>
                            <option value="Madurai">Madurai</option>
                            <option value="thiruchi">Thiruchirappalli</option>
                            <option value="Salem">Salem</option>
                            <option value="Tirunelveli">Tirunelveli</option>
                            <option value="Vellore">Vellore</option>
                            <option value="Erode">Erode</option>
                            <option value="Thanjavur">Thanjavur</option>
                            <option value="Thoothukudi">Thoothukudi</option>
                        </select>
                    
                </div>
               
	            <div class="form-group">
                        <label for="pincode">Age:</label>
		                <input type="texy" id="pincode" name="age" value="<?php echo $age; ?>" required><br>
                </div>
                <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="number" id="phone" name="phone" required>
                </div>
                <label><?php echo $phone_err; ?></label>  
                <div class="form-group">
                        <label for="image">image:</label>
                        <input type="file" id="image" name="image"/>
                </div>
                <div class="form-group">
                    <input type="submit" value="register" name="submit" class="btn">
                </div>
                <div class="form-group">
                    <label>Already register?<a href="login.php"><strong>login</strong></a></label>
                </div>
            </form>
        </div><br>
        <span id="footwrapper">

        </span>
              
           
    <script>
        function togglePassword(id){
            const passwordField=document.getElementById(id);
            const button=passwordField.nextElementSibling;
            if(passwordField.type==="password"){
                passwordField.type="text";
                button.textContent="Hide";
            }else{
                passwordField.type="password";
                button.textContent="Show";
            }
        }



        document.addEventListener('DOMContentLoaded',()=>{fetchAndInclude('headwrapper','./title/mainhead.html')})
        document.addEventListener('DOMContentLoaded',()=>{fetchAndInclude('footwrapper','./title/mainfooter.html')})
        //header include function
        async function fetchAndInclude(targetId,url){
            try{
                const response=await fetch(url);
                if(!response.ok)
                {
                    throw new Error('http error!');
                }
                const html=await response.text();
                console.log(html);
                document.getElementById(targetId).innerHTML=html;
            }
            catch(error)
            {
                console.log('Error fetchin or include header:',error);
            }
        }
    </script>
</body>
</html>