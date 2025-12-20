<?php
session_start();
require_once 'db_main.php'; // Connect to main database first

// ✅ If uid is passed in URL, save it into session
if (isset($_GET['uid']) && !empty($_GET['uid'])) {
    $_SESSION['uid'] = $_GET['uid'];
}

$uniqueid = $_SESSION['uid'] ?? '';
// $uniqueid='C8E23818';
$currentdate = date('Y-m-d');

if (!empty($uniqueid)) {
    // Get the client record based on unique_id
    $query1 = "SELECT * FROM `clients` WHERE unique_id = '$uniqueid' AND expiry_date > '$currentdate'";
    $result1 = mysqli_query($conn, $query1);

    if (mysqli_num_rows($result1) == 0) {
        echo "<script>
                alert('Your Demo Login has expired');
                window.location.href='index.php?uid=$uniqueid';
              </script>";
        exit;
    }

    $row2 = mysqli_fetch_assoc($result1);

    // Connect to client's database directly here
    $servername = "localhost";
    $dbusername = $row2['DBusername'];
    $dbpassword = $row2['DBpassword'];
    $dbname     = $row2['DBname'];

    $con = new mysqli($servername, $dbusername, $dbpassword, $dbname);

    if ($con->connect_error) {
        die("Client DB connection failed: " . $con->connect_error);
    }

    // Now you can use $con for client's DB operations

}    else {
    echo "<script>
            alert('Session expired. Please log in again.$uniqueid');
            window.location.href='index.php';
          </script>";
    exit;
}
?>
