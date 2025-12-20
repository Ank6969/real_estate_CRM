<!DOCTYPE html>
<?php
	include('../db.php');
	//include("session_user.php");


  

	?>
<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <title>New Visitor </title>
    <link rel="apple-touch-icon" href="../../app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="https://pixinvent.com/modern-admin-clean-bootstrap-4-dashboard-html-template/app-assets/images/ico/favicon.ico">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../../app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../../app-assets/vendors/css/forms/selects/select2.min.css">

    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/components.min.css">
    
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/pages/invoice.min.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/core/colors/palette-gradient.min.css">
	
    <link rel="stylesheet" type="text/css" href="../../app-assets/css/plugins/animate/animate.min.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="../../assets/css/style.css">
    <!-- END: Custom CSS-->

  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns   fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

   <?php include('header.php') ?>
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
          <div class="content-header-left col-md-6 col-12 mb-2">
            <h3 class="content-header-title">New Visitor Reports</h3>
            <div class="row breadcrumbs-top">
              <div class="breadcrumb-wrapper col-12">
                <!--<ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index-2.html">Home</a>
                  </li>
                  <li class="breadcrumb-item"><a href="#">Appointment</a>
                  </li>
                  <li class="breadcrumb-item active">Book Appointment
                  </li>
                </ol>-->
              </div>
            </div>
          </div>
          <div class="content-header-right col-md-6 col-12">
            <!--<div class="btn-group float-md-right" role="group" aria-label="Button group with nested dropdown">
              <button class="btn btn-info round dropdown-toggle dropdown-menu-right box-shadow-2 px-2 mb-1" id="btnGroupDrop1" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="ft-settings icon-left"></i> Settings</button>
              <div class="dropdown-menu" aria-labelledby="btnGroupDrop1"><a class="dropdown-item" href="card-bootstrap.html">Cards</a><a class="dropdown-item" href="component-buttons-extended.html">Buttons</a></div>
            </div>-->
          </div>
        </div>
        <div class="content-body"><!-- Book Appointment -->
<section id="row-grouping">
      <div class="card" style="padding:1rem">
        <h2 class="text-bold-800" style="border-bottom:1px solid;font-weight:bold;text-align: center;font-family: 'Open Sans',-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;">NEW VISITOR</h2>
        <div class="card-content collapse show"  style="padding:none!important;padding-top: 0px!important;padding-bottom: 0px!important;">
          
            <!--<p class="card-text">Although DataTables doesn't have row grouping built-in (picking one of the
              many methods available would overly limit the DataTables core), it is most certainly
              possible to give the look and feel of row grouping.</p>-->
            <div class="table-responsive">

              <form method="post" action="excel_import.php?id=newvisit">
                <label> From: </label>
    <input type="date" name="txtStartDate" value="" required>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <label> To: </label>
    <input type="date" name="txtEndDate" value="" required>
   
    <p>
       <br>
      <input type="submit" name="export" class="btn btn-success mr-1" value="Download" >
    </p>

<script>
</script>
                
             
            </form>
            
            </div>
          
        </div>
    
  </div>
</section>




<!-- Row grouping -->
        </div>
      </div>
    </div>
    <!-- END: Content-->


    

    <!-- Buynow Button-->
    
    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    <?php include('footer.php') ?>
    <!-- END: Footer-->
<!-- <script type="text/javascript">
   function dosomething(){
       var r=confirm("Are you sure you want to Delete ?");
if (r==true)
  {
       var $fname = document.getElementById('f_name').value;
        var $lname = document.getElementById('l_name').value;
        
            $.ajax({
            type: "POST",
            url: "deletevisit.php",
            data:{lname:$lname,fname:$fname},
                    })
            .done(function(data){
            
alert("Visitor Deleted");
            window.location="visitor_list.php?user="+$fname;
                })
                .fail(function(){
                alert("Oops!!");
            });
            
            
}


        
    };


</script> -->

    <!-- BEGIN: Vendor JS-->
    <script src="../../app-assets/vendors/js/vendors.min.js"></script>
	<script src="../../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/buttons.flash.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/jszip.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/pdfmake.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/vfs_fonts.js"></script>
    <script src="../../app-assets/vendors/js/tables/buttons.html5.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/buttons.print.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
     <script src="../../app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
    <script src="../../app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../../app-assets/js/scripts/tables/datatables/datatable-advanced.min.js"></script>
    <script src="../../app-assets/js/scripts/forms/select/form-select2.min.js"></script>
    <script src="../../app-assets/js/scripts/modal/components-modal.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="../../app-assets/js/core/app-menu.min.js"></script>
    <script src="../../app-assets/js/core/app.min.js"></script>
    <script src="../../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="../../app-assets/js/scripts/tables/datatables/datatable-basic.min.js"></script>
	 <script src="../../app-assets/js/scripts/pages/invoice-template.min.js"></script>
    <!-- END: Page JS-->

  </body>
  <!-- END: Body-->

</html>