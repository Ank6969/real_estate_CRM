<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}

include("../db.php");

 $id=$_SESSION['username'];
 $staff_id=$_SESSION['staff_id']
?>
<?php
    $query="SELECT * FROM `Staff` where username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
            $staffid=$row1['staff_id'];
            $fullname=$row1['fullname'];
            $image=$row1['staff_image'];
            $mobile=$row1['mobile'];
            $designation=$row1['desg'];
            $email=$row1['email'];
            $address=$row1['address'];
            $username=$row1['username'];
            $password=$row1['password'];
        }
        
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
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
            
        <section id="horizontal-form-layouts">
        	<div class="row">
        	    <div class="col-md-12">
        	        <div class="card">
        	            
        	            <div class="card-content collpase show">
        	                <div class="card-body">
        						<div class="card-text"></div>
        						<form method="POST" action="profile_back.php" enctype="multipart/form-data">
                                    <div class="form-body">
                                        <h4 class="form-section"><i class="ft-user"></i>Your Profile</h4>
                                        <div class="form-group row">
                                            <label class="col-md-2 label-control" for="profile logo">Profile Picture<span class="xyz"></span></label>
                                            <div class="col-md-2">
                                                <img id="logoimage" src="<?= $image ?>" alt="image" style="width: 120px;">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="file" onchange="Showlogoimage(event)" class="form-control" accept="image/png, image/gif, image/jpeg" placeholder="Profile Logo" name="image" id="image">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2 label-control" for="name">Your Name</label>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" placeholder="Your Name" name="fullname" id="fullname" value="<?= $fullname ?>" required>
                                            </div>
                                            <label class="col-md-2 label-control" for="email">E-mail</label>
                                            <div class="col-md-4">
                                                <input type="email" id="email" class="form-control" placeholder="User Email" name="email" value="<?= $email ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2 label-control" for="mobilenumber">Mobile No.</label>
                                            <div class="col-md-4">
                                                <input type="text" id="mobile" maxlength="10" pattern=".{10,10}" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" placeholder="Mobile Number" name="mobile" value="<?= $mobile ?>" required>
                                            </div>
                                            <label class="col-md-2 label-control" for="Contact Number">Designation</label>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" placeholder="Designation" name="desg" value="<?= $designation ?>" />
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2 label-control" for="state">User Name</label>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" placeholder="username" name="username" value="<?= $id ?>" readonly>
                                            </div>
                                            <label class="col-md-2 label-control" for="password">New Password</label>
                                            <div class="col-md-4">
                                                <input type="password" class="form-control" placeholder="Password" name="password" id="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                                                <i class="fa fa-eye-slash" id="faicon" onclick="myFunction()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-md-2 label-control" for="password">Confirm New Password</label>
                                            <div class="col-md-4">
                                                <input type="password" class="form-control" placeholder="Password" id="confirm_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                                                <i class="fa fa-eye-slash" id="faicon1" onclick="myFunction1()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
                                                <span id='message'></span>
                                            </div>
                                        </div>
                                        <div class="form-actions text-center">
                                            <button type="submit" name="submit" id="submit" style="float:center" class="btn btn-primary">
                                                <i class="fa fa-check-square-o"></i> Update Profile
                                            </button>
                                        </div>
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
</html>