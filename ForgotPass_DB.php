<?php
session_start();
include('db.php');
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
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $phone = $_POST['mobile'];
    
    $sql = "SELECT * FROM Staff WHERE BINARY email='$email' AND BINARY mobile='$phone'";
    $result1 = mysqli_query($con, $sql);
    $check_result = mysqli_num_rows($result1);
    
    if ($check_result > 0) {
        $row = mysqli_fetch_assoc($result1);
        $name = $row['fullname'];
        $getemail = $row['email'];
        $getphone = $row['mobile'];
        $username = $row['username'];
        $password = $row['password'];
        
        $_SESSION['username'] = $getemail;
        
        $to = $getemail;
        $from_email = "$getemail"; // Use a verified email from your domain
        $headers = "From: Your Company <$from_email>\r\n";
        $headers .= "Reply-To: $getemail\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        $subject = "$name, Your Panel Password Details";
        
        $message = "Dear $name,\n\n";
        $message .= "We received your request for your password on our website. Here are your login details:\n\n";
        $message .= "Username: $username\n";
        $message .= "Password: $password\n\n";
        $message .= "Thanks!!!";
    
        if (mail($to, $subject, $message, $headers)) {
            echo '<script type="text/javascript">
                Swal.fire({
                    icon: "success",
                    title: "Success!",
                    text: "Sometimes emails end up in the spam folder. Please check there as well.",
                }).then(function(){window.location.href = "index.php";})
            </script>';
        } else {
            echo '<script type="text/javascript">
                Swal.fire({
                    icon: "error",
                    title: "Email sending failed. Please try again.",
                }).then(function(){window.location.href = "index.php";})
            </script>';
        }
    } else {
        echo '<script type="text/javascript">
            Swal.fire({
                icon: "warning",
                title: "Invalid Email Or Mobile Number",
            }).then(function(){window.location.href = "index.php";})
        </script>';  
    }
}
?>