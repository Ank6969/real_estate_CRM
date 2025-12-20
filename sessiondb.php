<?php
// Check if session is set and get unique ID
$uniqueid = $_SESSION['uid'] ?? '';
$currentdate = date('Y-m-d');

if (!empty($uniqueid)) {
    $query1 = "SELECT * FROM `clients` WHERE unique_id = '$uniqueid' AND expiry_date > '$currentdate'";
    $result1 = mysqli_query($conn, $query1);

    if (!$result1) {
        die("Query failed: " . mysqli_error($conn));
    }

    $rowcount = mysqli_num_rows($result1);

    if ($rowcount == 0) {
        echo "<script type='text/javascript'>
                alert('Your Demo Login has expired');
                window.location.href='index.php?uid=" . $uniqueid . "';
              </script>";
        exit;
    }
    
    // Fetch database credentials from the clients table
    $row2 = mysqli_fetch_assoc($result1);
    $dbusername = $row2['DBusername'];
    $dbpassword = $row2['DBpassword'];
    $dbname = $row2['DBname'];

    // Create secondary connection to the client-specific database
    $con = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

    // Check for connection errors
    if (!$con) {
        die("Connection to client database failed: " . mysqli_connect_error());
    }
}
else {
    echo "<script type='text/javascript'>
            alert('Session expired. Please log in again.');
            window.location.href='index.php';
          </script>";
    exit;
}
?>