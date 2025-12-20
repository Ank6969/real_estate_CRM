<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>Submit</title>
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

$dt1 = date('Y-m-d');
$randalpha = substr(md5(microtime()), rand(0, 26), 10);
$str = rand();
$result = md5($str);

if (isset($_POST["submit"])) {
    if ($_FILES['file']['name']) {
        $filename = explode(".", $_FILES['file']['name']);
        if ($filename[1] == 'csv') {
            $handle = fopen($_FILES['file']['tmp_name'], "r");
            while ($data = fgetcsv($handle)) {
                // handling empty columns in the CSV file
                $item1 = (!empty($data[0])) ? mysqli_real_escape_string($con, $data[0]) : '';
                $item2 = (!empty($data[1])) ? mysqli_real_escape_string($con, $data[1]) : '';
                $item3 = (!empty($data[2])) ? mysqli_real_escape_string($con, $data[2]) : '';
                $item4 = (!empty($data[3])) ? mysqli_real_escape_string($con, $data[3]) : '';
                $item5 = (!empty($data[4])) ? mysqli_real_escape_string($con, $data[4]) : '';
                $item6 = (!empty($data[5])) ? mysqli_real_escape_string($con, $data[5]) : '';
                
                // insert data from CSV file 
                $query = "INSERT into Staff (unique_id,date,fullname,mobile,email,role_id,username,password,status) values ('$randalpha','$dt1', '$item1', '$item2', '$item3','$item4','$item5','$item6', '1')";
                mysqli_query($con, $query);
            
            }
            fclose($handle);
            echo '<script type="text/javascript">
            Swal.fire({
                icon: "success",
                title: "File Inserted successfully",
              }).then(function(){window.location.href = "Staff_Master.php";})
            </script>';
        } else {
            echo '<script type="text/javascript">
            Swal.fire({
                icon: "error",
                title: "Invalid file format, please upload a CSV file.",
              }).then(function(){window.location.href = "Staff_Master.php";})
            </script>';
        }
        } else {
            echo '<script type="text/javascript">
            Swal.fire({
                icon: "error",
                title: "Please upload a file.",
              }).then(function(){window.location.href = "Staff_Master.php";})
            </script>';
        }
    }
?>