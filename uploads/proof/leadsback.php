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
include('db.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
date_default_timezone_set('Asia/Kolkata');
$dt1 = date('Y-m-d');
$time = date('h:i A');

// Function to get the client IP address
$ipaddress = $_SERVER['REMOTE_ADDR'];
$u_agent = $_SERVER['HTTP_USER_AGENT'];

// Detecting platform and browser
if (preg_match('/linux/i', $u_agent)) {
    $platform = 'Android';
} elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
    $platform = 'Mac';
} elseif (preg_match('/windows|win32/i', $u_agent)) {
    $platform = 'Windows';
}

if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
    $bname = 'Internet Explorer';
    $ub = "MSIE";
} elseif (preg_match('/Firefox/i', $u_agent)) {
    $bname = 'Mozilla Firefox';
    $ub = "Firefox";
} elseif (preg_match('/OPR/i', $u_agent)) {
    $bname = 'Opera';
    $ub = "Opera";
} elseif (preg_match('/Chrome/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
    $bname = 'Google Chrome';
    $ub = "Chrome";
} elseif (preg_match('/Safari/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
    $bname = 'Apple Safari';
    $ub = "Safari";
} elseif (preg_match('/Netscape/i', $u_agent)) {
    $bname = 'Netscape';
    $ub = "Netscape";
} elseif (preg_match('/Edge/i', $u_agent)) {
    $bname = 'Edge';
    $ub = "Edge";
} elseif (preg_match('/Trident/i', $u_agent)) {
    $bname = 'Internet Explorer';
    $ub = "MSIE";
}
// Retrieve form data
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$flattype = $_POST['flattype'];

$check_query = "SELECT COUNT(*) AS count FROM leads WHERE mobilenumber = ? AND unique_id = 'rutu121'";
$stmt_check = $con->prepare($check_query);
$stmt_check->bind_param("s", $mobile);
$stmt_check->execute();
$stmt_check->bind_result($count);
$stmt_check->fetch();
$stmt_check->close();

if ($count > 0) {
    // Mobile number already exists
    echo '<script type="text/javascript">
            Swal.fire({
                icon: "error",
                title: "Mobile number already exists!",
              }).then(function(){window.location.href = "'. $_SERVER['HTTP_REFERER'] .'";})
        </script>';
    } else {

    $query = "INSERT INTO leads (`landing_pageid`,`user_id`,`unique_id`,`Date`,`name`,`mobilenumber`,`useremail`,`status`,`system`,`ip_address`,`time`,`browser`,`budget`)
                            VALUES (351, 61, 'rutu121', ?, ?, ?, ?, 1, ?, ?, ?, ? ,?)";

    $stmt = $con->prepare($query);
    $stmt->bind_param("sssssssss", $dt1, $name, $mobile, $email, $platform, $ipaddress, $time, $bname, $flattype);
    $result = $stmt->execute();

    if ($result) {
    // Send email
    // $to = 'info@ruturajclassic.com';
    // $headers = "From: <info@ruturajclassic.com>" . "\r\n" . 'X-Mailer: PHP/' . phpversion() . "\r\n";
    // $headers .= "MIME-Version: 1.0\r\n";
    // $headers .= "Content-type: text/html; charset=iso-8859-1\r\n";

    // $subject = "New Lead";

    // $message = "
    // <html>
    // <head>
    //     <title>Client Details</title>
    // </head>
    // <body>
    //     <p><strong>Name:</strong> $name</p>
    //     <p><strong>Email:</strong> $email</p>
    //     <p><strong>Mobile:</strong> $mobile</p>
    //     <p><strong>Price:</strong> $price</p>
    // </body>
    // </html>";

    // Check for errors in mail sending
    // if (mail($to, $subject, $message, $headers)) {
        echo '<script type="text/javascript">
                Swal.fire({
                    icon: "success",
                    title: "Thank you! Our team will contact you soon.",
                    timer: 3000
                  }).then(function(){window.location.href = "index.php";})
            </script>';
    // } else {
    //     echo "Error in sending email: " . error_get_last()['message'];
    // }
    } else {
    echo "Error : " . $stmt->error;
    }

    $stmt->close();
    }
    $con->close();
?>