<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

 $id=$_SESSION['username'];
 $staff_id=$_SESSION['staff_id'];
?>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>Edit Profile</title>

    <style>
 
button {
  background: cornflowerblue;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 8px;
  font-family: 'Lato';
  margin: 5px;
  text-transform: uppercase;
  cursor: pointer;
  outline: none;
}

button:hover {
  background: orange;
}
</style>
</head>
</html>
 <?php
 include('../db.php');
//  print_r($_FILES);
// ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
 extract($_POST);
if(isset($_POST["submit"])){

    if(!empty($_FILES['image']['name'])){

        $tmpFilePath1 = $_FILES['image']['tmp_name'];
        $newFilePath1 = "uploads/staff/" . $_FILES['image']['name'];
        $filename1 = $_FILES['image']['name'];
        move_uploaded_file($tmpFilePath1, '../'.$newFilePath1) ;
        $imgsrc1 = 'https://'.$_SERVER['SERVER_NAME'].'/'.$newFilePath1;

$query="UPDATE Telecaller set image='$imgsrc1' where username='$username'";
   
        if($con->query($query) == TRUE)
    {
    } 
     
    }
    
    //echo $query; 


    /*$select= "select * from user_details";
    $sql = mysqli_query($con,$select);
    $row = mysqli_fetch_assoc($sql);*/

    if($password!=''){
    $pass = "update Telecaller set name='$fullname', mobile='$mobile',password='$password',company='$company',rera='$rera',gst='$gst',aadhar_no='$aadhar',pan_no='$pan' WHERE username='$username'";
    }else{
        $pass = "update Telecaller set name='$fullname', mobile='$mobile',company='$company',rera='$rera',gst='$gst',aadhar_no='$aadhar',pan_no='$pan' WHERE username='$username'";
    }
  if($con->query($pass) == TRUE){
    } else{
        echo "Error : " .$pass. "<br>" . $con->error;
    } 
    //echo $pass;
  echo '<script type="text/javascript">
Swal.fire({
    icon: "success",
    title: "User Details Updated",
  }).then(function(){window.location.href = "Edit_profile.php";})
</script>
';

 
    }

 

?>