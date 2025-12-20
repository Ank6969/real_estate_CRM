<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }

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

 extract($_POST);
    if(isset($_POST["submit"])){
    
    //for logo section
    $uploadDir = '../uploads/cp/';
    $uploadDirRera = '../uploads/cp/Rera/';
    $uploadDirGst = '../uploads/cp/GST/';
    $uploadDirAadhar = '../uploads/cp/Aadhar/';
    $uploadDirPan = '../uploads/cp/Pan/';
    $uploadDirCheque = '../uploads/cp/Cheque/';

    // Handle profile image upload
    if (!empty($_FILES['image']['name'])) {
        $imgsrc = $uploadDir . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $imgsrc);
    } else {
        // Use the original value if no new image uploaded
        $imgsrc = !empty($_POST['imagename']) ? $_POST['imagename'] : '';
    }

    // Handle RERA upload
    if (!empty($_FILES['rerapdf']['name'])) {
        $imgrera = $uploadDirRera . $_FILES['rerapdf']['name'];
        move_uploaded_file($_FILES['rerapdf']['tmp_name'], $imgrera);
    } else {
        $imgrera = !empty($_POST['rerapdf_value']) ? $_POST['rerapdf_value'] : '';
    }

    // Handle GST upload
    if (!empty($_FILES['gstpdf']['name'])) {
        $imggst = $uploadDirGst . $_FILES['gstpdf']['name'];
        move_uploaded_file($_FILES['gstpdf']['tmp_name'], $imggst);
    } else {
        $imggst = !empty($_POST['gstpdf_value']) ? $_POST['gstpdf_value'] : '';
    }

    // Handle Aadhar upload
    if (!empty($_FILES['aadharpdf']['name'])) {
        $imgaadhar = $uploadDirAadhar . $_FILES['aadharpdf']['name'];
        move_uploaded_file($_FILES['aadharpdf']['tmp_name'], $imgaadhar);
    } else {
        $imgaadhar = !empty($_POST['aadharpdf_value']) ? $_POST['aadharpdf_value'] : '';
    }

    // Handle PAN upload
    if (!empty($_FILES['panpdf']['name'])) {
        $imgpan = $uploadDirPan . $_FILES['panpdf']['name'];
        move_uploaded_file($_FILES['panpdf']['tmp_name'], $imgpan);
    } else {
        $imgpan = !empty($_POST['panpdf_value']) ? $_POST['panpdf_value'] : '';
    }
    
    // Handle Cheque upload
    if (!empty($_FILES['chequepdf']['name'])) {
        $imgcheque = $uploadDirPan . $_FILES['chequepdf']['name'];
        move_uploaded_file($_FILES['chequepdf']['tmp_name'], $imgpan);
    } else {
        $imgcheque = !empty($_POST['checkpdf_value']) ? $_POST['checkpdf_value'] : '';
    }
    
    if($password!=''){
        $pass = "UPDATE CP_Details set image='$imgsrc',name='$fullname',email='$email',mobile='$mobile',company='$company',rera='$rera',gst='$gst',aadhar_no='$aadhar',pan_no='$pan',password='$password',rerapdf='$imgrera',gstpdf='$imggst',aadharpdf='$imgaadhar',panpdf='$imgpan',chequepdf='$imgcheque',backacc='$backacc' WHERE id='$mainid'";
    }else{
        $pass = "update CP_Details set UPDATE CP_Details set image='$imgsrc',name='$fullname',email='$email',mobile='$mobile',company='$company',rera='$rera',gst='$gst',aadhar_no='$aadhar',pan_no='$pan',rerapdf='$imgrera',gstpdf='$imggst',aadharpdf='$imgaadhar',panpdf='$imgpan',chequepdf='$imgcheque',backacc='$backacc' WHERE id='$mainid'";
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
        </script>';
    }
?>