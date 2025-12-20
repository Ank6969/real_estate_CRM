<?php
date_default_timezone_set('Asia/Kolkata');

// Database connection (main)
$servername = "localhost";
$mainusername = "csismxq9_crm";
$mainpassword = "Nwl_6!GL-*Ik";
$maindbname = "csismxq9_crm";
// Create main connection
$conn = new mysqli($servername, $mainusername, $mainpassword, $maindbname);

// Check if session is set and get unique ID
$uniqueid = $_SESSION['uid'] ?? '';
$currentdate = date('Y-m-d');

if (!empty($uniqueid)) {
    $query1 = "SELECT * FROM `clients` WHERE unique_id = '$uniqueid' AND expiry_date > '$currentdate'";
    $result1 = mysqli_query($conn, $query1);
    
    $rowcount = mysqli_num_rows($result1);
    if ($rowcount == 0) {
        echo "<script type='text/javascript'>
                alert('Your Demo Login has expired');
                window.location.href='index.php?uid=" . $uniqueid . "';
              </script>";
        exit;
    }
    
    // Fetch database credentials from the clients table
    // $row2 = mysqli_fetch_assoc($result1);
    $dbusername = 'csismxq9_1E6D74E9';
    $dbpassword = '1E6D74E91E6D74E9';
    $dbname = 'csismxq9_1E6D74E9';
    
    // Create secondary connection to the client-specific database
    $con = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);
    
} else {
    echo "<script type='text/javascript'>
            alert('Session expired. Please log in again.');
            window.location.href='index.php';
          </script>";
    exit;
}
?>
