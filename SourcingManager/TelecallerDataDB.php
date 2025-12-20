<?php
session_start();
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css">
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
    $time1 = date('H:i:s');
    
    if ($_FILES['excelfile']['name']) {
        $filename = explode(".", $_FILES['excelfile']['name']);
        if (end($filename) == 'csv') {
            $handle = fopen($_FILES['excelfile']['tmp_name'], "r");

            if ($handle !== false) {
                
                $sql = "SELECT MAX(sheet) as msh FROM `teledata` WHERE status IN ('0', '1', '2', '3', '4')";
                $result = mysqli_query($con, $sql);
                $row = mysqli_fetch_assoc($result);
                $msh = $row['msh'];
                $msh11 = ($msh === null) ? 1 : $msh + 1;
                
                $firstRow = true;
                $columnError = false;
                
                while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                    // Check if each row has exactly 3 columns
                    if (count($data) !== 3) {
                        $columnError = true;
                        break;
                    }

                    if ($firstRow) {
                        $firstRow = false;
                        continue;
                    }
                    
                    $item1 = !empty($data[0]) ? mysqli_real_escape_string($con, $data[0]) : '';
                    $item2 = !empty($data[1]) ? mysqli_real_escape_string($con, $data[1]) : '';
                    $item3 = !empty($data[2]) ? mysqli_real_escape_string($con, $data[2]) : '';

                    if (empty($item1) || empty($item2)) { continue; }
                    
                    $query1 = "SELECT fullname FROM `Staff` WHERE staff_id = '$sourceid'";
                    $result1 = mysqli_query($con, $query1);
                    $soname = ($row2 = mysqli_fetch_array($result1)) ? $row2['fullname'] : '';

                    // Check if the number already exists
                    $checkQuery = "SELECT * FROM teledata WHERE number = '$item2'";
                    $checkResult = mysqli_query($con, $checkQuery);
                    
                    $status = mysqli_num_rows($checkResult) > 0 ? '4' : '2';

                    $query = "INSERT INTO teledata (project, cdate, name, number, email, sheet, status, cpid, sourceid, fromex)
                              VALUES ('$project', '$dt1', '$item1', '$item2', '$item3', '$msh11', '$status', '$cpid', '$sourceid', 'SM-$soname')";

                    if (!mysqli_query($con, $query)) {
                        echo "Error: " . mysqli_error($con);
                    }
                }
                fclose($handle);

                // Handle column error if detected
                if ($columnError) {
                    echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "error",
                            title: "Invalid file format",
                            text: "The CSV file must contain exactly 3 columns: name, number, and email.",
                        }).then(function() {
                            window.location.href = "TelecallerData.php";
                        });
                    </script>';
                } else {
                    $newquery = "INSERT INTO `Notification`(`project_id`, `notify_date`, `notify_time`, `notify_head`, `notify_status`, `cstatus`, `telesite`, `telesuper`)
                                 VALUES ('$project', '$dt1', '$time1', 'New telecaller data from Sourcing Manager', 'inserted', '1', '1', '1')";
                    mysqli_query($con, $newquery);

                    echo '<script type="text/javascript">
                        Swal.fire({
                            icon: "success",
                            title: "File Inserted successfully",
                        }).then(function() {
                            window.location.href = "TelecallerData.php";
                        });
                    </script>';
                }
            } else {
                echo "Error opening file.";
            }
        } else {
            echo '<script type="text/javascript">
                Swal.fire({
                    icon: "error",
                    title: "Invalid file format",
                    text: "Please upload a CSV file.",
                }).then(function() {
                    window.location.href = "TelecallerData.php";
                });
            </script>';
        }
    }
?>
