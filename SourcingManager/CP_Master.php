<?php
session_start();
    if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    
    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
?>
    <?php
        $query11="SELECT * FROM `Staff` WHERE username='$id'";
            $result11=mysqli_query($con,$query11);
            while($row11=mysqli_fetch_array($result11))
            { $staff_id=$row11['staff_id']; }
            
                $uid=$_GET['id'] ?? '';
                $quer0="SELECT * FROM `CP_Details` WHERE id='$uid' and status='1'";
                    $resul0=mysqli_query($con,$quer0);
                        while($row10=mysqli_fetch_array($resul0))
                            {
							$image=$row10['image'];
							$name=$row10['name'];
							$email=$row10['email'];
							$mobile=$row10['mobile'];
                            $company=$row10['company'];
                            $rera1=$row10['rera'];
                            $gst1=$row10['gst'];
                            $aadhar_no1=$row10['aadhar_no'];
                            $pan_no1=$row10['pan_no'];
                            $uname1=$row10['username'];
							$pass1=$row10['password'];
							$aadhar_pdf1=$row10['aadharpdf'];
							$pan_pdf1=$row10['panpdf'];
							$rerapdf1=$row10['rerapdf'];
							$gstpdf1=$row10['gstpdf'];
							$cheque_pdf1=$row10['chequepdf'];
                          }
            $logo="SELECT * FROM `logo`";
            $logores=mysqli_query($con,$logo);
            while($logorow=mysqli_fetch_array($logores))
            { $logoimage=$logorow['image']; }
            
            $serverUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
            $sphoto = $serverUrl . "/app-assets/images/nophoto.png";
        ?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Channel Partner Master</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
  </head>
  <!-- END: Head-->
  
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
      
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body"><section class="row flexbox-container">
			<div class="row match-height" style="width:100%">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add New Channel Partner</h4>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
								<div class="card-text"><p></p></div>
								<form class="form" action="CP_MasterDB.php" method="post" enctype="multipart/form-data">
									<div class="form-body">
										
										<div class="row">
										    <div class="col-md-3">
												<div class="form-group">
													<a class="mr-2" href="#">
												        <img src="<?php echo $sphoto ?>" alt="users avatar" id="output" name="output" class="users-avatar-shadow rounded-circle" height="64" width="64">
												    </a>
												    <label for="image" class="btn btn-sm btn-primary mr-25" style="margin-bottom: 0rem;">Upload</label>
												        <input style="display:none" class="btn btn-sm btn-primary mr-25" type="file" name="image" id="image" accept="image/*;capture=camera" onchange="loadFile(event)">
												        <?php if (empty($_FILES['image']['name']) && !empty($image)) { ?>
			                                             <input type="hidden" name="img_value" value="<?php echo $image; ?>">
		                                                <?php } ?>
												    <input type="hidden" name="imagename" id="imagename" value="<?php echo $sphoto ?>">
												</div>
											</div>
											<div class="col-md-3">
											    <div class="form-group">
											        <img src="<?php echo $image ?>" alt="" style="width:150px;">
											    </div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">Full Name</label>
													<input type="text" id="fullname" class="form-control" placeholder="name" name="fullname" value="<?= $name ?>" required>
													<input type="hidden" name="mainid3" id="mainid3" value="<?php echo $staff_id ?>">
													<input type="hidden" name="userid" value="<?php echo $uid ?>">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number</label>
													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile" maxlength="10" minlength="10" onkeypress='validate(event)' value="<?= $mobile ?>" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="email" name="email" value="<?= $email ?>">
												</div>
											</div>		
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">Company</label>
													<input type="text" id="city" class="form-control" placeholder="Company" name="company" value="<?= $company ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">RERA Number</label>
													<input type="text" id="rera" class="form-control" name="rera" maxlength="10" placeholder="RERA No." value="<?php echo $rera1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload RERA</label>
													<input type="file" id="rerapdf" class="form-control" name="rerapdf" accept="image/*">
													<?php if (empty($_FILES['rerapdf']['name']) && !empty($rerapdf1)) { ?>
			                                             <input type="hidden" name="rerapdf_value" value="<?php echo $rerapdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">GST Number</label>
													<input type="text" id="gst" class="form-control" name="gst" maxlength="15" placeholder="GST No." value="<?php echo $gst1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload GST</label>
													<input type="file" id="gstpdf" class="form-control" name="gstpdf" accept="image/*">
													<?php if (empty($_FILES['gstpdf']['name']) && !empty($gstpdf1)) { ?>
			                                             <input type="hidden" name="gstpdf_value" value="<?php echo $gstpdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Aadhar Card Number</label>
													<input type="text" id="aadhar" class="form-control" name="aadhar" placeholder="Aadhar Card" minlength="12" maxlength="12" onkeypress='validate(event)' value="<?php echo $aadhar_no1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload Aadhar Card</label>
													<input type="file" id="aadharpdf" class="form-control" name="aadharpdf" accept="image/*">
													<?php if (empty($_FILES['aadharpdf']['name']) && !empty($aadhar_pdf1)) { ?>
			                                             <input type="hidden" name="aadharpdf_value" value="<?php echo $aadhar_pdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Pan Card Number</label>
													<input type="text" id="pan" class="form-control" name="pan"  maxlength="10" placeholder="Pan Card Number" value="<?php echo $pan_no1 ?>" required>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload Pan Card</label>
													<input type="file" id="panpdf" class="form-control" name="panpdf" accept="image/*">
		                                                <?php if (empty($_FILES['panpdf']['name']) && !empty($pan_pdf1)) { ?>
			                                             <input type="hidden" name="panpdf_value" value="<?php echo $pan_pdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Bank Acc Number</label>
													<input type="text" id="bankacc" class="form-control" name="bankacc" maxlength="10" placeholder="Bank Acc Number" value="<?php echo $bankacc1 ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload Cancelled Cheque</label>
													<input type="file" id="chequepdf" class="form-control" name="chequepdf" accept="image/*">
		                                                <?php if (empty($_FILES['chequepdf']['name']) && !empty($cheque_pdf1)) { ?>
			                                             <input type="hidden" name="checkpdf_value" value="<?php echo $cheque_pdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
										</div>
										<div class="row">
											<?php if($name==''){
    											echo '<div class="col-md-6">
    												<div class="form-group">
    													<label for="eventInput5">Login Username</label>
    													<input type="text" id="username" class="form-control" name="username" placeholder="Username" onkeyup="getvisit()" required>
    												</div>
    												<h5 id="error" style="color:red;font-weight:bold;display:none;text-align:center">USERNAME ALREADY EXIST</h5>
    											</div>';
    											}else{
    											   echo '<div class="col-md-6">
    											   <div class="form-group">
    													<label for="eventInput5">Login Username</label>
    													<input type="text" id="username" class="form-control" name="username" placeholder="Username" value="'.$uname1.'" required>
    												</div>
    												</div>';
    											}
											?>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Password</label>
													<input type="text" id="password" class="form-control" name="password" placeholder="Password" value="<?= $pass1 ?>" required>
												</div>
											</div>
										</div>
									</div>
									<div class="form-actions text-center">
										<button type="reset" class="btn btn-warning mr-1">
											<i class="ft-x"></i> Cancel
										</button>
										<button type="submit" id="submit" name="submit" class="btn btn-primary">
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
	function getvisit(){
        var usname = document.getElementById('username').value;
        if(usname.length != ''){
            $.ajax({
			type: "POST",
			url: "getdata.php",
			data:{usname:usname},
			success:function (data)
			{
			if(data == '[]'){
			 document.getElementById('error').style.display="none";
			 document.getElementById('submit').disabled = false;
			 }
			 else{
			     document.getElementById('error').style.display="block";
			     document.getElementById('submit').disabled = true;
			    }
			}
            });
            }
            document.getElementById('error').style.display="none";
        }
	</script>
	
	<script>
        var loadFile = function(event) {
            var image = document.getElementById('output');
            image.src = URL.createObjectURL(event.target.files[0]);
            var files = document.getElementById('image').files;
            if (files.length > 0) {
                getBase64(files[0]);
            }
        };
        function getBase64(file) {
            var reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function () {
                console.log(reader.result);
                document.getElementById('imagename').value = reader.result;
            };
            reader.onerror = function (error) {
                console.log('Error: ', error);
            };
        }
    </script>
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
	<!-- for  mobile   validation    -->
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