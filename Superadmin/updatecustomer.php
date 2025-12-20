<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
?>
<html>
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>Update Customer</title>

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
 $id=$_GET['id'];

    include('../db.php');
    extract($_POST);
    $pass = "update Customer_Details set visit_date='$date',visit_time='$time', fname='$cname', lname='$clname', mobile='$cmobile', email='$cemail', resaddress='$address', age='$age', customervisit='$visitor', configur='$configure', budget='$budget', construct='$construct', buyingpurpose='$buying', visit='$visitby',closingid='$closename', interested='$interested', preference='$preference',description='$description' WHERE id='$id'";
  
    if($con->query($pass) == TRUE){ } 
    else{ echo "Error : " .$pass. "<br>" . $con->error;  } 
    // echo $pass;
  echo '<script type="text/javascript">
Swal.fire({
    icon: "success",
    title: "User Details Updated Successfully",
  }).then(function(){window.location.href = "AllVisitorDetails.php?pid='.$pid.'";})
</script>';
?>