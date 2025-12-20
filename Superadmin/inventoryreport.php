<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); } 
include("../db.php");
    
    $id=$_SESSION['username'];
    $buildingname = $_POST['buiname'];
    $filterid = $_POST['filterid'];
    
  	$query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    if (isset($_POST['updatetstatus'])) {
        $bookiid = $_POST['bookiid'];
        $status = $_POST['status'];
        
        // First update query
        $postQuery = "UPDATE Booking SET booked=? WHERE booking_id=?";
        $postStmt = $con->prepare($postQuery);
        $postStmt->bind_param('ss', $status, $bookiid);
        $postStmt->execute();
        
        // Second update query
        $secondQuery = "UPDATE inventery SET availability=? WHERE book_id=?";
        $secondStmt = $con->prepare($secondQuery);
        $secondStmt->bind_param('ss', $status, $bookiid);
        $secondStmt->execute();
        
        // Handle file uploads
        if (!empty($_FILES['documents']['name'][0])) {
            $uploadDirectory = '../uploads/documents/'; // Folder to save documents
            foreach ($_FILES['documents']['tmp_name'] as $key => $tmpName) {
                $docName = $_FILES['documents']['name'][$key];
                $docTmpName = $_FILES['documents']['tmp_name'][$key];
                $docSize = $_FILES['documents']['size'][$key];
                $docError = $_FILES['documents']['error'][$key];
                $docType = $_FILES['documents']['type'][$key];
                
                // Allowed file types
                $allowed = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt');
                $fileExt = explode('.', $docName);
                $fileActualExt = strtolower(end($fileExt));
                
                if (in_array($fileActualExt, $allowed)) {
                    if ($docError === 0) {
                        // Define new document name with 4-digit unique identifier
                        $uniqueId = sprintf("%04d", rand(0, 9999));
                        $docNewName = $uniqueId . "_" . $docName;
                        $docDestination = $uploadDirectory . $docNewName;
                        
                        // Move uploaded file to the designated folder
                        if (move_uploaded_file($docTmpName, $docDestination)) {
                            // Prepare the file URL
                            $fileUrl = 'https://' . $_SERVER['SERVER_NAME'] . '/uploads/documents/' . $docNewName;
                            
                            // Insert document path into the database
                            $docQuery = "INSERT INTO documents (bookid, img, status) VALUES (?, ?, '1')";
                            $docStmt = $con->prepare($docQuery);
                            $docStmt->bind_param('ss', $bookiid, $fileUrl);
                            $docStmt->execute();
                        } else {
                            echo '<script>alert("Error uploading document");</script>';
                        }
                    } else {
                        echo '<script>alert("Error in the document file");</script>';
                    }
                } else {
                    echo '<script>alert("File type not allowed");</script>';
                }
            }
        }
        
        if ($postStmt && $secondStmt) {
            echo '<form id="redirectForm" method="post" action="inventoryreport.php">';
            echo '<input type="hidden" name="buiname" value="' . htmlspecialchars($buildingname) . '">';
            echo '</form>';
            echo '<script type="text/javascript">';
            echo 'console.log(document.getElementById("redirectForm"));';
            echo 'document.getElementById("redirectForm").submit();';
            echo '</script>';
        } else {
            echo '<script>alert("Error updating status");</script>';
        }
        
    }
?>
    
<html class="loading" lang="en" data-textdirection="ltr">
    <!-- BEGIN: Head-->
    
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Inventory Report</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/pickers/daterange/daterangepicker.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
	<!-- END: Page CSS-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
    h4{
        text-align:center;
        color:#000;
        font-weight:800;
    }
    h3{
        color:#000;
        font-weight:800;
    }
    .col-lg-1{
        text-align:center;
        border-radius:5px;
    }
    .modal-header .close {
         padding: 0rem; 
        margin: -4rem -0.6rem -1rem -10px;
    }
    .abcd{
        font-weight: 700;
        color: #000c;
    }
    </style>
  </head>
 
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu-modern 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    
    <?php include('header.php'); ?> 
	
