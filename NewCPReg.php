<?php
include("db.php");
$uni_id = $_GET['id'] ?? '';

    $query="SELECT * FROM `Staff` WHERE unique_id='$uni_id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $staff_id=$row1['staff_id']; }
    
    if(empty($staff_id)){ header("location:index.php"); }
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    if (isset($_POST["submit"])) {
        // Extract and sanitize inputs
        $fullname = mysqli_real_escape_string($con, $_POST['fullname']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
        $company = mysqli_real_escape_string($con, $_POST['company']);
        $rera = mysqli_real_escape_string($con, $_POST['rera']);
        $gst = mysqli_real_escape_string($con, $_POST['gst']);
        $aadhar = mysqli_real_escape_string($con, $_POST['aadhar']);
        $pan = mysqli_real_escape_string($con, $_POST['pan']);
        $username = mysqli_real_escape_string($con, $_POST['username']);
        $password = mysqli_real_escape_string($con, $_POST['password']);
        $srcid = mysqli_real_escape_string($con, $_POST['srcid']);
        
        $dt1 = date('Y-m-d');
        $randalpha = substr(md5(microtime()), rand(0, 26), 10);
            
        // Insert into database after escaping inputs
        $query = "INSERT INTO CP_Details(`CP_uid`, `Sourcing_ID`, `date`, `name`, `email`, `mobile`, `company`, `rera`, `gst`, `aadhar_no`, `pan_no`, `username`, `password`, `status`)
        VALUES ('$randalpha', '$srcid', '$dt1', '$fullname', '$email', '$mobile', '$company', '$rera', '$gst', '$aadhar', '$pan', '$username', '$password', '1')";
            
        if ($con->query($query) === TRUE) {
            echo '<script type="text/javascript">alert("Thank you for joining us."); window.location.href = "index.php"; </script>';
        }
    }
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Register Form</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->
    
  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu-modern 1-column bg-full-screen-image blank-page" style="background: rgb(243 243 233);">
    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
                <section class="row flexbox-container">
                    <div class="col-12 d-flex align-items-center justify-content-center">
                        <div class="col-lg-6 col-md-8 col-10 box-shadow-2 p-0" style="margin-top:8px;">
                            <div class="card border-grey border-lighten-3 px-1 m-0">
                                <div class="border-0">
                                    <div class="card-title text-center">
                                        <img class="brand-logo" alt="logo" src="<?= $logoimage ?>" width="100">
                                    </div>
                                    <h6 class="card-subtitle line-on-side text-muted text-center font-medium-5 pt-2" style="line-height: 2.25rem;"><span>Channel Partner Registration</span></h6>
                                </div>
                                <div class="card-content">
                                    <div class="card-body" style="padding-bottom:0px;">
                                        <form class="form" method="POST">
									        <div class="form-body">
        									    <input type="hidden" id="srcid" name="srcid" value="<?= $staff_id ?>">
        										<div class="row">
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput1">Full Name</label>
        													<input type="text" id="fullname" class="form-control" placeholder="name" name="fullname" required>
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput3">Mobile Number</label>
        													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile" minlength="10" maxlength="10" onkeypress='validate(event)' onkeyup="checkMobile()" required>
        													<h5 id="mobileError" style="color:red;font-weight:bold;display:none;text-align:center">Mobile number already exists</h5>
        												</div>
        											</div>	
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput4">Email</label>
        													<input type="email" id="email" class="form-control" placeholder="email" name="email" onkeyup="checkEmail()">
        													<h5 id="emailError" style="color:red;font-weight:bold;display:none;text-align:center">Email already exists</h5>
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput2">Company</label>
        													<input type="text" id="company" class="form-control" placeholder="Company" name="company">
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput5">RERA Number</label>
        													<input type="text" id="rera" class="form-control" name="rera" placeholder="RERA No.">
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput5">GST Number</label>
        													<input type="text" id="gst" class="form-control" name="gst" placeholder="GST No.">
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput5">Aadhar Card Number</label>
        													<input type="text" id="aadhar" class="form-control" name="aadhar" placeholder="Aadhar Card" minlength="12" maxlength="12" onkeypress='validate(event)' required>
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput5">Pan Card Number</label>
        													<input type="text" id="pan" class="form-control" name="pan" placeholder="Pan Card Number">
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput5">Login Username</label>
        													<input type="text" id="username" class="form-control" name="username" placeholder="Username" onkeyup="getvisit()" required>
        													<h5 id="error" style="color:red;font-weight:bold;display:none;text-align:center">USERNAME ALREADY EXIST</h5>
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="eventInput5">Password</label>
        													<input type="password" id="password" class="form-control" name="password" placeholder="Password" minlength="8" maxlength="20" onkeypress='validate1(event)' required>
                                                            <i class="fa fa-eye-slash" id="faicon1" onclick="myFunction()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
        												</div>
        											</div>
        										</div>
        									</div>
                                            <div class="form-group row">
                                                <div class="col-sm-12 col-12 text-center">
                            	                    <button type="submit" name="submit" id="submit" class="btn btn-outline-success" style="padding: 11px 25px;">
        											    <i class="fa fa-check-square-o"></i> Submit
        										    </button>
                                                </div>
                                            </div>
								        </form>	
                            
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->
    
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script>
    function getvisit(){
        var usname = document.getElementById('username').value;
        if(usname != ''){
            	$.ajax({
			type: "POST",
			url: "Superadmin/getdata.php",
			data:{ usname:usname },
			success:function (data) {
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
            url: "Superadmin/getdata1.php",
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
            url: "Superadmin/getdata2.php",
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
    <!-- for show password    -->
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

    <!--   for  mobile   validation    -->
<script>
    function validate(evt) {
      var theEvent = evt || window.event;
      if (theEvent.type === 'paste') {
          key = event.clipboardData.getData('text/plain');
      } else {
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
      }
      var regex = /[0-9]|\../;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    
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
      var regex = /[0-9 a-z]|\../;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    </script>
  </body>
  <!-- END: Body-->
</html>