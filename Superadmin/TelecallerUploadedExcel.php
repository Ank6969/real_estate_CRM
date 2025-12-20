<?php
session_start();
include("../db.php");
$query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
    
    $cont = $_POST['cont'] ?? '';
    $descr = $_POST['descr'] ?? '';
    
    if (isset($_POST['startSheet'])) {
        $sheet = isset($_POST['sheet']) ? $_POST['sheet'] : '';
        $teleid = isset($_POST['teleid']) ? $_POST['teleid'] : '';
        
        $updateQuery = "UPDATE teledata SET scall = ?, tele_id = ? WHERE sheet = ?";
        $updateStmt = $con->prepare($updateQuery);
        if ($updateStmt) {
            $status = 1;
            $updateStmt->bind_param('ssi', $status, $teleid, $sheet);
            if ($updateStmt->execute()) {
                $success = "Start";
                header("refresh:1;");
            } else {
                $err = "Error: " . $updateStmt->error;
            }
        }
    }
    
    if (isset($_POST['stopSheet'])) {
        $sheet = isset($_POST['sheet']) ? $_POST['sheet'] : '';
        
        $updateQuery = "UPDATE teledata SET scall = ? WHERE sheet = ? and contacted=''";
        $updateStmt = $con->prepare($updateQuery);
        if ($updateStmt) {
            $status = '';
            $updateStmt->bind_param('si', $status, $sheet);
            if ($updateStmt->execute()) {
                $success = "Stop";
                header("refresh:1;");
            } else {
                $err = "Error: " . $updateStmt->error;
            }
        }
    }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Telecaller Uploaded Excel</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
    <!-- END: Page CSS-->
    <style>
        .btn{
            padding: 5px 10px;
        }
    </style>
  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header pb-0"><h4 class="card-title">Telecaller Uploaded Excel</h4></div>
                            <div class="card-content collapse show">
                                <div class="card-body card-dashboard">
                                    <p class="card-text"></p>
                                    <div class="table-responsive">
            						<?php
                                        // Query to fetch the data and order by sheet in descending order
                                        $query = "SELECT a.sheet, a.fromex, c.mobile, b.project_name, a.cdate
                                            FROM teledata a INNER JOIN Project b ON a.project = b.project_id LEFT JOIN CP_Details c ON c.id = a.cpid WHERE (a.status = '1' OR a.status = '3')
                                            GROUP BY a.sheet";
                                        $result = mysqli_query($con, $query);
                                        if(mysqli_num_rows($result) > 0) {
                                            echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo '<th>Start / Stop</th>';
                                            echo '<th>Data</th>';
                                            echo '<th>Sheet No.</th>';
                                            echo '<th>Date</th>';
                                            echo '<th>Project</th>';
                                            echo '<th>From Name</th>';
                                            echo '<th>Number</th>';
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            
                                            while($row = mysqli_fetch_array($result)) {
                                                $sheet = $row['sheet'];
                                                $cdate = $row['cdate'];
                                                $name = $row['fromex'];
                                                $mobile = $row['mobile'];
                                                $project_name = $row['project_name'];
                                                
                                                // Check the conditions for showing the button
                                                $queryStop = "SELECT * FROM teledata WHERE sheet='$sheet' AND scall='1' AND contacted='' AND (status='1' OR status='3')";
                                                $resultStop = mysqli_query($con, $queryStop);
                                                $stopcount = mysqli_num_rows($resultStop);
                                                
                                                $queryStart = "SELECT * FROM teledata WHERE sheet='$sheet' AND scall='' AND (status='1' OR status='3')";
                                                $resultStart = mysqli_query($con, $queryStart);
                                                $startcount = mysqli_num_rows($resultStart);
                                                
                                                $queryDone = "SELECT * FROM teledata WHERE sheet='$sheet' AND scall='1' AND contacted IS NOT NULL AND contacted != '' AND (status='1' OR status='3')";
                                                $resultDone = mysqli_query($con, $queryDone);
                                                $donecount = mysqli_num_rows($resultDone);
                                                
                                                echo '<tr class="odd gradeX">';
                                                echo '<td>';
                                                if ($stopcount > 0) {
                                                    echo '<button type="button" class="btn btn-danger" onclick="stop('.$sheet.')">Stop</button> <button type="button" class="btn btn-danger" onclick="delette('.$sheet.')">Delete</button>';
                                                } else if ($startcount > 0) {
                                                    echo '<button type="button" class="btn btn-success" style="background-color: #28d094!important;" onclick="change('.$sheet.')">Start</button> <button type="button" class="btn btn-danger" onclick="delette('.$sheet.')">Delete</button>';
                                                } else if ($donecount > 0) {
                                                    echo '<button type="button" class="btn btn-success">Done</button> <button type="button" class="btn btn-danger" onclick="delette('.$sheet.')">Delete</button>';
                                                }
                                                echo '</td>';
                                                echo '<td><a href="cpexceldata.php?sheet='.$sheet.'">See Data</a></td>';
                                                echo '<td>'.$sheet.'</td>';
                                                echo '<td>'.$cdate.'</td>';
                                                echo '<td>'.$project_name.'</td>';
                                                echo '<td>'.$name.'</td>';
                                                echo '<td>'.$mobile.'</td>';
                                                echo '</tr>';
                                            }
                                            
                                            echo '</tbody>';
                                            echo '</table>';
                                        }
                                    ?>
                                    
                					</div>
                				</div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    
    <?php include('footer.php'); ?>
    
    <div class="modal" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Approve Sheet</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="approveForm">
                        <div class="form-group">
                            <label for="teleid">Select Telecaller:</label>
                            <select class="form-control" id="teleid" name="teleid">
                                <option value=" ">All</option>
                                <?php
                                    $query4="SELECT * FROM `Staff` where status='1' AND role_id='8'";
                                    $result4=mysqli_query($con,$query4)or die(mysqli_error());
                                    while($row4=mysqli_fetch_array($result4))
                            	        {
                            	            $staff_id=$row4['staff_id'];
                            	            $fullname=$row4['fullname'];
                            	            
                            	           echo '<option value="'.$staff_id.'">'.$fullname.'</option>'; 
                            	        }
                            	?>
                            </select>
                        </div>
                        <input type="hidden" id="sheet" name="sheet" value="">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm()">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        function change(sheet) {
            document.getElementById('sheet').value = sheet;
            $('#approveModal').modal('show');
        }
        function submitForm() {
            if (confirm("Are you sure you want to start this sheet?")) {
                var sheet = document.getElementById('sheet').value;
                var teleid = document.getElementById('teleid').value;
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "TelecallerUploadedExcel.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = xhr.responseText;
                        if (response.indexOf("Approved") !== -1) {
                            alert("Sheet Start");
                            location.reload(); // Refresh the page
                        } else {
                            alert("Error: " + response);
                        }
                    }
                };
                xhr.send("startSheet=1&sheet=" + encodeURIComponent(sheet) + "&teleid=" + encodeURIComponent(teleid));
            }
        }
        function stop(sheet) {
            if (confirm("Are you sure you want to stop this sheet?")) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "TelecallerUploadedExcel.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = xhr.responseText;
                        if (response.indexOf("Approved") !== -1) {
                            alert("Sheet Stop");
                            location.reload(); // Refresh the page
                        } else {
                            alert("Error: " + response);
                        }
                    }
                };
                xhr.send("stopSheet=1&sheet=" + sheet);
            }
        }
    </script>
    <script type="text/javascript">
        function delette(id){
            var r=confirm("Are you sure? You want to Delete Sheet?");
            if (r==true)
            {
            var tablename = "teleupload";
                $.ajax({
                type: "POST",
                url: "delete.php",
                    data:{id:id,tablename:tablename},
                })
                .done(function(data){
                 var response = $.parseJSON(data);
                 console.log(data);
                    window.location="TelecallerUploadedExcel.php";
                    alert("Your Details Deleted SuccessFully");
                    })
                    .fail(function(){
                    alert("Oops!!");
                });          
            }
        };
    </script>
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/tables/jszip.min.js"></script>
    <script src="../app-assets/vendors/js/tables/pdfmake.min.js"></script>
    <script src="../app-assets/vendors/js/tables/vfs_fonts.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.html5.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.print.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.colVis.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>