<?php
session_start();
?><html>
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
        $username = mysqli_real_escape_string($con, $username);
        $password = mysqli_real_escape_string($con, $password);
        
        if($mainid==''){
            $query="INSERT INTO Staff(`unique_id`,`staff_image`,`fullname`,`mobile`,`email`,`desg`,`role_id`,`username`,`password`,`date`,`status`) 
                        VALUES ('$randalpha','$imgsrc','$fullname','$mobile','$email','$desg','$role','$username','$password','$dt1','1')";
                    if($con->query($query) == TRUE) {
                        $last_id = $con->insert_id;
                        if($role == '3'){
                            $newquery = "UPDATE Assign_Project SET Sourcing_Manager = CONCAT(Sourcing_Manager,',','$last_id') WHERE project_id = '$projectid'";
                        }else if($role == '4'){
                            $newquery = "update Assign_Project set Closing_Manager=CONCAT(Closing_Manager,',','$last_id') where project_id='$projectid'";
                        }else if($role == '5'){
                            $newquery = "update Assign_Project set Receptionist=CONCAT(Receptionist,',','$last_id') where project_id='$projectid'";
                        }else if($role == '7'){
                            $newquery = "update Assign_Project set SourceHead=CONCAT(SourceHead,',','$last_id') where project_id='$projectid'";
                        }else if($role == '8'){
                            $newquery = "update Assign_Project set Telecaller=CONCAT(Telecaller,',','$last_id') where project_id='$projectid'";
                        }else if($role == '9'){
                            $newquery = "UPDATE Assign_Project SET Account = CONCAT(Account,',','$last_id') WHERE project_id = '$projectid'";
                        }
                        $result =  mysqli_query($con,$newquery);
                    }
        }else{
            $query="UPDATE Staff set staff_image='$imgsrc',fullname='$fullname',mobile='$mobile',email='$email',desg='$desg',role_id='$role',username='$username',password='$password' WHERE staff_id='$mainid'";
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