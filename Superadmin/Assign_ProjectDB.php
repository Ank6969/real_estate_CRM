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
    <title>Assign Project</title>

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
    $mainid=$_POST['mainid'];
    
    if(isset($_POST["submit"])){
        
        // Ensure values are empty strings if not set
        $Valuestochoose = isset($_POST['sourcingmanager']) ? implode(',', array_map('trim', $_POST['sourcingmanager'])) : '';
        $Valuestochoose1 = isset($_POST['closingmanager']) ? implode(',', array_map('trim', $_POST['closingmanager'])) : '';
        $Valuestochoose2 = isset($_POST['receptionist']) ? implode(',', array_map('trim', $_POST['receptionist'])) : '';
        $Valuestochoose3 = isset($_POST['sourcehead']) ? implode(',', array_map('trim', $_POST['sourcehead'])) : '';
        $Valuestochoose4 = isset($_POST['telecaller']) ? implode(',', array_map('trim', $_POST['telecaller'])) : '';
        $Valuestochoose5 = isset($_POST['sitehead']) ? implode(',', array_map('trim', $_POST['sitehead'])) : '';
        
        if($mainid == ''){
            $query1 = "INSERT INTO Assign_Project(`date`,`project_id`,`SiteHead`,`SourceHead`,`Sourcing_Manager`,`Closing_Manager`,`Receptionist`,`Telecaller`,`status`)
                       VALUES ('$dt1','$Select_Project','$Valuestochoose5','$Valuestochoose3','$Valuestochoose','$Valuestochoose1','$Valuestochoose2','$Valuestochoose4','1')";
        } else {
            $query1 = "UPDATE Assign_Project 
                       SET SiteHead='$Valuestochoose5', SourceHead='$Valuestochoose3', Sourcing_Manager='$Valuestochoose', Closing_Manager='$Valuestochoose1', 
                           Receptionist='$Valuestochoose2', Telecaller='$Valuestochoose4' 
                       WHERE assign_project_id='$mainid'";
        }
        
        if($con->query($query1) === TRUE) {
            echo '<script type="text/javascript">
                    Swal.fire({
                        icon: "success",
                        title: "successful",
                    }).then(function(){window.location.href = "Assign_Project.php";})
                  </script>';
        } else {
            echo "Error: " . $query1 . "<br>" . $con->error; 
        }
    }
?>