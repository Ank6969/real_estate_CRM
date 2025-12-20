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
include('../db.php');
extract($_POST);
$dt1=date('Y-m-d');

$mainid3=$_POST['mainid3'];

if(isset($_POST["submit"])){
    $uploadDir = '../uploads/cp/cpmeet/';

    // Handle profile image upload
    if (!empty($_FILES['cp_img']['name'])) {
        $imgsrc = $uploadDir . $_FILES['cp_img']['name'];
        move_uploaded_file($_FILES['cp_img']['tmp_name'], $imgsrc);
    } else {
        $imgsrc = !empty($_POST['imagename']) ? $_POST['imagename'] : '';
    }
    if($updateid==''){
        $query="INSERT INTO CP_Meet(`Sourcing_ID`,`date`,`name`,`email`,`mobile`,`company`,`rera`,`gst`,`aadhar_no`,`pan_no`,`shop_img`,`status`) 
                    VALUES ('$mainid3','$dt1','$fullname','$email','$mobile','$company','$rera','$gst','$aadhar','$pan','$imgsrc','1')";
    }else{
        $query="UPDATE CP_Meet set name='$fullname', email='$email', mobile='$mobile', company='$company', rera='$rera', gst='$gst', aadhar_no='$aadhar', pan_no='$pan', shop_img='$imgsrc' where id='$updateid'";
    }
    if($con->query($query) == TRUE){ }
    else{
        echo "Error : " .$query. "<br>" . $con->error; 
    }
}
echo '<script type="text/javascript">
    Swal.fire({
        icon: "success",
        title: "successful",
      }).then(function(){window.location.href = "CP_Meet.php";})
    </script>';
?>