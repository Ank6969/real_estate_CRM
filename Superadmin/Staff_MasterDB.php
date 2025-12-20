<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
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
include('../db.php');
    extract($_POST);
    $dt1=date('Y-m-d');
    
    $randalpha = substr(md5(microtime()),rand(0,26),10);
    
    if(isset($_POST["submit"])){
        
        $uploadDir = '../uploads/staff/';
        if (!empty($_FILES['image']['name'])) {
        $imgsrc = $uploadDir . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $imgsrc);
        } else {
            $imgsrc = !empty($_POST['imagename']) ? mysqli_real_escape_string($con, $_POST['imagename']) : '';
        }
        
        // Escape strings to handle special characters like single quotes
        $fullname = mysqli_real_escape_string($con, $fullname);
        $mobile = mysqli_real_escape_string($con, $mobile);
        $email = mysqli_real_escape_string($con, $email);
        $desg = mysqli_real_escape_string($con, $desg);
        $uname = mysqli_real_escape_string($con, $uname);
        $pword = mysqli_real_escape_string($con, $pword);
        
        if($mainid==''){
            $query="INSERT INTO Staff(`unique_id`,`staff_image`,`fullname`,`mobile`,`email`,`desg`,`role_id`,`username`,`password`,`date`,`status`) 
                            VALUES ('$randalpha','$imgsrc','$fullname','$mobile','$email','$desg','$role','$uname','$pword','$dt1','1')";
                if ($con->query($query) === TRUE) {
                    if ($proj) {
                        $last_id = $con->insert_id;
                        $columnToUpdate = '';
                        
                        // Determine the column to update based on role
                        switch ($role) {
                            case '2':
                                $columnToUpdate = 'SiteHead';
                                break;
                            case '3':
                                $columnToUpdate = 'Sourcing_Manager';
                                break;
                            case '4':
                                $columnToUpdate = 'Closing_Manager';
                                break;
                            case '5':
                                $columnToUpdate = 'Receptionist';
                                break;
                            case '7':
                                $columnToUpdate = 'SourceHead';
                                break;
                            case '8':
                                $columnToUpdate = 'Telecaller';
                                break;
                            case '9':
                                $columnToUpdate = 'Account';
                                break;
                        }
                        
                        if ($columnToUpdate) {
                            // Check if project_id exists in Assign_Project
                            $checkQuery = "SELECT * FROM Assign_Project WHERE project_id = '$proj'";
                            $checkResult = $con->query($checkQuery);
                            
                            if ($checkResult && $checkResult->num_rows > 0) {
                                // If project_id exists, update the column
                                $updateQuery = "UPDATE Assign_Project 
                                                SET $columnToUpdate = CONCAT($columnToUpdate, ',', '$last_id') 
                                                WHERE project_id = '$proj'";
                                $con->query($updateQuery);
                            } else {
                                // If project_id does not exist, insert a new row
                                $insertQuery = "INSERT INTO Assign_Project (date, project_id, $columnToUpdate, status) 
                                                VALUES ('$dt1', '$proj', '$last_id', '1')";
                                $con->query($insertQuery);
                            }
                        }
                    }
                }
            
        }else{
            $query="UPDATE Staff SET staff_image='$imgsrc', fullname='$fullname', mobile='$mobile', email='$email', desg='$desg', role_id='$role', username='$uname', password='$pword' WHERE staff_id='$mainid'";
            if($con->query($query) == TRUE) { }
        }
    }
    echo '<script type="text/javascript">
    Swal.fire({
        icon: "success",
        title: "successful",
      }).then(function(){window.location.href = "Staff_Master.php";})
    </script>';
?>
