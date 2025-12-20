<?php
// db_main.php
date_default_timezone_set('Asia/Kolkata');

$servername     = "localhost";
$mainusername   = "csismxq9_crm";
$mainpassword   = "Nwl_6!GL-*Ik";
$maindbname     = "csismxq9_crm";

// Create connection to main database
$conn = new mysqli($servername, $mainusername, $mainpassword, $maindbname);

// Check connection
if ($conn->connect_error) {
    die("Main DB connection failed: " . $conn->connect_error);
}
?>
