<?php
session_start();
?>
<html>
<head>
	  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>Allocate Project</title>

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
include("../db.php");
extract($_POST);
    
    $dt1=date('Y-m-d');
    $today = date("H:i");
    
    $query="UPDATE Customer_Details set closingid='$clossingmanager' where id='$custid'";
    $result=mysqli_query($con,$query);
    
    $query1="UPDATE Notification set notify_to='$clossingmanager',notify_date='$dt1', notify_time='$today' where cust_id='$custid' and notify_to_role!='6'";
    $result1=mysqli_query($con,$query1);
    
    echo '<script type="text/javascript">
        Swal.fire({
            icon: "success",
            title: "Allocated",
          }).then(function(){window.location.href = "'.$page.'";})
        </script>';
?>