<!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        
        <section id="colors">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header"><h3 style="text-align:center;">Building</h3></div>
                            <form method="post">
                                <div class="row" style="padding:0 30px">
                                    <div class="col-4">
                                        <label>Select Building</label>
                                        <select name="buiname" id="buiname" class="form-control" required>
                                            <option value="" selected> </option>
                                            <?php
                                                $query2 = "SELECT * FROM inventery a INNER JOIN Project b ON a.building=b.project_id WHERE a.status='1' GROUP BY a.building";
                                                $result2 = mysqli_query($con, $query2);
                                                while ($row2 = mysqli_fetch_array($result2)) {
                                                    $building = $row2['building'];
                                                    $project_name = $row2['project_name'];
                                                    $selected = ($building == $buildingname) ? 'selected' : '';
                                                    echo '<option value="' . $building . '" ' . $selected . '>' . $project_name . '</option>';
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <!--<div class="col-4">-->
                                    <!--    <label>Select Wing</label>-->
                                    <!--    <select name="buiwing" id="buiwing" class="form-control" required>-->
                                    <!--        <option value="" selected> </option>-->
                                            <?php
                                                // if (isset($_POST['buiname'])) {
                                                //     $buildingName = $_POST['buiname'];
                                                //     $query3 = "SELECT wing FROM `inventery` WHERE building='$buildingName' AND status='1' GROUP BY wing";
                                                //     $result3 = mysqli_query($con, $query3);
                                                //     while ($row3 = mysqli_fetch_array($result3)) {
                                                //         $wing = $row3['wing'];
                                                //         $selected = ($wing == $_POST['buiwing']) ? 'selected' : '';
                                                //         echo '<option value="' . $wing . '" ' . $selected . '>' . $wing . '</option>';
                                                //     }
                                                // }
                                            ?>
                                    <!--    </select>-->
                                    <!--</div>-->
                                    <div class="col-4" style="align-self:end;">
                                        <button type="submit" class="btn btn-primary">Show</button>
                                    </div>
                                </div>
                            </form>
                            
                    </div>
                </div>
            </div>
        </section>
        
            
                <section id="building">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-title" style="text-align-last:right;">
                                        <a onclick="submitForm('1')"><i class="fa fa-user text-warning"> Unsold</i></a> | 
                                        <a onclick="submitForm('Sold')"><i class="fa fa-user text-warning"> Sold</i></a> | 
                                        <a onclick="submitForm('SoldLP')"><i class="fa fa-user text-warning"> Sold LP</i></a> | 
                                        <a onclick="submitForm('SoldNL')"><i class="fa fa-user text-warning"> Sold NL</i></a> | 
                                        <a onclick="submitForm('RegisterLP')"><i class="fa fa-user text-warning"> Register LP</i></a> |  
                                        <a onclick="submitForm('RegisterPD')"><i class="fa fa-user text-warning"> Register PD</i></a> | 
                                        <a onclick="submitForm('RegisterNL')"><i class="fa fa-user text-warning"> Register NL</i></a>
                                    </div>
                                </div>
                                <div class="card-content collapse show">
                                    <div class="card-body card-dashboard">
                                        <p class="card-text"></p>
                                        <div class="table-responsive">
                						
                						<?php
                						    if($filterid == ''){
                                    			$query="SELECT * from inventery where status='1' and building='$buildingname'";
                    						}else{
                    						    if($filterid == '1'){
                    						        $query="SELECT * from inventery where status='1' and building='$buildingname' and availability=''";
                    						    }else{
                    						        $query="SELECT * from inventery where status='1' and building='$buildingname' and availability='$filterid'";
                    						    }
                    						}
                                            $result=mysqli_query($con,$query);
                							if (mysqli_affected_rows($con)) {
                                                echo '<table class="table table-striped table-bordered file-export">';
                                                echo '<thead>';
                                                echo '<tr>';
                                                echo '<th>Wing</th>';
                                                echo '<th>Floor</th>';
                                                echo '<th>Flat No.</th>';
                                                echo '<th>Flat Type</th>';
                                                echo '<th>Rera Area</th>';
                                                echo '<th>Usable Area</th>';
                                                echo '<th>Availablity</th>';
                                                echo '<th>Closing Manager</th>';
                                                echo '<th>Sourcing Manager</th>';
                                                echo '<th>CP</th>';
                                                echo '<th>Telecaller</th>';
                                                echo '<th>Client Name</th>';
                                                echo '<th>Mobile</th>';
                                                echo '<th>Unit Cost</th>';
                                                echo '<th>Stamp Duty</th>';
                                                echo '<th>Registration</th>';
                                                echo '<th>GST</th>';
                                                echo '<th>Legal</th>';
                                                echo '<th>Parking</th>';
                                                echo '<th>Package 1</th>';
                                                echo '<th>Society Development</th>';
                                                echo '<th>Maintenance</th>';
                                                echo '<th>Package 2</th>';
                                                echo '<th>Agreement Value</th>';
                                                echo '<th>Amenities Charges</th>';
                                                echo '<th>Other Charges</th>';
                                                echo '</tr>';
                                                echo '</thead>';
                                                echo '<tbody>';
                                                
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $closename = $sourcename = $telename = $cpname = $visit_by = $fname1 = $lname1 = $mobile1 = $totalpack = $unitcost = $agreementvalue = $stampduty = $registration = $gst = $societydevlopment = $legal = $Parking = $maintenance = $amenitiescharges = $othercharges = '';
                                                    
                                                    $bid = $row['id'];
                                                    $bookid = $row['book_id'];
                                                    $build = $row['building'];
                                                    $win = $row['wing'];
                                                    $floo = $row['floor'];
                                                    $fla = $row['flat'];
                                                    $flatarea = $row['flat_area'];
                                                    $flatty = $row['flat_type'];
                                                    $usable_area = $row['usable_area'];
                                                    $availa = $row['availability'];
                                                    $status = $row['status'];
                                                    
                                                    if ($bookid != '') {
                                                        $query1 = "SELECT * from Booking where booking_id ='$bookid'";
                                                        $result1 = mysqli_query($con, $query1);
                                                        while ($row1 = mysqli_fetch_array($result1)) {
                                                            $close_id = $row1['close_id'];
                                                            $src_id = $row1['src_id'];
                                                            $cp_id = $row1['cp_id'];
                                                            $tele_id = $row1['tele_id'];
                                                            $fname1 = $row1['fname1'];
                                                            $lname1 = $row1['lname1'];
                                                            $mobile1 = $row1['mobile1'];
                                                            $unitcost = $row1['unitcost'];
                                                            $stampduty = $row1['stampduty'];
                                                            $registration = $row1['registration'];
                                                            $gst = $row1['gst'];
                                                            $legal = $row1['legal'];
                                                            $Parking = $row1['Parking'];
                                                            $totalpack = $row1['totalpack'];
                                                            $societydevlopment = $row1['societydevlopment'];
                                                            $maintenance = $row1['maintenance'];
                                                            $pack2 = $row1['pack2'];
                                                            $agreementvalue = $row1['agreementvalue'];
                                                            $amenitiescharges = $row1['amenitiescharges'];
                                                            $othercharges = $row1['othercharges'];
                                                            
                                                            $query2 = "SELECT * from Staff where staff_id ='$close_id'";
                                                            $result2 = mysqli_query($con, $query2);
                                                            while ($row2 = mysqli_fetch_array($result2)) {
                                                                $closename = $row2['fullname'];
                                                            }
                                                            $query3 = "SELECT * from Staff where staff_id ='$src_id'";
                                                            $result3 = mysqli_query($con, $query3);
                                                            while ($row3 = mysqli_fetch_array($result3)) {
                                                                $sourcename = $row3['fullname'];
                                                            }
                                                            $query4 = "SELECT * from Staff where staff_id ='$tele_id'";
                                                            $result4 = mysqli_query($con, $query4);
                                                            while ($row4 = mysqli_fetch_array($result4)) {
                                                                $telename = $row4['fullname'];
                                                            }
                                                            $query5 = "SELECT * from CP_Details where id ='$cp_id'";
                                                            $result5 = mysqli_query($con, $query5);
                                                            while ($row5 = mysqli_fetch_array($result5)) {
                                                                $cpname = $row5['name'];
                                                            }
                                                        }
                                                    }
                                                    
                                                    echo '<tr class="odd gradeX">';
                                                    echo '<td>' . $win . '</td>';
                                                    echo '<td>' . $floo . '</td>';
                                                    echo '<td><a href="#" onclick="abc('.$bookid.')" data-toggle="modal" data-target="#zoomIn">' . $fla . '</a></td>';
                                                    echo '<td>' . $flatty . '</td>';
                                                    echo '<td>' . $flatarea . '</td>';
                                                    echo '<td>' . $usable_area . '</td>';
                                                    echo '<td><a href="#" onclick="status('.$bookid.');seedocuments('.$bookid.')" data-toggle="modal" data-target="#status">'.$availa.'</a></td>';
                                                    echo '<td>' . $closename . '</td>';
                                                    echo '<td>' . $sourcename . '</td>';
                                                    echo '<td>' . $cpname . '</td>';
                                                    echo '<td>' . $telename . '</td>';
                                                    echo '<td>' . $fname1 . ' ' . $lname1 . '</td>';
                                                    echo '<td>' . $mobile1 . '</td>';
                                                    echo '<td>' . $unitcost . '</td>';
                                                    echo '<td>' . $stampduty . '</td>';
                                                    echo '<td>' . $registration . '</td>';
                                                    echo '<td>' . $gst . '</td>';
                                                    echo '<td>' . $legal . '</td>';
                                                    echo '<td>' . $Parking . '</td>';
                                                    echo '<td>' . $totalpack . '</td>';
                                                    echo '<td>' . $societydevlopment . '</td>';
                                                    echo '<td>' . $maintenance . '</td>';
                                                    echo '<td>' . $pack2 . '</td>';
                                                    echo '<td>' . $agreementvalue . '</td>';
                                                    echo '<td>' . $amenitiescharges . '</td>';
                                                    echo '<td>' . $othercharges . '</td>';
                                                    echo '</tr>';
                                                }
                                                echo '</tbody>';
                                                echo '</table>';
                                            }
                							mysqli_close($con);
                						?>
                					</div>
                					
                				</div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
    <form id="postForm"  method="post" style="display:none;"><input type="hidden" name="filterid" id="idInput"><input type="hidden" name="buiname" value="<?= $buildingname ?>"></form>
    <!-- END: Content-->
    <script>
        function submitForm(id) {
            document.getElementById('idInput').value = id;
            document.getElementById('postForm').submit();
        }
        
        function status(bookid) {
            document.getElementById('bookiid').value = bookid;
        }
        
        function confirmSubmission() {
            return confirm("Are you sure you want to submit the form?");
        }
    </script>
    
    <script type="text/javascript">
        function deletedocu(id){
           var r=confirm("Are you sure? You want to Delete Document?");
            if (r==true){
            $('#hide' + id).css('display', 'none');
            var tablename = "documents";
                $.ajax({
                type: "POST",
                url: "delete.php",
                    data:{id:id,tablename:tablename},
                })
                .done(function(data){
                var response = $.parseJSON(data);
                console.log(data);
                    })
                    .fail(function(){
                    alert("Oops!!");
                });          
            }
        };
    </script>
	<?php include('footer.php'); ?>
    <?php include('../popups/showbookdata.php') ?>
    <?php include('../popups/document.php') ?>
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/daterange/daterangepicker.js"></script>
    <script src="../app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/extensions/jquery.steps.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js"></script>
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/vendors/js/pickers/miniColors/jquery.minicolors.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/spectrum/spectrum.js"></script>
    <script src="../app-assets/js/scripts/pickers/colorpicker/picker-color.min.js"></script>
    <script src="../app-assets/js/scripts/forms/form-repeater.min.js"></script>
    <!-------excel shett---->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/js/scripts/tables/datatables/datatable-advanced.min.js"></script>
    <!--<script src="../app-assets/js/scripts/forms/wizard-steps.min.js"></script>-->
    <!-------excel shett---->
  </body>
</html>