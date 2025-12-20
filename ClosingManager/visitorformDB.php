<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include('../db.php');
    extract($_POST);
    date_default_timezone_set('Asia/Kolkata'); 
    $dt1=date('Y-m-d');
    
    if($update == ''){
        $query="INSERT INTO clos_visit (`proid`,`closid`,`date`, `visitdate`, `fname`, `lname`, `mobile`, `email`, `location`,`pincode`, `budget`, `config`, `purpose`,`construction`, `status`)
                                VALUES ('$proid','$closid','$dt1','$vdate','$fname','$lname','$mobile','$email','$location','$pincode','$budget','$config','$purpose','$construction','1')";
    }else {
        $query="UPDATE clos_visit SET visitdate='$vdate',fname='$fname',lname='$lname',mobile='$mobile',email='$email',location='$location',pincode='$pincode',budget='$budget',config='$config',purpose='$purpose',construction='$construction' where vid='$update'";
    }
    if($con->query($query) == TRUE) { }
    else { echo "Error : " .$query. "<br>" . $con->error; }
?>
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <title>Visitor Form</title>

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
    echo '<script type="text/javascript">
        Swal.fire({
            icon: "success",
            title: "Success"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "visitorform.php";
            }
        });
    </script>';
?>






