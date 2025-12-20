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
            
            
            // Check for required fields
            $requiredFields = ['name', 'mobile', 'username', 'password'];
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
                            window.location.href = "CP_Excel.php";
                        });
                    </script>';
            } else {
                // Add 'projectin' (building/project_id) and 'status' to the header string
                $headerString = implode(",", array_map(function ($header) use ($con) {
                    return mysqli_real_escape_string($con, $header);
                }, $headers)) . ',Sourcing_ID,date,status';
                
                while ($data = fgetcsv($handle)) {
                    $values = [];
                    for ($i = 0; $i < $headerCount; $i++) {
                        $item = (!empty($data[$i])) ? mysqli_real_escape_string($con, $data[$i]) : '';
                        $values[] = "'$item'";
                    }
                    
                    // Get the selected project/building ID from POST
                    $sourceid = mysqli_real_escape_string($con, $_POST['sourceid']);
                    $name = mysqli_real_escape_string($con, $data[array_search('name', $headers)]);
                    $mobile = mysqli_real_escape_string($con, $data[array_search('mobile', $headers)]);
                    $username = mysqli_real_escape_string($con, $data[array_search('username', $headers)]);
                    $password = mysqli_real_escape_string($con, $data[array_search('passsword', $headers)]);
                    
                    // Check if the combination of building, wing, floor, flat, and flat_type exists
                    $checkQuery = "SELECT * FROM CP_Details WHERE Sourcing_ID = '$sourceid' AND name = '$name' AND mobile = '$mobile' AND username = '$username' AND password = '$password'";
                    $checkResult = mysqli_query($con, $checkQuery);
                    
                    if (mysqli_num_rows($checkResult) == 0) {
                        // Add building and status to the values array
                        $values[] = "'$sourceid'"; // Add building ID
                        $values[] = "'$dt1'"; // Add date
                        $values[] = "'1'"; // Add status as '1'
                        
                        $valueString = implode(",", $values);
                        
                        // Insert into inventory table with project/building ID and status
                        $insertQuery = "INSERT INTO CP_Details ($headerString) VALUES ($valueString)";
                        mysqli_query($con, $insertQuery);
                    }
                }
                
                fclose($handle);
                
                echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "success",
                            title: "File inserted successfully",
                        }).then(() => {
                            window.location.href = "CP_Excel.php";
                        });
                        setTimeout(function() {
                            window.location.href = "CP_Excel.php";
                        }, 3000);
                    </script>';
            }
        } else {
            echo '<script type="text/javascript">
                    alert("Invalid file format, please upload a CSV file.");
                    window.location.href = "CP_Excel.php";
                </script>';
        }
    }

// include('../db.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// $dt1 = date('Y-m-d');
// extract($_POST);
// if ($_FILES['excelfile']['name']) {
//     $filename = explode(".", $_FILES['excelfile']['name']);
//     if ($filename[1] == 'csv') {
//         $handle = fopen($_FILES['excelfile']['tmp_name'], "r");
//         $count = 0;
        
//         while ($data = fgetcsv($handle)) {
//             if ($count > 0) {
//                 // Check if the entire row is empty
//                 $allEmpty = true;
//                 $items = [];
                
//                 // Loop through each column to check and assign default values if empty
//                 for ($i = 0; $i < 10; $i++) {
//                     if (isset($data[$i]) && !empty($data[$i])) {
//                         // If the column has data, sanitize and assign it
//                         $items[$i] = "'" . mysqli_real_escape_string($con, $data[$i]) . "'";
//                         $allEmpty = false;
//                     } else {
//                         // Assign default value if the column is empty
//                         $items[$i] = "'No Data'";  // Default value for all columns
//                     }
//                 }

//                 // If all columns are empty, assign default value for all
//                 if ($allEmpty) {
//                     $items = array_fill(0, 10, "'No Data'"); // Default value for all columns
//                 }

//                 // Unpack the array for easier reference
//                 list($item1, $item2, $item3, $item4, $item5, $item6, $item7, $item8, $item9, $item10) = $items;

//                 // Prepare the SQL query with the data
//                 $query = "INSERT INTO CP_Details (Sourcing_ID, date, name, email, mobile, company, rera, gst, aadhar_no, pan_no, username, password, status) 
//                           VALUES ('$sourceid', '$dt1', $item1, $item2, $item3, $item4, $item5, $item6, $item7, $item8, $item9, $item10, '1')";

//                 // Execute the query and check for errors
//                 if (!mysqli_query($con, $query)) {
//                     echo "Error: " . mysqli_error($con);
//                 }
//             } else {
//                 $count++;
//             }
//         }
        
//         fclose($handle);
//         echo '<script type="text/javascript">
//             Swal.fire({
//                 icon: "success",
//                 title: "File Inserted successfully",
//             }).then(function(){
//                 window.location.href = "CP_Excel.php";
//             });
//         </script>';
//         exit();
//     } else {
//         echo '<script type="text/javascript">
//             Swal.fire({
//                 icon: "error",
//                 title: "Invalid file format, please upload a CSV file.",
//         }).then(function(){window.location.href = "CP_Excel.php";})
//         </script>';
//     }
// }
?>