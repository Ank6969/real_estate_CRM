<?php 
session_start();
include("db.php");
$_SESSION["username"]="";
session_destroy();

    echo "<script type='text/javascript'> window.location.href='index.php?uid=".$uniqueid."'; </script>";
?>