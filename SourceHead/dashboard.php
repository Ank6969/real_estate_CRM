<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");
 $id=$_SESSION['username'];
$sessionprojectid = $_SESSION['project_id'];
?>
<?php
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);                
        while($row1=mysqli_fetch_array($result))
          {    
            $mainid3=$row1['unique_id'];
            $staff_id=$row1['staff_id'];
            // echo $mainid3;
          }                    
?>
<!DOCTYPE html>

<?php
    $query3 = "SELECT * FROM Assign_Project where status='1' and project_id='$sessionprojectid'";
    $result3 = mysqli_query($con, $query3);
    while ($row3 = mysqli_fetch_array($result3)) {
        $aid = $row3['assign_project_id'];
        $aname = $row3['Sourcing_Manager'];
    }
        $persource = explode(',' , $aname);
        $count = count($persource);
	
//     $query2="SELECT count(id) FROM `Customer_Details` where status='1' and customervisit='cpvisit' AND projectid='$sessionprojectid' AND sourceid='$staff_id' order by id desc";
//     $result2=mysqli_query($con,$query2)or die(mysqli_error());
//     while($row2=mysqli_fetch_array($result2))
// 	{
// 	    $totalnewvisit=$row2['count(id)'];
// 	}
	
//     $query3="SELECT count(booking_id) FROM `Booking` WHERE src_id='$staff_id' AND project_id='$sessionprojectid' order by booking_id desc";
//     $result3=mysqli_query($con,$query3)or die(mysqli_error());
//     while($row3=mysqli_fetch_array($result3))
// 	{
// 	    $booked=$row3['count(booking_id)'];
// 	}
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Source Manager Dashboard</title>
    <link rel="apple-touch-icon" href="../app-assets/jsb-fav.png">
    <link rel="shortcut icon" type="image/x-icon" href="../app-assets/jsb-fav.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
<style>
    .main-menu.menu-dark .navigation>li ul li>a {
    padding: 2px 18px 12px 54px!important;
}
.card-body{
 padding:1rem;   
}
</style>
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body"><!-- Hospital Info cards -->
<div class="row">

  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card pull-up text-white box-shadow-0 bg-gradient-y-danger">
      <div class="card-content"><a href="SourceManagerlist.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <i class="fa fa-users font-large-2 text-white"></i>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">All Sourcing Manager</h5>
              <h3 class="text-white text-bold-600" id="Tvisitcount"><?php echo $count ?></h3>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card pull-up text-white box-shadow-0 bg-gradient-y-success">
      <div class="card-content"><a href="AllCPlist.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <i class="fa fa-users font-large-2 text-white"></i>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Total CP</h5>
              <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card pull-up text-white box-shadow-0 bg-gradient-y-info">
      <div class="card-content"><a href="TodayVisitedCPList.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <i class="fa fa-list font-large-2 text-white"></i>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Today's CP Meet</h5>
              <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
   <div class="col-xl-3 col-lg-6 col-md-6 col-12">
    <div class="card pull-up text-white box-shadow-0 bg-gradient-y-warning">
      <div class="card-content"><a href="TodayRegisterCP.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <i class="fa fa-users font-large-2 text-white"></i>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Today's Register CP</h5>
              <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  
</div>
  
        </div>
      </div>
    </div>
    <!-- END: Content-->

    <?php include('footer.php'); ?>

 <script type="text/javascript">
//   window.onbeforeunload = confirmExit;
//   function confirmExit()
//   {
//     return "You have attempted to leave this page.  If you have made any changes to the fields without clicking the Save button, your changes will be lost.  Are you sure you want to exit this page?";
//   }
 </script>

    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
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

    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->

  </body>
  <!-- END: Body-->
</html>