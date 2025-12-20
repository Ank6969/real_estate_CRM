<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
    
    $id=$_SESSION['username'];
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);                
        while($row1=mysqli_fetch_array($result))
          {
            $staff_id=$row1['staff_id'];
          }  
 
    $query2="SELECT * FROM `Project` where status!='0' and project_id='$_GET[id]'";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2))
        {
            $id1=$row2['project_id'];
            $project_image1=$row2['project_logo'];
            $project_name1=$row2['project_name'];
            $project_desc1=$row2['project_desc'];
            $project_rera1=$row2['project_rera'];
            $project_brochure1=$row2['brochure'];
            $project_video1=$row2['video'];
            $project_costsheet1=$row2['costsheet'];
        }
        
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
?>


<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Add CP</title>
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
    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">
    <!-- END: Theme CSS-->
    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
    <!-- END: Page CSS-->
    <!-- BEGIN: Custom CSS-->

  </head>
  <!-- END: Head-->
<style>
    .table td{
        padding:0.75rem;
    }
      .multiselect {
      width: 200px;
       border: 6px solid transparent;
    }
    .selectBox {
      position: relative;
    }
    .selectBox select {
      width: 100%;
      font-weight: bold;
       border-top-color: #000;
    }
    .overSelect {
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
    }
    #checkboxes {
      display: none;
      border: 1px #dadada solid;
    }
    #checkboxes label {
      display: block;
    }
    #checkboxes label:hover {
      background-color: #1e90ff;
    }
    .buttons-copy, .buttons-excel, .buttons-print{
        display:none;
    }
</style>
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <section>
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add Channel Partner</h4>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
								<div class="card-text">
									<p></p>
								</div>
								<form class="form" action="CP_ExcelDB.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<input type="hidden" name="sourceid" id="sourceid" value="<?= $staff_id ?>">
										<div class="row">
										    <div class="col-md-4">
												<div class="form-group">
												    <label for="brochure">For Create Excel</label>
													<button type="button" data-toggle="modal" data-target="#rollIn" class="btn btn-success form-control" name="buildingexcel" value="">Create</button>
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
												    <label for="brochure">For Uploading Excel (Only CSV)</label>
													<input type="file" id="excelfile" name="excelfile" class="form-control">
												</div>
											</div>
										</div>
									</div>
									
									<div class="form-actions text-center">
										<button type="submit" name="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Save
										</button>
									</div>
								</form>	
                                <?php
                                    if ($_SERVER["REQUEST_METHOD"] == "GET") {
                                        $p1 = isset($_GET['p1']) ? $_GET['p1'] : '';
                                        $p2 = isset($_GET['p2']) ? $_GET['p2'] : '';
                                        $p3 = isset($_GET['p3']) ? $_GET['p3'] : '';
                                        $p4 = isset($_GET['p4']) ? $_GET['p4'] : '';
                                        $p5 = isset($_GET['p5']) ? $_GET['p5'] : '';
                                        $p6 = isset($_GET['p6']) ? $_GET['p6'] : '';
                                        $p7 = isset($_GET['p7']) ? $_GET['p7'] : '';
                                        $p8 = isset($_GET['p8']) ? $_GET['p8'] : '';
                                        $p9 = isset($_GET['p9']) ? $_GET['p9'] : '';
                                        $p10 = isset($_GET['p10']) ? $_GET['p10'] : '';
                                        
                                        echo '<table class="table table-striped table-bordered file-export"><thead><tr>';
                                        
                                        if (!empty($p1)) { echo '<th>'.$p1.'</th>'; }
                                        if (!empty($p2)) { echo '<th>'.$p2.'</th>'; }
                                        if (!empty($p3)) { echo '<th>'.$p3.'</th>'; }
                                        if (!empty($p4)) { echo '<th>'.$p4.'</th>'; }
                                        if (!empty($p5)) { echo '<th>'.$p5.'</th>'; }
                                        if (!empty($p6)) { echo '<th>'.$p6.'</th>'; }
                                        if (!empty($p7)) { echo '<th>'.$p7.'</th>'; }
                                        if (!empty($p8)) { echo '<th>'.$p8.'</th>'; }
                                        if (!empty($p9)) { echo '<th>'.$p9.'</th>'; }
                                        if (!empty($p10)) { echo '<th>'.$p10.'</th>'; }
                                        
                                        echo '</tr></thead></table>';
                                    }
                                ?>
                                <br>
							</div>
						</div>
					</div>
				</div>
			</div>	
			
				<div class="modal animated rollIn text-left" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myModalLabel41">Select</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                    <table>
                                        <tr>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check1" name="p1" value="name" checked></td>
                                            <td style="pointer-events:none;"><label for="check1">Name</label></td>
                                            <td><input type="checkbox" id="check2" name="p2" value="email"></td>
                                            <td><label for="check2">Email</label></td>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check3" name="p3" value="mobile" checked></td>
                                            <td style="pointer-events:none;"><label for="check3">Mobile</label></td>
                                            <td><input type="checkbox" id="check4" name="p4" value="company"></td>
                                            <td><label for="check4">Company</label></td>
                                            <td><input type="checkbox" id="check5" name="p5" value="rera"></td>
                                            <td><label for="check5">Rera</label></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" id="check6" name="p6" value="gst"></td>
                                            <td><label for="check6">GST</label></td>
                                            <td><input type="checkbox" id="check7" name="p7" value="aadhar_no"></td>
                                            <td><label for="check7">Aadhar No.</label></td>
                                            <td><input type="checkbox" id="check8" name="p8" value="pan_no"></td>
                                            <td><label for="check8">Pan No.</label></td>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check9" name="p9" value="username" checked></td>
                                            <td style="pointer-events:none;"><label for="check9">Username</label></td>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check10" name="p10" value="password" checked></td>
                                            <td style="pointer-events:none;"><label for="check10">Password</label></td>
                                        </tr>
                                    </table>
                                    <button type="submit" id="btn" class="btn btn-success btn-min-width mr-1 mb-1">Create Table</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
			
            </div>
        </div>
    </div>
    
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.html5.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.print.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.colVis.min.js"></script>
    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/js/scripts/tables/datatables/datatable-advanced.min.js"></script>
    <!-- BEGIN: Page JS-->
  </body>
</html>