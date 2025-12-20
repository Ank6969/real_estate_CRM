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
                $item7 = (!empty($data[6])) ? mysqli_real_escape_string($con, $data[6]) : '';
                $item8 = (!empty($data[7])) ? mysqli_real_escape_string($con, $data[7]) : '';
                $item9 = (!empty($data[8])) ? mysqli_real_escape_string($con, $data[8]) : '';
                $item10 = (!empty($data[9])) ? mysqli_real_escape_string($con, $data[9]) : '';

                // insert data from CSV file 
                $query = "INSERT into CP_Details (CP_uid,sourcing_id,date,name,mobile,email,company,rera,gst,aadhar_no,pan_no,username,password,status) values ('$randalpha', '$sourcingmanager', '$dt1', '$item1', '$item2', '$item3','$item4','$item5','$item6','$item7','$item8','$item9','$item10', '1')";
                mysqli_query($con, $query);
              //  echo $query;
            }
            fclose($handle);
            echo '<script type="text/javascript">
Swal.fire({
    icon: "success",
    title: "File Inserted successfully",
  }).then(function(){window.location.href = "ChannelPartner_Master.php";})
</script>
';
        } else {
            echo '<script type="text/javascript">
Swal.fire({
    icon: "error",
    title: "Invalid file format, please upload a CSV file.",
  }).then(function(){window.location.href = "ChannelPartner_Master.php";})
</script>
';
        }
    } else {
        echo '<script type="text/javascript">
Swal.fire({
    icon: "error",
    title: "Please upload a file.",
  }).then(function(){window.location.href = "ChannelPartner_Master.php";})
</script>
';
    }
}
?>
<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// include("../db.php");
// extract($_POST);
// $dt1=date('Y-m-d');
// $randalpha = substr(md5(microtime()),rand(0,26),10);
// $str=rand();
// $result = md5($str);
// if(isset($_POST["submit"]))
// {
	
// if($_FILES['file']['name'])
//  {
// $filename = explode(".", $_FILES['file']['name']);
// if($filename[1] == 'csv')
// {
// $handle = fopen($_FILES['file']['tmp_name'], "r");
// while($data = fgetcsv($handle))//handling csv file 
// {
// $item1 = mysqli_real_escape_string($con, $data[0]);  
// $item2 = mysqli_real_escape_string($con, $data[1]);
// $item3 = mysqli_real_escape_string($con, $data[2]);
// //insert data from CSV file 
// $query = "INSERT into CP_Details (CP_uid,sourcing_id,date,name,username,password,status) values ('$randalpha','$sourcingmanager','$dt1','$item1','$item2','$item3','1')";
// mysqli_query($con, $query);

// }
// fclose($handle);
// echo "File sucessfully imported";
// }
// }
// }
?>
<!--// Open the CSV file-->
<!--if (($handle = fopen($_FILES['file']['tmp_name'], "r")) !== FALSE) {-->

<!--    // Get the first row of the CSV file-->
<!--    $header = fgetcsv($handle);-->

<!--    // Define the mapping between CSV file columns and MySQL table columns-->
<!--    $column_map = array(-->
<!--        'Column1' => 'CP_uid',-->
<!--        'Column2' => 'sourcing_id',-->
<!--        'Column3' => 'date',-->
<!--        'Column4' => 'name',-->
<!--        'Column5' => 'mobile',-->
<!--        'Column6' => 'email',-->
<!--        'Column7' => 'company',-->
<!--        'Column8' => 'rera',-->
<!--        'Column9' => 'gst',-->
<!--        'Column10' => 'aadhar_no',-->
<!--        'Column11' => 'pan_no',-->
<!--        'Column12' => 'username',-->
<!--        'Column13' => 'password'-->
<!--    );-->

<!--    // Loop through the remaining rows of the CSV file-->
<!--    while (($data = fgetcsv($handle)) !== FALSE) {-->

<!--        // Map the CSV file data to the MySQL table columns-->
<!--        $mapped_data = array();-->
<!--        foreach ($header as $key => $value) {-->
<!--            $mapped_data[$column_map[$value]] = mysqli_real_escape_string($con, $data[$key]);-->
<!--        }-->

<!--        // Insert the mapped data into the MySQL table-->
<!--        $query = "INSERT INTO CP_Details (CP_uid,sourcing_id,date,name,mobile,email,company,rera,gst,aadhar_no,pan_no,username,password,status) -->
<!--                  VALUES ('".$mapped_data['CP_uid']."', '".$mapped_data['sourcing_id']."', '".$mapped_data['date']."', '".$mapped_data['name']."', '".$mapped_data['mobile']."', '".$mapped_data['email']."', '".$mapped_data['company']."', '".$mapped_data['rera']."', '".$mapped_data['gst']."', '".$mapped_data['aadhar_no']."', '".$mapped_data['pan_no']."', '".$mapped_data['username']."', '".$mapped_data['password']."', '1')";-->
<!--        mysqli_query($con, $query);-->
<!--    }-->

<!--    // Close the CSV file-->
<!--    fclose($handle);-->
<!--}-->