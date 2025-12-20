<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php");
    
    $id=$_SESSION['username'];
    
    $query2="SELECT * FROM `Project` where status!='0' and project_id='$_GET[id]'";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2))
        {
            $id1=$row2['project_id'];
            $project_image1=$row2['project_logo'];
            $project_name1=$row2['project_name'];
            $project_desc1=$row2['project_desc'];
            $project_rera1=$row2['project_rera'];
        }
        
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
?>


<!DOCTYPE html>
<?php $sphoto = "https://evisitor.live/app-assets/images/nophoto.png"; ?>
    
<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Telecaller Data</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    
    <link href="../app-assets/css/select2.min.css" rel="stylesheet"/>
    <!-- END: Custom CSS-->
    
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
    html body .content {
        min-height: calc(100% - 27.2rem);
    }
</style>
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Upload data</h4>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
								<div class="card-text"><p></p></div>
								<form class="form" action="TelecallerDataDB.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<div class="row">
    										<div class="col-md-3">
    											<div class="form-group">
    												<label for="project">Select Project</label>
    												<!--<select class="form-control" name="project" id="project" onchange="updateSessionValue(this.value)">-->
    												<select class="form-control" name="project" id="project">
    												    <?php
    													$query="select * from Project where status='1'";
    													$result=mysqli_query($con,$query);
                                            			while($row=mysqli_fetch_array($result))
                        							    {
                        							        $id=$row['project_id'];
   	                        							    $name=$row['project_name'];
    												        echo '<option value="'.$id.'">'.$name.'</option>';
                        							    }
                        							    ?>
    												</select>
    											</div>
    										</div>
    										<div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="project">Select CP</label>
                                                    <select class="select2-tags form-control" name="cpid" id="cpid">
                                                        <option value="">All</option>
                                                        <?php
                                                        $query="select * from CP_Details where status='1'";
                                                        $result=mysqli_query($con,$query);
                                                        while($row=mysqli_fetch_array($result))
                                                        {
                                                            $sid=$row['id'];
                                                            $sname=$row['name'];
                                                            echo '<option value="'.$sid.'">'.$sname.'</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
    										<div class="col-md-3">
    											<div class="form-group">
    												<label for="excelfile">Uploading Excel (Only CSV)</label>
    												<input type="file" id="excelfile" name="excelfile" class="form-control" accept=".csv">
    											</div>
    										</div>
    										<div class="col-md-2">
    											<div class="form-group">
    												<label for="excelfile">Sample File:</label>
    											<a href="https://crm.realgrow.in/assets/Telecaller Data.csv" download="">Download</a>
    											</div>
    										</div>
    									</div>
									</div>
									
									<div class="form-actions text-center">
										<button type="reset" class="btn btn-warning mr-1">
											<i class="ft-x"></i> Cancel
										</button>
										<button type="submit" name="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Save
										</button>
									</div>
								</form>	
                            
							</div>
						</div>
					</div>
				</div>
			</div>
			
            </div>
        </div>
    </div>
        
    <script>
        function updateSessionValue(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'projid=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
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
    <script src="../app-assets/js/select2.full.min.js"></script>
    <script src="../app-assets/js/form-select2.min.js"></script>
    
  </body>
</html>