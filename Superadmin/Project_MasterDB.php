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
$dt1 = date('Y-m-d');

if (isset($_POST["submit"])) {
    // Escape user inputs
    $project = mysqli_real_escape_string($con, $project);
    $phead = mysqli_real_escape_string($con, $phead);
    $rera = mysqli_real_escape_string($con, $rera);
    $paccholder = mysqli_real_escape_string($con, $paccholder);
    $paddress = mysqli_real_escape_string($con, $paddress);
    $paccno = mysqli_real_escape_string($con, $paccno);
    $pbank = mysqli_real_escape_string($con, $pbank);
    $pifsc = mysqli_real_escape_string($con, $pifsc);
    $pbranch = mysqli_real_escape_string($con, $pbranch);
    $pmicr = mysqli_real_escape_string($con, $pmicr);
    
    // Handle project logo image upload
    if (!empty($_FILES['image']['name'])) {
        $tmpFilePath1 = $_FILES['image']['tmp_name'];
        $newFilePath1 = "uploads/project/" . $_FILES['image']['name'];
        move_uploaded_file($tmpFilePath1, '../' . $newFilePath1);
        $imgsrc1 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath1;
    } else {
        $imgsrc1 = !empty($imagename) ? mysqli_real_escape_string($con, $imagename) : '';
    }

    // Handle brochure upload
    if (!empty($_FILES['brochure']['name'])) {
        $tmpFilePath2 = $_FILES['brochure']['tmp_name'];
        $newFilePath2 = "uploads/brochure/" . $_FILES['brochure']['name'];
        move_uploaded_file($tmpFilePath2, '../' . $newFilePath2);
        $broc1 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath2;
    } else {
        $broc1 = !empty($brochureup) ? mysqli_real_escape_string($con, $brochureup) : '';
    }

    // Handle video upload
    if (!empty($_FILES['video']['name'])) {
        $tmpFilePath2 = $_FILES['video']['tmp_name'];
        $newFilePath2 = "uploads/video/" . $_FILES['video']['name'];
        move_uploaded_file($tmpFilePath2, '../' . $newFilePath2);
        $video1 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath2;
    } else {
        $video1 = !empty($videoup) ? mysqli_real_escape_string($con, $videoup) : '';
    }

    // Handle costsheet upload
    if (!empty($_FILES['costsheet']['name'])) {
        $tmpFilePath2 = $_FILES['costsheet']['tmp_name'];
        $newFilePath2 = "uploads/costsheet/" . $_FILES['costsheet']['name'];
        move_uploaded_file($tmpFilePath2, '../' . $newFilePath2);
        $costsheet1 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath2;
    } else {
        $costsheet1 = !empty($costsheetup) ? mysqli_real_escape_string($con, $costsheetup) : '';
    }

    if ($mainid == '') {
        // Define available colors for new project
        $colors = array("#FF0000", "#FF1493", "#663399", "#0000FF", "#006400", "#808000", "#FF4500", "#4B0082", "#008080", "#FF8C00", "#00a1ff", "#800000", "#FFD700");
        $colorcount = count($colors);
        $setcolor = '';
        
        // Find an available default color
        for ($i = 0; $i < $colorcount; $i++) {
            $color = $colors[$i];
            $query = "SELECT * FROM Project WHERE status='1' AND default_color='$color'";
            $result = mysqli_query($con, $query);
            $rowcount = mysqli_num_rows($result);
            if ($rowcount == 0) {
                $setcolor = $color;
                break;
            }
        }
        
        // Insert new project
        $query = "INSERT INTO Project(`date`, `project_logo`, `project_name`, `phead`, `project_rera`, `paccholder`, `paddress`, `brochure`, `video`, `costsheet`, `status`, `default_color`, `paccno`, `pbank`, `pifsc`, `pbranch`, `pmicr`)
                  VALUES ('$dt1', '$imgsrc1', '$project', '$phead', '$rera', '$paccholder', '$paddress', '$broc1', '$video1', '$costsheet1', '1', '$setcolor', '$paccno', '$pbank', '$pifsc', '$pbranch', '$pmicr')";
    } else {
        // Update existing project
        $query = "UPDATE Project SET project_logo='$imgsrc1', project_name='$project', phead='$phead', project_rera='$rera', paccholder='$paccholder', paddress='$paddress', brochure='$broc1', 
        video='$video1', costsheet='$costsheet1', paccno='$paccno', pbank='$pbank', pifsc='$pifsc', pbranch='$pbranch' , pmicr='$pmicr' WHERE project_id='$mainid'";
    }
    
    // Execute the query
    if ($con->query($query) === TRUE) {
        echo '<script type="text/javascript">
                Swal.fire({
                    icon: "success",
                    title: "successful",
                }).then(function(){window.location.href = "Project_Master.php";})
            </script>';
    } else {
        echo "Error: " . $query . "<br>" . $con->error;
    }
}
?>
