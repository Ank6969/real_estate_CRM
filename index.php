<?php
include("db.php");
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
    <title>Login | CRM</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="app-assets/fonts/meteocons/style.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/icheck/icheck.css">
    <link rel="stylesheet" type="text/css" href="app-assets/vendors/css/forms/icheck/custom.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/pages/login-register.min.css">
    <!-- END: Page CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <style>
      body{
        font-family: "Poppins", sans-serif!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        background-color: #d3ac2b!important;
      }
      .swal2-styled.swal2-confirm{
        background-color: #d3ac2b!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        border-radius: 1.25em!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-cancel{
        border-radius: 1.25em!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        border-radius: 1.25em!important;
      }
      .newfont{
        font-family:"Poppins", sans-serif!important;
        font-weight: 500!important;
        font-size: 25px;
      }
    .btn-outline-warning {
        border-color: #d3ac2b;
        background-color: transparent;
        color: #d3ac2b;
        border-radius: 20px;
        transform: translate(50%, 25%);
        position: relative;
        width: 50%;
    }
    .btn-outline-warning:hover {
        background-color: #d3ac2b!important;
        border-color: #d3ac2b!important;
    }
    .btn-outline-warning:not(:disabled):not(.disabled).active, .btn-outline-warning:not(:disabled):not(.disabled):active, .show>.btn-outline-warning.dropdown-toggle {
        color: #ffffff;
        background-color: #d3ac2b;
        border-color: #d3ac2b;
    }
    .card {
      margin-bottom: 1.875rem;
      border: none;
      box-shadow: 0 2px 18px 1px rgba(49, 53, 72, .1);
      border-radius:20px;
    }
    </style>
  </head>
  <!-- END: Head-->
  
  <body class="vertical-layout vertical-menu-modern 1-column bg-full-screen-image blank-page" data-open="click" data-menu="vertical-menu-modern" data-col="1-column" style="background: rgb(243 243 233);">
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <section class="row flexbox-container">
              <div class="col-12 d-flex align-items-center justify-content-center">
                <div class="col-lg-4 col-md-8 col-10  p-0">
                  <div class="card border-grey border-lighten-3 px-1 py-1 m-0">
                    <div class="border-0">
                      <div class="card-title text-center">
                        <li class="nav-item"><img class="brand-logo" alt="logo" src="<?= $logoimage ?>" style="width: 60%"><h3 class="brand-text"></h3></li>
                      </div>
                      <h6 class="card-subtitle line-on-side text-muted text-center font-medium-3 pt-2"><span class="newfont">Welcome Back</span></h6>
                    </div>
                    <div class="card-content">
                      <div class="card-body">
                        
                        <form class="form-horizontal" action="login.php" method="POST" id="loginform">
                          <fieldset class="form-group position-relative has-icon-left">
                            <input type="text" class="form-control" id="username" name="user-name" placeholder="Username" required>
                            <div class="form-control-position"><i class="bi bi-people"></i></div>
                          </fieldset>
                          <fieldset class="form-group position-relative has-icon-left">
                            <input type="password" class="form-control" id="password" name="user-password" placeholder="Password" required>
                                <i class="bi bi-eye-slash" id="faicon1" onclick="myFunction()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
                                <div class="form-control-position"><i class="bi bi-shield-lock"></i></div>
                          </fieldset>
                          <div class="form-group row">
                            <div class="col-sm-12 col-12 float-sm-left text-center text-sm-middle"><a onclick="showforgot()" class="card-link" style="color:#d3ac2b">Forgot Password</a></div>
                          </div>
                          <button type="submit" name="submit" class="btn btn-outline-warning btn-block"><i class="bi bi-unlock" ></i> Login</button>
                        </form>
                        
                        <form class="form-horizontal" action="ForgotPass_DB.php" method="POST" id="forgotform" style="display:none;">
                          <fieldset class="form-group position-relative has-icon-left">
                            <input type="email" class="form-control" id="user-email" name="email" placeholder="Email" required>
                            <div class="form-control-position">
                              <i class="bi bi-mailbox"></i>
                            </div>
                          </fieldset>
                          <fieldset class="form-group position-relative has-icon-left">
                            <input type="text" class="form-control" id="phone" name="mobile" placeholder="Mobile Number" style="margin-bottom:0px" onkeypress='validate(event)' maxlength="10" required>
                              <div class="form-control-position">
                                <i class="bi bi-telephone"></i>
                              </div>
                          </fieldset>
                          <button type="submit" name="submit" class="btn btn-outline-warning btn-block"><i class="ft-unlock"></i> Recover Password</button>
                          <br>
                          <div class="row">
                            <div class="col-sm-12 col-12 float-sm-left text-center text-sm-center">
                                <a onclick="showlogin()" class="card-link" style="color:#d3ac2b">Login</a>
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
<div style="position: absolute; filter: alpha(opacity=0); opacity: 0.001; z-index: 10;">
<a href="https://www.watchesreplicauk.to/">Replica Rolex</a>
<a href="https://www.etsy.com/uk/market/replica_handbags">Replica Handbags</a>
<a href="https://shopreplica.uk.com/">Replica Watches</a>
<a href="https://www.repliquesmontre.com/">Replique Montre</a>
<a href="https://www.watchesreplicauk.to/watches-category/hublot/">Hublot Replica</a>
<a href="https://clonewatches.com/">Clone Watches</a>
<a href="https://www.watchesreplica.us.com/">Watches Replica</a>
<a href="https://www.watchesreplicauk.to/watches-category/breitling/">Breitling Replica</a>
<a href="https://www.blackfalds.ca/watches.asp?">Replica Watches Canada</a>
<a href="https://swissrolex.us.com">Swiss Replica Rolex</a>
<a href="https://www.watchesreplicauk.to/watches-category/patek-philippe/">Patek Philippe Replica</a>
<a href="https://www.replicais.com/">Replica Watches USA</a>
<a href="https://www.etsy.com/uk/market/replica_designer_bags">Replica Bags</a>
</div>
    <!-- END: Content-->
    <!-- for show password -->

    <script>
        function myFunction() {
        var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
            x.type = "password";
            }
                $('#faicon').toggleClass('bi bi-eye');
                $('#faicon1').toggleClass('bi bi-eye');
        }
    </script>
    
    <script>
        function showforgot() {
            document.getElementById('loginform').style.display = 'none';
            document.getElementById('forgotform').style.display = 'block';
        }
        function showlogin() {
            document.getElementById('loginform').style.display = 'block';
            document.getElementById('forgotform').style.display = 'none';
            const now = new Date();
        }
    </script>

    <!-- BEGIN: Vendor JS-->
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>
    <script src="app-assets/vendors/js/forms/icheck/icheck.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="app-assets/js/core/app-menu.min.js"></script>
    <script src="app-assets/js/core/app.min.js"></script>
    <!-- END: Theme JS-->
    <script src="app-assets/js/scripts/forms/form-login-register.min.js"></script>
    <!-- END: Page JS-->
  
  </body>
  <!-- END: Body-->
</html>