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
$dt1 = date('Y-m-d');
$randalpha = substr(md5(microtime()), rand(0, 26), 10);

if (isset($_POST["submit"])) {

    // Directories for file uploads
    $uploadDir = '../uploads/cp/';
    $uploadDirRera = '../uploads/cp/Rera/';
    $uploadDirGst = '../uploads/cp/GST/';
    $uploadDirAadhar = '../uploads/cp/Aadhar/';
    $uploadDirPan = '../uploads/cp/Pan/';
    $uploadDirCheque = '../uploads/cp/Cheque/';
    
    // Escape all inputs
    $fullname = mysqli_real_escape_string($con, $fullname);
    $email = mysqli_real_escape_string($con, $email);
    $mobile = mysqli_real_escape_string($con, $mobile);
    $company = mysqli_real_escape_string($con, $company);
    $rera = mysqli_real_escape_string($con, $rera);
    $gst = mysqli_real_escape_string($con, $gst);
    $aadhar = mysqli_real_escape_string($con, $aadhar);
    $pan = mysqli_real_escape_string($con, $pan);
    $username = mysqli_real_escape_string($con, $username);
    $password = mysqli_real_escape_string($con, $password);
    $backacc = mysqli_real_escape_string($con, $backacc);
    $src_id = mysqli_real_escape_string($con, $src_id);

    // Handle profile image upload
    if (!empty($_FILES['image']['name'])) {
        $imgsrc = $uploadDir . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $imgsrc);
    } else {
        $imgsrc = !empty($_POST['imagename']) ? mysqli_real_escape_string($con, $_POST['imagename']) : '';
    }

    // Handle RERA upload
    if (!empty($_FILES['rerapdf']['name'])) {
        $imgrera = $uploadDirRera . $_FILES['rerapdf']['name'];
        move_uploaded_file($_FILES['rerapdf']['tmp_name'], $imgrera);
    } else {
        $imgrera = !empty($_POST['rerapdf_value']) ? mysqli_real_escape_string($con, $_POST['rerapdf_value']) : '';
    }

    // Handle GST upload
    if (!empty($_FILES['gstpdf']['name'])) {
        $imggst = $uploadDirGst . $_FILES['gstpdf']['name'];
        move_uploaded_file($_FILES['gstpdf']['tmp_name'], $imggst);
    } else {
        $imggst = !empty($_POST['gstpdf_value']) ? mysqli_real_escape_string($con, $_POST['gstpdf_value']) : '';
    }

    // Handle Aadhar upload
    if (!empty($_FILES['aadharpdf']['name'])) {
        $imgaadhar = $uploadDirAadhar . $_FILES['aadharpdf']['name'];
        move_uploaded_file($_FILES['aadharpdf']['tmp_name'], $imgaadhar);
    } else {
        $imgaadhar = !empty($_POST['aadharpdf_value']) ? mysqli_real_escape_string($con, $_POST['aadharpdf_value']) : '';
    }

    // Handle PAN upload
    if (!empty($_FILES['panpdf']['name'])) {
        $imgpan = $uploadDirPan . $_FILES['panpdf']['name'];
        move_uploaded_file($_FILES['panpdf']['tmp_name'], $imgpan);
    } else {
        $imgpan = !empty($_POST['panpdf_value']) ? mysqli_real_escape_string($con, $_POST['panpdf_value']) : '';
    }

    // Handle Cheque upload
    if (!empty($_FILES['chequepdf']['name'])) {
        $imgcheque = $uploadDirCheque . $_FILES['chequepdf']['name'];
        move_uploaded_file($_FILES['chequepdf']['tmp_name'], $imgcheque);
    } else {
        $imgcheque = !empty($_POST['checkpdf_value']) ? mysqli_real_escape_string($con, $_POST['checkpdf_value']) : '';
    }

    if ($mainid == '') {
        // Insert query
        $query = "INSERT INTO CP_Details(`CP_uid`,`Sourcing_ID`,`date`,`image`,`name`,`email`,`mobile`,`company`,`rera`,`gst`,`aadhar_no`,`pan_no`,`username`,`password`,`status`,`rerapdf`,`gstpdf`,`aadharpdf`,`panpdf`,`backacc`,`chequepdf`)
                  VALUES ('$randalpha','$src_id','$dt1','$imgsrc','$fullname','$email','$mobile','$company','$rera','$gst','$aadhar','$pan','$username','$password','1','$imgrera','$imggst','$imgaadhar','$imgpan','$backacc','$imgcheque')";
    } else {
        // Update query
        $query = "UPDATE CP_Details SET Sourcing_ID='$src_id',image='$imgsrc',name='$fullname',email='$email',mobile='$mobile',company='$company',rera='$rera',gst='$gst',aadhar_no='$aadhar',pan_no='$pan',username='$username',password='$password',rerapdf='$imgrera',gstpdf='$imggst',aadharpdf='$imgaadhar',panpdf='$imgpan',chequepdf='$imgcheque',backacc='$backacc' WHERE id='$mainid'";
    }

    // Execute the query
    if ($con->query($query) === TRUE) {
        echo '<script type="text/javascript">
                Swal.fire({
                    icon: "success",
                    title: "successful",
                }).then(function(){window.location.href = "ChannelPartner_Master.php";})
            </script>';
    } else {
        echo "Error: " . $query . "<br>" . $con->error;
    }
}
?>