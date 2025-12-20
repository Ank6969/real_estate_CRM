<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php");
    $sessionprojectid=$_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $query2="SELECT a.Sourcing_ID,a.id, a.name, a.email, a.mobile, a.image, a.company, a.rera, a.gst, a.aadhar_no, a.pan_no, a.date,a.username, a.password,a.aadharpdf,a.panpdf,a.rerapdf,a.gstpdf, b.fullname ,a.backacc
        FROM CP_Details a INNER JOIN Staff b ON a.Sourcing_ID = b.staff_id WHERE a.status!='0' and id='$_GET[id]'";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2))
        {
            $id1=$row2['id'];
            $srcid=$row2['Sourcing_ID'];
            $id2=$row['staff_id'];
            $cpimage1=$row2['image'];
			$sourcnam1e=$row2['fullname'];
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
			$cheque_pdf1=$row2['chequepdf'];
        }
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    {
        $fname=$row1['fullname'];
        $staff_id=$row1['staff_id'];
        $staffimage=$row1['staff_image'];
    }
    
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
<style>
    .table td{
        padding:0.75rem;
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
        <div class="content-body"><section>
            
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add New Channel Partner</h4>
						</div>
						<br>
						<div class="card-content collapse show">
							<div class="card-body">
							    
								<div class="card-text"><p></p></div>
								
								<form class="form" action="ChannelPartner_MasterDB.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<input type="hidden" name="mainid" id="mainid" value="<?php echo $id1 ?>">
										<div class="row">
										    <div class="col-md-3">
												<div class="form-group">
													<a class="mr-2" href="#">
												        <img src="<?php echo $sphoto ?>" alt="users avatar" id="output" name="output" class="users-avatar-shadow rounded-circle" height="64" width="64">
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
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Reference Sourcing Manager</label>
													<select id="src_id" name="src_id" class="form-control" required>
													    <?php
													    $query="select * from Staff where status!='0' and role_id='3'";
													    $result=mysqli_query($con,$query);
			                                            while($row=mysqli_fetch_array($result))
									                        {
									                            $id=$row['staff_id'];
									   	                        $type=$row['fullname'];
									   	                        echo '<option value="'.$id.'" '.(( $id == $srcid)?'selected="selected"':"").'>'.$type.'</option>';
									                        }
													    ?>
													</select>
												</div>
											</div>
										    
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">Full Name</label>
													<input type="text" id="fullname" class="form-control" placeholder="name" name="fullname" value="<?php echo $fname1 ?>" required>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number</label>
													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile" minlength="10" maxlength="10" onkeypress='validate(event)' onkeyup="checkMobile()" value="<?php echo $mobile1 ?>" required>
													<h5 id="mobileError" style="color:red;font-weight:bold;display:none;text-align:center">Mobile number already exists</h5>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="email" name="email" value="<?php echo $email1 ?>" onkeyup="checkEmail()">
												    <h5 id="emailError" style="color:red;font-weight:bold;display:none;text-align:center">Email already exists</h5>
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
													<input type="text" id="pan" class="form-control" name="pan"  maxlength="10" placeholder="Pan Card Number" value="<?php echo $pan_no1 ?>">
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
													<label for="backacc">Bank Acc. Number</label>
													<input type="text" id="backacc" class="form-control" name="backacc"  maxlength="16" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" placeholder="Bank Acc. Number" value="<?php echo $backacc1 ?>">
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
													<input type="text" id="username" class="form-control" name="username" placeholder="Username" value="<?php echo $uname1 ?>" onkeyup="getvisit()" required>
												</div>
												<h5 id="error" style="color:red;font-weight:bold;display:none;text-align:center">USERNAME ALREADY EXIST</h5>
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
		    
            <!-- Modal -->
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
        function checkEmail() {
        var email1 = document.getElementById('email').value;
        if (email1 !== '') {
          $.ajax({
            type: "POST",
            url: "getdata1.php",
            data: { email1: email1 },
            success: function(data) {
              if (data == '[]') {
                document.getElementById('emailError').style.display = "none";
                document.getElementById('submit').disabled = false;
              } else {
                document.getElementById('emailError').style.display = "block";
                document.getElementById('submit').disabled = true;
              }
            }
          });
        } else {
          document.getElementById('emailError').style.display = "none";
        }
      }
      
      function checkMobile() {
        var mobile1 = document.getElementById('mobile').value;
        if (mobile1.length !== '') {
          $.ajax({
            type: "POST",
            url: "getdata2.php",
            data: { mobile1: mobile1 },
            success: function(data) {
              if (data == '[]') {
                document.getElementById('mobileError').style.display = "none";
                document.getElementById('submit').disabled = false;
              } else {
                document.getElementById('mobileError').style.display = "block";
                document.getElementById('submit').disabled = true;
              }
            }
          });
        } else {
          document.getElementById('mobileError').style.display = "none";
        }
      }
	</script>
	<!--      for show password    -->
    <script>
      function myFunction() {
      var x = document.getElementById("password");
      if (x.type === "password") {
        x.type = "text";
      } else {
        x.type = "password";
      }
      $('#faicon').toggleClass('fa-eye fa-eye-slash');
      $('#faicon1').toggleClass('fa-eye fa-eye-slash');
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
	
	<!-- for mobile validation -->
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
    </script>
	
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
  </body>
</html>