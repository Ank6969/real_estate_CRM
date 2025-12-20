<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }

    include("../db.php");
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
 
        $query="SELECT * FROM `CP_Details` WHERE username='$id'";
            $result=mysqli_query($con,$query);
            while($row1=mysqli_fetch_array($result))
            { $mainid4=$row1['id']; }
            
        $query1="SELECT * FROM `Project`";
            $result1=mysqli_query($con,$query1);
            while($row2=mysqli_fetch_array($result1))
            { $projectidid4=$row2['project_id']; }
        
    $currentdate = date('Y-m-d');
    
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
    <title>Channel Partner Dashboard</title>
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
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #000;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
        }
        th:first-child {
            border-top-left-radius: 10px;
        }
        th:last-child {
            border-top-right-radius: 10px;
        }
        tr:last-child td:first-child {
            border-bottom-left-radius: 10px;
        }
        tr:last-child td:last-child {
            border-bottom-right-radius: 10px;
        }
    </style>
  </head>
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        
        <div class="row">
            
            <?php
                $query1="SELECT * FROM `Project` WHERE status ='1'";
                $result=mysqli_query($con,$query1)or die(mysqli_error());
                while($row1=mysqli_fetch_array($result))
                    {
                    $project_id = $row1['project_id'];  
                    $project_name=$row1['project_name'];      
                    $project_color=$row1['default_color'];
                    $project_brochure=$row1['brochure'];
                    $project_video=$row1['video'];
                    $project_costsheet=$row1['costsheet'];
                    $query2="SELECT count(id) FROM Customer_Details WHERE projectid='$project_id' AND cpid='$mainid4' AND visit_date='$currentdate' AND status='1'";
                    $result2=mysqli_query($con,$query2)or die(mysqli_error());
                while($row2=mysqli_fetch_array($result2))
	                {
	                $todaynewvisit=$row2['count(id)'];
	                }
	                
	                $query3="SELECT count(id) FROM Customer_Details WHERE projectid='$project_id' AND cpid='$mainid4' AND visit_date='$currentdate' AND status='2'";
                    $result3=mysqli_query($con,$query3)or die(mysqli_error());
                while($row3=mysqli_fetch_array($result3))
	                {
	                $todaynewvisit3=$row3['count(id)'];
	                }
	               
	                $query4="SELECT count(id) FROM `Customer_Details` WHERE projectid='$project_id' AND cpid='$mainid4' AND status='1'";
                    $result4=mysqli_query($con,$query4)or die(mysqli_error());
                while($row4=mysqli_fetch_array($result4))
	                {
	                $totalnewvisit=$row4['count(id)'];
    	            }
	               
                    $query5="SELECT count(id) FROM `Customer_Details` WHERE projectid='$project_id' AND cpid='$mainid4' AND status='2'";
                    $result5=mysqli_query($con,$query5)or die(mysqli_error());
                while($row5=mysqli_fetch_array($result5))
	                {
	                $totalnewvisit2=$row5['count(id)'];
    	            }
    	            
                    $query8="SELECT * FROM `Customer_Details` where projectid='$project_id' AND cpid='$mainid4' AND followdate!=''";
                   // echo $query8;
                    $result8=mysqli_query($con,$query8)or die(mysqli_error());
                while($row8=mysqli_fetch_array($result8))
                    {
                    $id=$row8['id'];
                    $date=$row8['visit_date'];
                    $followdate=$row8['followdate'];
                    $fname1=$row8['fname'];
                    $lname=$row8['lname'];   
                    $phone=$row8['mobile'];
                    $email=$row8['email'];
                    $resaddress=$row8['resaddress'];
                    $configur=$row8['configur'];
                    $budget=$row8['budget'];
                    }
                    
                echo '
                    <div class="col-xl-12 col-lg-12 col-md-6 col-12">
                        <div id="accordionWrap6" role="tablist" aria-multiselectable="true">
                            <div class="card accordion collapse-icon accordion-icon-rotate">
					            <a id="heading'.$project_id.'" class="card-header info collapsed" data-toggle="collapse" href="#accordion'.$project_id.'" aria-expanded="false" aria-controls="accordion'.$project_id.'" style="border-radius:8px!important;background:'.$project_color.'">
						            <div class="card-title lead white">'.$project_name.' </div>
                                </a>
                                <div class="white" style="text-align-last:end;margin-top:-44px!important;">';
                                if($project_video !=''){
                                    echo '<a href="'.$project_video.'" download="'.$project_name.' Video"><i data-toggle="tooltip" data-placement="top" title="Download video" style="z-index:10; position:relative; margin-right:13px; font-size:30px; color:#fff" class="fa fa-file-video-o" aria-hidden="true"></i></a>';
                                }
                                if($project_costsheet !=''){
                                    echo '<a href="'.$project_costsheet.'" download="'.$project_name.' Costsheet"><i data-toggle="tooltip" data-placement="top" title="Download costsheet" style="z-index:10; position:relative; margin-right:13px; font-size:30px; color:#fff" class="fa fa-download" aria-hidden="true"></i></a>';
                                }
                                if($project_brochure !=''){
                                    echo '<a href="'.$project_brochure.'" download="'.$project_name.' Brochure"><i data-toggle="tooltip" data-placement="top" title="Download Brochure" style="z-index:10; position:relative; margin-right:13px; font-size:30px; color:#fff" class="fa fa-file-pdf-o" aria-hidden="true"></i></a>';
                                }
                                if($project_video =='' || $project_costsheet =='' || $project_brochure ==''){
                                    echo '<a><i style="z-index:10; position:relative; margin-right:13px; font-size:30px; color:#fff" aria-hidden="true"></i></a>';
                                }
                            echo '</div>
					            <div id="accordion'.$project_id.'" role="tabpanel" data-parent="#accordionWrap6" aria-labelledby="heading'.$project_id.'" class="card-collapse collapse" aria-expanded="true">
						            <div class="card-content">
							            <div class="card-body">
							            
							            <div class="row">
							                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
							                    <div class="card pull-up text-white box-shadow-0" style="background:#dde0e4ef">
                                                    <div class="card-content"><a href="todaysvisitor.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <h3 class="text-dark text-bold-600" id="Tvisitcount">'.$todaynewvisit.'</h3>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-dark text-bold-500"><b>Today Visited</b></h5>
                                                                </div>
                                                            </div>
                                                        </div></a>
                                                    </div>
                                                </div>
                                            </div>
							                
							                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
							                    <div class="card pull-up text-white box-shadow-0" style="background: #f3f3e9">
                                                    <div class="card-content"><a href="pendingvisitor.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <h3 class="text-dark text-bold-600" id="Tvisitcount">'.$todaynewvisit3.'</h3>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-dark text-bold-500"><b>Today Pending Visitor</b></h5>
                                                                </div>
                                                            </div>
                                                        </div></a>
                                                    </div>
                                                </div>
                                            </div>
							                
								            <div class="col-xl-3 col-lg-6 col-md-6 col-12">
								                <div class="card pull-up card pull-up" style="background:#fff3e8">
                                                    <div class="card-content"><a href="overallvisitor.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <h3 class="text-dark text-bold-600" id="Tvisitcount">'.$totalnewvisit.'</h3>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-dark text-bold-500"><b>All Visited</b></h5>
                                                                </div>
                                                            </div>
                                                        </div></a>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-xl-3 col-lg-6 col-md-6 col-12">
								                <div class="card pull-up card pull-up" style="background:#e0e8fd">
                                                    <div class="card-content"><a href="overallpendinglist.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <h3 class="text-dark text-bold-600" id="Tvisitcount">'.$totalnewvisit2.'</h3>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-dark text-bold-500"><b>All Pending Visitors</b></h5>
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
				            </div>
			            </div>
		            </div>';
                    }   
                ?>
                
		    </div>

        </div>
      </div>
    </div>
    <!-- END: Content-->
    
    <?php include('footer.php'); ?>
    <?php
    if ($_GET['id'] == "1") {
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                  function login() {
                      const now = new Date();
                      const hours = now.getHours();
                      console.log("Current hour:", hours); // Debugging statement
                      let message = "";
                      if (hours >= 0 && hours < 12) {
                          message = "Good Morning!";
                      } else if (hours >= 12 && hours < 16) {
                          message = "Good Afternoon!";
                      } else {
                          message = "Good Evening!";
                      }
                      Swal.fire({
                          title: message,
                          text: "Welcome to the Dashboard!",
                          confirmButtonText: "Proceed",
                          timer: 2000,
                          timerProgressBar: true,
                      })
                  }
                  // Call login function when window loads
                  window.onload = function() {
                      login();
                  };
              </script>';
        }
    ?>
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
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatables-sources.min.js"></script>
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>