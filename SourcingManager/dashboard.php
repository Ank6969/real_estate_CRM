<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    //  $uname=$_SESSION['uname'];
?>
<?php
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {    
            $mainid3=$row1['unique_id'];
            $staff_id=$row1['staff_id'];
        }
    $logo="SELECT * FROM `logo`";
        $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        { $logoimage=$logorow['image']; }
?>
<!DOCTYPE html>

<?php
    $query="SELECT count(CP_uid) FROM `CP_Details` where Sourcing_ID='$staff_id' and status='1'";
    $result=mysqli_query($con,$query);
    while($row=mysqli_fetch_array($result))
    	{ $allcp=$row['count(CP_uid)']; }
    	
    $query1="SELECT count(id) FROM `Customer_Details` WHERE projectid='$sessionprojectid' and sourceid='$staff_id' and status='1' order by id desc";
    $result1=mysqli_query($con,$query1);
    while($row1=mysqli_fetch_array($result1))
    	{ $allvisitor=$row1['count(id)']; }
    	
    $query2="SELECT count(id) FROM `Customer_Details` where status='1' and customervisit='cpvisit' AND projectid='$sessionprojectid' AND sourceid='$staff_id' order by id desc";
    $result2=mysqli_query($con,$query2);
    while($row2=mysqli_fetch_array($result2))
    	{ $totalnewvisit=$row2['count(id)']; }
    	
    $query3="SELECT count(booking_id) FROM `Booking` WHERE src_id='$staff_id' AND project_id='$sessionprojectid' order by booking_id desc";
    $result3=mysqli_query($con,$query3);
    while($row3=mysqli_fetch_array($result3))
    	{ $booked=$row3['count(booking_id)']; }
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Source Manager Dashboard</title>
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
    
    <style>
        .main-menu.menu-dark .navigation>li ul li>a {
            padding: 2px 18px 12px 54px!important;
        }
    </style>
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
            <div class="row">
            
              <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0"  style="background:#dde0e4ef">
                  <div class="card-content"><a href="CPlist.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                        <h3 class="text-bold-600" style="color:rgb(50 61 81);" id="Tvisitcount"><?php echo $allcp ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class="text-bold-500" style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">All Channel Partner</h5>
                        
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0" style="background: #f3f3e9">
                  <div class="card-content"><a href="Confirmlist.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                        <h3 class=" text-bold-600" style="color:rgb(50 61 81);" id="Tvisitcount"><?php echo $totalnewvisit ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class=" text-bold-500" style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">Confirm Visit List</h5>
                         
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0 " style="background:  #fff3e8">
                  <div class="card-content"><a href="BookedList.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                        <h3 class="text-bold-600" id="Tvisitcount" style="color:rgb(50 61 81);"><?php echo $booked ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class=" text-bold-500"  style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">Booked List</h5>
                        
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
               <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0 " style="background:#e0e8fd">
                  <div class="card-content"><a href="AllVisitorList.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                        <h3 class=" text-bold-600" id="Tvisitcount"  style="color:rgb(50 61 81);"><?php echo $allvisitor ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class="text-bold-500" style="color:rgb(50 61 81);">All Visitor List</h5>
                        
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
    <?php
        // if($_GET['id'] == "1") {
        //     echo '<script>
        //         function login() {
        //             const now = new Date();
        //             const hours = now.getHours();
        //             console.log("Current hour:", hours); // Debugging statement
        //             let message = "";
        //             if (hours >= 0 && hours < 12) {
        //                 message = "Good Morning!";
        //             } else if (hours >= 12 && hours < 16) {
        //                 message = "Good Afternoon!";
        //             } else {
        //                 message = "Good Evening!";
        //             }
                    
        //             Swal.fire({
        //                 title: message,
        //                 text: "Welcome to the Dashboard!",
        //                 timer:2000,
        //                 timerProgressBar: true,
        //                 confirmButtonText: "Proceed"
        //             }).then((result) => {
        //                 if (result.isConfirmed) {
        //                     document.getElementById("loginForm").submit();
        //                 }
        //             });
        //         }
        //         // Call login function when window loads
        //         window.onload = function() {
        //             login();
        //         };
        //     </script>';
        // }
    ?>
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