<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }

include("../db.php");

    $id=$_SESSION['username'];
    $staff_id=$_SESSION['staff_id'];
    
        $query2="SELECT * FROM CP_Details WHERE status!='0' and username='$id'";
            $result2=mysqli_query($con,$query2);
            while($row2=mysqli_fetch_array($result2))
            {
            $id1=$row2['id'];
            $srcid=$row2['Sourcing_ID'];
            $id2=$row['staff_id'];
            $cpimage1=$row2['image'];
			$fname1=$row2['name'];
            $email1=$row2['email'];
            $mobile1=$row2['mobile'];
			$company1=$row2['company'];
			$rera1=$row2['rera'];
			$gst1=$row2['gst'];
			$aadhar_no1=$row2['aadhar_no'];
			$pan_no1=$row2['pan_no'];
			$uname1=$row2['username'];
			$pass1=$row2['password'];
			$aadhar_pdf1=$row2['aadharpdf'];
			$pan_pdf1=$row2['panpdf'];
			$rerapdf1=$row2['rerapdf'];
			$gstpdf1=$row2['gstpdf'];
			$backacc1=$row2['backacc'];
			$chequepdf1=$row10['chequepdf'];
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
    <title>My Profile</title>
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
  </head>

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
     
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
        
        <section id="horizontal-form-layouts">
        	<div class="row">
        	    <div class="col-md-12">
        	        <div class="card">
        	            
        	            <div class="card-content collpase show">
        	                <div class="card-body">
        						<div class="card-text mb-1" style="justify-content:space-between; display:flex; font-size:20px;"><span>Your Profile</span><span data-toggle="modal" data-target="#zoomIn" onclick="abc(<?= $id1 ?>)">Images</span></div>
        						    <form class="form" action="profile_back.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<input type="hidden" name="mainid" id="mainid" value="<?php echo $id1 ?>">
										<div class="row">
										    <div class="col-md-3">
												<div class="form-group">
													<a class="mr-2" href="#">
												        <img src="<?php echo $sphoto ?>" alt="" id="output" name="output" class="users-avatar-shadow rounded-circle" height="64" width="64">
												    </a>
												    <label for="image" class="btn btn-sm btn-primary mr-25" style="margin-bottom: 0rem;">Upload</label>
												        <input style="display:none" class="btn btn-sm btn-primary mr-25" type="file" name="image" id="image" accept="image/*" onchange="loadFile(event)">
												        <?php if (empty($_FILES['image']['name']) && !empty($cpimage1)) { ?>
			                                             <input type="hidden" name="img_value" value="<?php echo $cpimage1; ?>">
		                                                <?php } ?>
												    <input type="hidden" name="imagename" id="imagename" value="<?php echo $sphoto ?>">
												</div>
											</div>
											<div class="col-md-3">
											    <div class="form-group">
											        <img src="<?php echo $cpimage1 ?>" alt="" style="width:150px;">
											    </div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">Full Name</label>
													<input type="text" id="fullname" class="form-control" placeholder="name" name="fullname" value="<?php echo $fname1 ?>" required>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number</label>
													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile" minlength="10" maxlength="10" value="<?php echo $mobile1 ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
													<h5 id="mobileError" style="color:red;font-weight:bold;display:none;text-align:center">Mobile number already exists</h5>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="email" name="email" value="<?php echo $email1 ?>">
												</div>
											</div>
										
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">Company</label>
													<input type="text" id="company" class="form-control" placeholder="Company" name="company" value="<?php echo $company1 ?>">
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
													<input type="file" id="rerapdf" class="form-control" name="rerapdf" placeholder="RERA No." accept="image/*">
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
													<input type="file" id="gstpdf" class="form-control" name="gstpdf" placeholder="GST No." accept="image/*">
													<?php if (empty($_FILES['gstpdf']['name']) && !empty($gstpdf1)) { ?>
			                                             <input type="hidden" name="gstpdf_value" value="<?php echo $gstpdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Aadhar Card Number</label>
													<input type="text" id="aadhar" class="form-control" name="aadhar" placeholder="Aadhar Card" minlength="12" maxlength="12" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="<?php echo $aadhar_no1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload Aadhar Card</label>
													<input type="file" id="aadharpdf" class="form-control" name="aadharpdf" placeholder="Aadhar Card" accept="image/*">
													<?php if (empty($_FILES['aadharpdf']['name']) && !empty($aadhar_pdf1)) { ?>
			                                             <input type="hidden" name="aadharpdf_value" value="<?php echo $aadhar_pdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Pan Card Number</label>
													<input type="text" id="pan" class="form-control" name="pan"  maxlength="10" placeholder="Pan Card Number" value="<?php echo $pan_no1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Upload Pan Card</label>
													<input type="file" id="panpdf" class="form-control" name="panpdf" placeholder="Pan Card" accept="image/*">
		                                                <?php if (empty($_FILES['panpdf']['name']) && !empty($pan_pdf1)) { ?>
			                                             <input type="hidden" name="panpdf_value" value="<?php echo $pan_pdf1; ?>">
		                                                <?php } ?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="backacc">Bank Acc. Number</label>
													<input type="text" id="backacc" class="form-control" name="backacc" maxlength="10" placeholder="Bank Acc. Number" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="<?php echo $backacc1 ?>">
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
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Login Username</label>
													<input type="text" id="username" class="form-control" name="username" placeholder="Username" value="<?php echo $uname1 ?>" onkeyup="getvisit()" readonly>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Password</label>
													<input type="password" id="password" class="form-control" name="password" placeholder="Password" value="<?php echo $pass1 ?>" required>
												<i class="fa fa-eye-slash" id="faicon1" onclick="myFunction()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
												</div>
											</div>
										</div>
									</div>
									<div class="form-actions text-center">
										<button type="reset" class="btn btn-warning mr-1">
											<i class="ft-x"></i> Cancel
										</button>
										<button type="submit" name="submit" id="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Save
										</button>
									</div>
								</form>	 
        	                </div>
                        </div>
        	        </div>
        	    </div>
        	</div>
        </section>
        </div>
      </div>
    </div>
    <!-- END: Content-->
    
                <div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
					<div class="modal-dialog" role="document" style="max-width:50%">
						<div class="modal-content">
							<div class="modal-header">
								<h4 class="modal-title" id="myModalLabel69">Image</h4>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<div class="row">
									<div class="col-md-6" style="border-bottom: 1px solid; border-right: 1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">Rera</h4><img id="rerapdf11" src="" width="200">
									</div>
									<div class="col-md-6"  style="border-bottom:1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">GST</h4><img id="gstpdf11" src="" width="200">
									</div>
								</div>
								<div class="row">	
									<div class="col-md-6 sdfd" style="border-right: 1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">Aadhar Card</h4><img id="aadharpdf11" src="" width="200">
									</div>
									<div class="col-md-6" style="text-align-last:center;">
									    <h4 class="font-weight-bold">Pan Card</h4><img id="panpdf11" src="" width="200">
									</div>
								</div>
								<div class="row">	
									<div class="col-md-12 sdfd" style="border-right: 1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">Check</h4><img id="chequepdf11" src="" width="200">
									</div>
								</div>
							</div>
						</div>
					</div>
                </div>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
      function myFunction() {
          var x = document.getElementById("password");
          if (x.type === "password") {
            x.type = "text";
          } else {
            x.type = "password";
          }
          $('#faicon').toggleClass('fa-eye fa-eye-slash');
        }
        function myFunction1() {
          var x = document.getElementById("confirm_password");
          if (x.type === "password") {
            x.type = "text";
          } else {
            x.type = "password";
          }
          $('#faicon1').toggleClass('fa-eye fa-eye-slash');
        }
        
        var Showlogoimage = function(event) {
        var output = document.getElementById('logoimage');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
          URL.revokeObjectURL(output.src)
          output.style.display = "block"// free memory
        }
      };
    $('#password, #confirm_password').on('keyup', function () {
      if ($('#password').val() == $('#confirm_password').val()) {
        $('#message').html('Matching').css('color', 'green');
        document.getElementById("submit").disabled = false;
      } else {
        $('#message').html('Not Matching').css('color', 'red');
        document.getElementById("submit").disabled = true;
      }
    });
    </script>
    <script>
    function abc(id) {
        $.ajax({
            type: "POST",
            url: "../SourcingManager/Getcpdetail.php",
            data: { id: id },
            success: function(data) {
                var response = $.parseJSON(data);
                console.log(response);
                $('#rerapdf11').attr('src', response.rerapdf);
                $('#gstpdf11').attr('src', response.gstpdf);
                $('#aadharpdf11').attr('src', response.aadharpdf);
                $('#panpdf11').attr('src', response.panpdf);
                $('#chequepdf11').attr('src', response.chequepdf);
            }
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