<?php
include('../db.php');

if (isset($_POST['building'])) {
    $buildingName = mysqli_real_escape_string($con, $_POST['building']);
    $query3 = "SELECT * FROM `inventery` WHERE status='1' AND building='$buildingName' GROUP BY wing";
    $result3 = mysqli_query($con, $query3);
    
    echo '<option value="" selected> </option>';
    while ($row3 = mysqli_fetch_array($result3)) {
        $wing = $row3['wing'];
        echo '<option value="'.$wing.'">'.$wing.'</option>';
    }
}
?>
