<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
} 

include("../db.php");

 $id=$_SESSION['username'];

 $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Edit Profile</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link rel="shortcut icon" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
   <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/invoice.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/css/placeholder.css">
	<!-- END: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
	
	<style>
	.invoice-style
	{
	border: none;
    text-align: right;
    color: #6b6f82;
    font-family: "Open Sans",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.45;
	padding: 0px;
    letter-spacing: .5px;
	}
	</style>
  </head>
  <!-- END: Head-->
  
  <body  class="vertical-layout vertical-menu-modern 2-columns   fixed-navbar" onload="btntxt()" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">

    <?php include('header.php'); ?> 
	
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
          <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
            <h3 class="content-header-title mb-0 d-inline-block">Edit Profile</h3>
          </div>
        </div>
        <div class="content-body">
        	<section id="horizontal-form-layouts">
            	<div class="row">
            	    <div class="col-md-12">
            	        <div class="card">
            	            
            	            <div class="card-content collpase show">
            	                <div class="card-body">
            						<div class="card-text"></div>
            	                    <form class="form form-horizontal" action="profile_back.php" enctype="multipart/form-data" method="POST">
            	                    	<div class="form-body">
            	                    		<h4 class="form-section"><i class="ft-user"></i>Details</h4>
            			                   
            		                        <div class="form-group row">
            	                            	<label class="col-md-3 label-control" for="projectinput2">User Name</label>
            									<div class="col-md-6 mx-auto">
            	                            		<input type="text" id="uname" class="form-control" placeholder="User Name*" name="uname" value="<?php echo $id ?>" required readonly>
            	                            	</div>
            		                        </div>
            		                         <div class="form-group row">
            	                            	<label class="col-md-3 label-control" for="projectinput2">New Password</label>
            									<div class="col-md-6 mx-auto">
            	                            		<input type="password" class="form-control" placeholder="Password*" name="password" id="password" value="<?php echo $password ?>"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  required>
            	                            	</div>
            		                        </div>
                                            <div class="form-group row">
            	                            	<label class="col-md-3 label-control" for="projectinput2">Confirm New Password</label>
            									<div class="col-md-6 mx-auto">
            	                            		<input type="password" class="form-control" placeholder="Password*" id="confirm_password"value="<?php echo $password ?>"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  required>
                                                    <span id='message'></span>
            	                            	</div>
            		                        </div>
            	                        <div class="form-actions">
            	                            <button type="submit" name="submit"	id="submit" class="btn btn-primary">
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
        </section>
      </div>
    </div>
    <!-- END: Content-->
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
    <script src="../app-assets/vendors/js/forms/extended/inputmask/jquery.inputmask.bundle.min.js"></script>
    <script src="../app-assets/js/scripts/forms/extended/form-inputmask.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/forms/icheck/icheck.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
     <script src="../app-assets/js/scripts/tables/datatables/datatable-basic.min.js"></script>
	 <script src="../app-assets/js/scripts/pages/invoice-template.min.js"></script>
    <!-- END: Page JS-->

    <script>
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
    
  </body>
  <!-- END: Body-->
</html>