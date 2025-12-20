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
include('../db.php');
extract($_POST);
// print_r($_FILES);
$dt1=date('Y-m-d');
 // $randalpha = substr(md5(microtime()),rand(0,26),10);
if (isset($_POST["submit"])) {
    if ($_FILES['excel-file']['name']) {
        $filename = explode(".", $_FILES['excel-file']['name']);
        if ($filename[1] == 'csv') {
            $handle = fopen($_FILES['excel-file']['tmp_name'], "r");
            $count=0;
            while ($data = fgetcsv($handle)) {
                
                if($count=='1'){
                // handling empty columns in the CSV file
                $item1 = (!empty($data[0])) ? mysqli_real_escape_string($con, $data[0]) : '';
                $item2 = (!empty($data[1])) ? mysqli_real_escape_string($con, $data[1]) : '';
                $item3 = (!empty($data[2])) ? mysqli_real_escape_string($con, $data[2]) : '';
                $item4 = (!empty($data[3])) ? mysqli_real_escape_string($con, $data[3]) : '';
                $item5 = (!empty($data[4])) ? mysqli_real_escape_string($con, $data[4]) : '';
                $item6 = (!empty($data[5])) ? mysqli_real_escape_string($con, $data[5]) : '';
                $item7 = (!empty($data[6])) ? mysqli_real_escape_string($con, $data[6]) : '';
                // $item8 = (!empty($data[7])) ? mysqli_real_escape_string($con, $data[7]) : '';
                // $item9 = (!empty($data[8])) ? mysqli_real_escape_string($con, $data[8]) : '';
                // $item10 = (!empty($data[9])) ? mysqli_real_escape_string($con, $data[9]) : '';
                // insert data from CSV file 
                
               if($item1!=''){
                $item1 = "'".$item1."',";
                }
                if($item2!=''){
                $item2 = "'".$item2."',";
                }
                if($item3!=''){
                $item3 = "'".$item3."',";
                }
                if($item4!=''){
                $item4 = "'".$item4."',";
                }
                if($item5!=''){
                $item5 = "'".$item5."',";
                }
                if($item6!=''){
                $item6 = "'".$item6."',";
                }
                if($item7!=''){
                $item7 = "'".$item7."',";
                }
                  
            /*$values = "('$item1','$item2','$item3','$item4','$item5','$item6','$item7')";
            if ($values != '') {*/
                $query = "INSERT into inventery ($h1 $h2 $h3 $h4 $h5 $h6 $h7 status) values ($item1 $item2 $item3 $item4 $item5 $item6 $item7 '1')";
                //echo $query;
                mysqli_query($con, $query);
              //echo $query;
                // echo;
          
                }
                
                if($count=='0'){
                    $count++;
                    
                    $h1 = (!empty($data[0])) ? mysqli_real_escape_string($con, $data[0]) : '';
                $h2 = (!empty($data[1])) ? mysqli_real_escape_string($con, $data[1]) : '';
                $h3 = (!empty($data[2])) ? mysqli_real_escape_string($con, $data[2]) : '';
                $h4 = (!empty($data[3])) ? mysqli_real_escape_string($con, $data[3]) : '';
                $h5 = (!empty($data[4])) ? mysqli_real_escape_string($con, $data[4]) : '';
                $h6 = (!empty($data[5])) ? mysqli_real_escape_string($con, $data[5]) : '';
                $h7 = (!empty($data[6])) ? mysqli_real_escape_string($con, $data[6]) : '';
                if($h1!=''){
                $h1 = $h1.',';
                }
                if($h2!=''){
                $h2 = $h2.',';
                }
                if($h3!=''){
                $h3 = $h3.',';
                }
                if($h4!=''){
                $h4 = $h4.',';
                }
                if($h5!=''){
                $h5 = $h5.',';
                }
                if($h6!=''){
                $h6 = $h6.',';
                }
                if($h7!=''){
                $h7 = $h7.',';
                }
                }
               /* if($count=='0'){
                    $count++;
                }*/
           
            }
            fclose($handle);
            echo '<script type="text/javascript">
            Swal.fire({
                icon: "success",
                title: "File Inserted successfully",
              }).then(function(){window.location.href = "Inventery.php";})
            </script>
            ';
                    } else {
                        echo '<script type="text/javascript">
            Swal.fire({
                icon: "error",
                title: "Invalid file format, please upload a CSV file.",
              }).then(function(){window.location.href = "Inventery.php";})
            </script>';
                }
            } else {
                echo '<script type="text/javascript">
        Swal.fire({
            icon: "error",
            title: "Please upload a file.",
          }).then(function(){window.location.href = "Inventery.php";})
        </script>';
    }
}
?>