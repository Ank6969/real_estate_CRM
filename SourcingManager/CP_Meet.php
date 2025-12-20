<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    $id=$_SESSION['username'];
    
    $updateid=$_GET['id'] ?? '';
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $staff_id=$row1['staff_id']; }
        
    $sql_query="select * from CP_Meet where id='$updateid'";
        $res_query=mysqli_query($con,$sql_query);
        while($row1 = mysqli_fetch_array($res_query))
        {
			$id=$row1['id'];
            $name=$row1['name'];
			$email=$row1['email'];
            $mobile=$row1['mobile'];			
			$company=$row1['company'];
            $rera=$row1['rera'];
            $gst=$row1['gst'];     
            $aadhar_no=$row1['aadhar_no'];
            $pan_no=$row1['pan_no'];
            $shop_img=$row1['shop_img'];
        }
    $logo="SELECT * FROM `logo`";
    $logores=mysqli_query($con,$logo);
    while($logorow=mysqli_fetch_array($logores))
    { $logoimage=$logorow['image']; }
?>

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Channel Partner Meet</title>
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
            <section class="row flexbox-container">
			<div class="row match-height" style="width:100%">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add New Channel Partner</h4>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							    <div class="card-text"><p></p></div>
								
								<form class="form" action="CP_MeetDB.php" method="post" enctype="multipart/form-data">
									<div class="form-body">
										<div class="row">
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput1">Full Name</label>
													<input type="text" class="form-control" placeholder="name" name="fullname" value="<?= $name?>" required>
													<input type="hidden" name="mainid3" id="mainid3" value="<?php echo $staff_id ?>">
													<input type="hidden" name="updateid" id="updateid" value="<?php echo $updateid ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput3">Mobile Number</label>
													<input type="text" class="form-control" placeholder="mobile" name="mobile" value="<?= $mobile?>" maxlength="10" minlength="10" onkeypress='validate(event)' required>
												</div>
											</div>	
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" class="form-control" placeholder="email" name="email" value="<?= $email?>">
												</div>
											</div>		
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput2">Company</label>
													<input type="text" class="form-control" placeholder="Company" name="company" value="<?= $company?>" required>
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput5">RERA Number</label>
													<input type="text" class="form-control" name="rera" placeholder="RERA No." value="<?= $rera?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput5">GST Number</label>
													<input type="text" class="form-control" maxlength="15" minlength="15" value="<?= $gst?>" onkeypress='validate1(event)' name="gst" placeholder="GST No.">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput5">Aadhar Card Number</label>
													<input type="text" class="form-control" name="aadhar" value="<?= $aadhar_no?>" placeholder="Aadhar Card" maxlength="12" minlength="12" onkeypress='validate(event)'>
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput5">Pan Card Number</label>
													<input type="text" class="form-control" maxlength="10" value="<?= $pan_no?>" minlength="10" onkeypress='validate1(event)' name="pan" placeholder="Pan Card Number">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="eventInput5">Image</label>
													<input type="file" class="form-control" name="cp_img" accept="image/*">
													<input type="hidden" class="form-control" value="<?= $shop_img?>" name="imagename">
												</div>
											</div>
										</div>
									</div>
									
									<div class="form-actions text-center">
										<button type="reset" class="btn btn-warning mr-1"><i class="ft-x"></i>Cancel</button>
										<button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-check-square-o"></i>Save</button>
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

	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->

	<!--      for  mobile   validation    -->
<script>
    function validate(evt) {
      var theEvent = evt || window.event;
      // Handle paste
      if (theEvent.type === 'paste') {
          key = event.clipboardData.getData('text/plain');
      } else {
      // Handle key press
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
      }
      var regex = /[0-9]|\../;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }

    // for pan validation
      function validate1(evt) {
      var theEvent = evt || window.event;
    
      // Handle paste
      if (theEvent.type === 'paste') {
          key = event.clipboardData.getData('text/plain');
      } else {
      // Handle key press
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
      }
      var regex = /$/;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    </script>

  </body>
</html>