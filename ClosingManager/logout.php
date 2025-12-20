<?php 
session_start();
$_SESSION["username"]="";
session_destroy();

 echo "<script type='text/javascript'> window.location.href='../index.php'; </script>";
 
// header('Location:index.php');
?>