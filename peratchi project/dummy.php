<?php
if(isset($_POST['submit']))
{
  
    $targetpath="uploads/";
    $targetpath=$targetpath.basename($_FILES['file_uploaded']['name']);
    echo $targetpath;
    echo $_FILES['file_uploaded']['tmp_name'];
    if(move_uploaded_file($_FILES['file_uploaded']['tmp_name'],$targetpath))
    {
        echo"file upload successfully";
    }
    else
    {
        echo"file not uploads";
    }














// $file=$_FILES['image'];
// $fileName=uniqid().'_'.$file['name'];
// // echo $fileName;
// $fileTmpName=$_FILES['image']['tmp_name'];
// echo $fileTmpName;
// // $fileError=$_FILES['image']['error'];
// // echo $fileError;
// $uploadDir='uploads/';

// if(!file_exists($uploadDir))
// {
//     mkdir($uploadDir,0777,true);
// }
// $fileDestination=$uploadDir.$fileName;

// if(move_uploaded_file($fileTmpName,$fileDestination))
// {
//     $filePath=mysqli_real_escape_string($conn,$fileDestination);
//        echo"inside move_upload path";     
// }
// else{
//     $filePath="movefaild";
    
// }
// echo $filePath;
       
}
?>
<form method="post" enctype="multipart/form-data">
  <label for="image">image:</label>
<input type="file" id="image" name="file_uploaded"/>

<input type="submit" value="register" name="submit" class="btn">
</form>