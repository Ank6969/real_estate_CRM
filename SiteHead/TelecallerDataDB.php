<?php
session_start();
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

if ($_FILES['excelfile']['name']) {
    $filename = explode(".", $_FILES['excelfile']['name']);
    if (end($filename) == 'csv') {
        $handle = fopen($_FILES['excelfile']['tmp_name'], "r");

        if ($handle !== false) {
            // Retrieve the maximum sheet value for the given project
            $sql = "SELECT MAX(sheet) as msh FROM teledata WHERE (status = '1' OR status = '2' OR status = '3' OR status = '4' OR status = '0')";
            $result = mysqli_query($con, $sql);
            $row = mysqli_fetch_assoc($result);
            $msh = $row['msh'];
            $msh11 = $msh ? $msh + 1 : 1;
            
            $firstRow = true;
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                // Skip the first row if it is a header
                if ($firstRow) {
                    $firstRow = false;
                    continue;
                }
                
                // Check if the CSV row has exactly 3 columns
                if (count($data) != 3) {
                    echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "error",
                            title: "Invalid CSV format. Each row must have exactly 3 columns: Name, Number, and Email.",
                        }).then(function() {
                            window.location.href = "TelecallerData.php";
                        });
                    </script>';
                    exit;  // Stop execution if the file format is incorrect
                }
                
                $item1 = !empty($data[0]) ? mysqli_real_escape_string($con, $data[0]) : '';
                $item2 = !empty($data[1]) ? mysqli_real_escape_string($con, $data[1]) : '';
                $item3 = !empty($data[2]) ? mysqli_real_escape_string($con, $data[2]) : '';
                
                if (empty($item1) || empty($item2)) { continue; }
                
                // Build and execute the SQL insert query
                $checkQuery = "SELECT * FROM teledata WHERE number = '$item2'";
                $checkResult = mysqli_query($con, $checkQuery);
                
                if (mysqli_num_rows($checkResult) > 0) {
                    $query = "INSERT INTO teledata (project, cdate, name, number, email, sheet, status, cpid, sourceid, fromex)
                              VALUES ('$project', '$dt1', '$item1', '$item2', '$item3', '$msh11', '3', '$cpid', '$sourcingid', '$cpname')";
                } else {
                    $query = "INSERT INTO teledata (project, cdate, name, number, email, sheet, status, cpid, sourceid, fromex)
                              VALUES ('$project', '$dt1', '$item1', '$item2', '$item3', '$msh11', '1', '$cpid', '$sourcingid', '$cpname')";
                }
                
                // Insert new record
                if (!mysqli_query($con, $query)) {
                    echo "Error: " . mysqli_error($con);
                }
            }
            fclose($handle);
            
            echo '<script type="text/javascript">
                Swal.fire({
                    icon: "success",
                    title: "File Inserted successfully",
                }).then(function() {
                    window.location.href = "TelecallerData.php";
                });
                </script>';
        } else {
            echo "Error opening file.";
        }
    } else {
        echo '<script type="text/javascript">
            Swal.fire({
                icon: "error",
                title: "Invalid file format, please upload a CSV file.",
            }).then(function() {
                window.location.href = "TelecallerData.php";
            });
            </script>';
    }
}
?>
