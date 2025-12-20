<?php
session_start();

include("db.php");

 $id=$_SESSION['user'];

 $uname=$_SESSION['uname'];
?>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>New Visitor</title>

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
 include('db.php');
  print_r($_POST);
 
 extract($_POST);
if(isset($_POST["submit"])){

   
  

// $query="UPDATE customer_details set status='2'";
       
//         if($con->query($query) == TRUE)
//     {

//     } 
     
    
    
//     echo $query; 


    $select= "select * from Customer_Details";
    $sql = mysqli_query($con,$select);
    $row = mysqli_fetch_assoc($sql);


    $pass = "UPDATE Customer_Details set status='2'";
  
  if($con->query($pass) == TRUE){
    } else{
        echo "Error : " .$pass. "<br>" . $con->error;
    } 
    
  echo '<script type="text/javascript">
Swal.fire({
    icon: "success",
    title: "Details Updated Successfully",
  }).then(function(){window.location.href = "dashboard.php";})
</script>
';

    }
?>