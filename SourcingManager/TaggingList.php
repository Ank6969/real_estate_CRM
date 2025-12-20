<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {    
            $mainid4=$row1['staff_id'];
        }
    
    $logo="SELECT * FROM `logo`";
    $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        {
            $logoimage=$logorow['image'];
        }
    
    if (isset($_POST['reupdate'])) {
        $custid = $_POST['custid'];
        $pdate = $_POST['pdate'];
        $postQuery = "UPDATE Customer_Details SET visit_date=? WHERE id=?";
        $postStmt = $con->prepare($postQuery);
        //bind parameters
        $postStmt->bind_param('ss', $pdate, $custid);
        $postStmt->execute();
        if ($postStmt) {
            // $success = "Inventory Updated";
            echo '<script>alert("Reschedule Updated"); window.location.href="TaggingList.php";</script>';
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
    <title>Tagging List</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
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
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->
    <style>
    .abcd{
        font-weight: 700;
        color: #000c;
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
                <div class="card-header"><h4 class="card-title">Tagging Visitor List</h4></div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                        
					    <?php
                            $query2="SELECT b.fullname as sourcingname FROM Customer_Details a inner join Staff b on a.sourceid=b.staff_id where a.src_status='1' and a.sourceid='$mainid4' and a.projectid='$sessionprojectid'";
                            $result2=mysqli_query($con,$query2);
                                while($row2=mysqli_fetch_array($result2))
                                {
                                $source=$row2['sourcingname'];
                                }
    						$query="SELECT * FROM `Customer_Details` where projectid='$sessionprojectid' AND src_status='1' AND sourceid='$mainid4'";
    						$result=mysqli_query($con,$query);
    						if(mysqli_affected_rows($con))
                                {
                                    echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                       echo '<tr>';
                                        echo'<th>Reschedule</th>'; 
                                        echo'<th>SrNo</th>';
                                        echo'<th>Date</th>';
                                        echo'<th>Full Name</th>';
                                        echo'<th>Phone</th>';
                                        echo ' <th>Email</th>';
                                        echo ' <th>Location</th>';
                                        echo ' <th>Configuration</th>';
                                        echo ' <th>Budget</th>';
                                        echo ' <th>Construction Status</th>';
                                        echo ' <th>Purpose of Buying</th>';
                                        echo ' <th>Source of Visit</th>';
							            echo ' <th>Sourcing Manager</th>';
							        
                                        echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
                                    while($row=mysqli_fetch_array($result))
                                    {
                                        $id=$row['id'];
                                        $date=$row['visit_date'];
                                        $fname=$row['fname'];
                                        $lname=$row['lname'];   
                                        $phone=$row['mobile'];
                                        $email=$row['email'];
                                        $resaddress=$row['resaddress'];
                                        $respin=$row['respin'];
                                        $configur=$row['configur'];
                                        $budget=$row['budget'];
                                        $construct=$row['construct'];
                                        $buying=$row['buyingpurpose'];
                                        $visitby=$row['visit'];
                                       
                                        echo'<tr class="odd gradeX">';
                                        echo'<td>
                                            <button type="button" class="btn btn-sm round btn-outline-success" data-toggle="modal" data-target="#rollIn" onclick="custid('.$id.');xyz('.$id.')">
                                                Reschedule
                                            </button></td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$construct.'</td>';
                                        echo'<td>'.$buying.'</td>';
                                        echo'<td>'.$visitby.'</td>';
                                        echo'<td>'.$source.'</td>';
                                        
                                        echo'</tr>';
                                    }
                                    echo'</tbody>';
                                echo'</table>';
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

    <script>
        function update_session_value(value) {
            $.ajax({
                type: "POST",
                url: '../changesession.php',
                data: 'project=' + value,
                dataType: 'json',
                success: function (data) {
                }
            });
            window.location.reload();
        }
    </script>

            <div class="modal animated rollIn text-left" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
				<div class="modal-dialog" role="document">
				    <div class="modal-content">
						<div class="modal-header">
							<h4 class="modal-title" id="myModalLabel41">Reschedule</h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">X</button>
						</div>
						<form action="TaggingList.php" method="post">
							<input type="hidden" name="custid" id="custid">
							<div class="col-md-12 row">
							    <div class="col-md-6">
        							<div class="modal-body">
                                        <label>Date</label>
        								<input type="date" name="pdate" id="pdate" class="form-control">
        							</div>
    							</div>
    							<div class="col-md-6">
        							<div class="modal-body">
                                        <label>Name</label>
        								<input type="text" name="pname" id="pname" class="form-control" readonly>
        							</div>
    							</div>
							</div>
							<div class="modal-footer">
								<button type="submit" name="reupdate" value="reupdate" class="btn btn-outline-primary">Save</button></a>
							</div>
						</form>
					</div>
				</div>
			</div>
			
    <script type="text/javascript">
        function custid(id){
            $('#custid').val(id);
        }
        
        function xyz(id) {
          $.ajax({
            type: "POST",
            url: "../ChannelPartner/getvisitor.php",
            data: { id: id },
            success: function(data) {
              var response = $.parseJSON(data);
                // Valid response data
                console.log(response);
                $('#pdate').val(response.visit_date);
                $('#pname').val(response.fname);
            },
          });
        }
    </script>

    <?php include('footer.php'); ?>
    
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