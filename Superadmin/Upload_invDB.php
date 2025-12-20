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
    
    if ($_FILES['excelfile']['name']) {
        $filename = explode(".", $_FILES['excelfile']['name']);
        if ($filename[1] == 'csv') {
            $handle = fopen($_FILES['excelfile']['tmp_name'], "r");
            $headers = fgetcsv($handle); // Read the headers
            $headerCount = count($headers);
            
            // Map flat_no, rera_area, and usable_area
            $headers = array_map(function($header) {
                return $header === 'flat_no' ? 'flat' : ($header === 'rera_area' ? 'flat_area' : ($header === 'usable_area' ? 'usable_area' : $header));
            }, $headers);
            
            // Check for required fields
            $requiredFields = ['wing', 'floor', 'flat', 'flat_type'];
            $missingFields = [];
            
            foreach ($requiredFields as $field) {
                if (!in_array($field, $headers)) {
                    $missingFields[] = $field;
                }
            }
            
            if (!empty($missingFields)) {
                // If any required fields are missing, display an error message
                echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "error",
                            title: "Please create a proper Excel file with the following missing fields: ' . implode(", ", $missingFields) . '.",
                        }).then(() => {
                            window.location.href = "Upload_inv.php";
                        });
                    </script>';
            } else {
                // Add 'projectin' (building/project_id) and 'status' to the header string
                $headerString = implode(",", array_map(function ($header) use ($con) {
                    return mysqli_real_escape_string($con, $header);
                }, $headers)) . ',building,status';
                
                while ($data = fgetcsv($handle)) {
                    $values = [];
                    for ($i = 0; $i < $headerCount; $i++) {
                        $item = (!empty($data[$i])) ? mysqli_real_escape_string($con, $data[$i]) : '';
                        $values[] = "'$item'";
                    }
                    
                    // Get the selected project/building ID from POST
                    $building = mysqli_real_escape_string($con, $_POST['building']);
                    $wing = mysqli_real_escape_string($con, $data[array_search('wing', $headers)]);
                    $floor = mysqli_real_escape_string($con, $data[array_search('floor', $headers)]);
                    $flat = mysqli_real_escape_string($con, $data[array_search('flat', $headers)]);
                    $flat_type = mysqli_real_escape_string($con, $data[array_search('flat_type', $headers)]);
    
                    // Check if the combination of building, wing, floor, flat, and flat_type exists
                    $checkQuery = "SELECT * FROM inventery WHERE building = '$building' AND wing = '$wing' AND floor = '$floor' AND flat = '$flat' AND flat_type = '$flat_type'";
                    $checkResult = mysqli_query($con, $checkQuery);
                    
                    if (mysqli_num_rows($checkResult) == 0) {
                        // Add building and status to the values array
                        $values[] = "'$building'"; // Add building ID
                        $values[] = "'1'"; // Add status as '1'
                        
                        $valueString = implode(",", $values);
                        
                        // Insert into inventory table with project/building ID and status
                        $insertQuery = "INSERT INTO inventery ($headerString) VALUES ($valueString)";
                        mysqli_query($con, $insertQuery);
                    }
                }
                
                fclose($handle);
                
                echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "success",
                            title: "File inserted successfully",
                        }).then(() => {
                            window.location.href = "Upload_inv.php";
                        });
                        setTimeout(function() {
                            window.location.href = "Upload_inv.php";
                        }, 3000);
                    </script>';
            }
        } else {
            echo '<script type="text/javascript">
                    alert("Invalid file format, please upload a CSV file.");
                    window.location.href = "Upload_inv.php";
                </script>';
        }
    }
?>