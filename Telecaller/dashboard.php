<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");
$sessionprojectid = $_SESSION['project_id'];
$id=$_SESSION['username'];

$query="SELECT * FROM `Staff` WHERE username='$id'";
             $result=mysqli_query($con,$query);
                            
              while($row1=mysqli_fetch_array($result))
                  {    
                  $mainid4=$row1['staff_id'];
                  }
                  
            $query1="SELECT * FROM `Project`";
             $result1=mysqli_query($con,$query1);
              while($row2=mysqli_fetch_array($result1))
                  {    
                  $projectidid4=$row2['project_id'];
                  }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Telecaller Dashboard</title>
    <link rel="apple-touch-icon" href="../app-assets/logo.png">
    <link rel="shortcut icon" type="image/x-icon" href="../app-assets/logo.png">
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
    .card-body{
        padding: 7px;
    }
    @media only screen and (max-width:676px){
        .fa-user ,.fa-users{
            display:none;
        }
        .card-body{
            padding:0.4rem;
        }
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
        <div class="content-header row"></div>
        
        <div class="row">
            
            <?php
                $currentdate = date('Y-m-d'); 
                $query1="SELECT * FROM `Project` WHERE status ='1'";
                $result=mysqli_query($con,$query1)or die(mysqli_error());
                while($row1=mysqli_fetch_array($result))
                    {
                    $project_id=$row1['project_id'];
                    $project_logo=$row1['project_logo'];
                    $project_name=$row1['project_name'];
                    $project_color=$row1['default_color'];  
                    $query2="SELECT count(id) FROM Customer_Details WHERE projectid='$project_id' AND teleid='$mainid4' AND visit_date='$currentdate' AND status='1'";
                    $result2=mysqli_query($con,$query2)or die(mysqli_error());
                while($row2=mysqli_fetch_array($result2))
	                {
	                $todaynewvisit=$row2['count(id)'];
	                }
	                
	                $query3="SELECT count(id) FROM Customer_Details WHERE projectid='$project_id' AND teleid='$mainid4' AND visit_date='$currentdate' AND status='2'";
                    $result3=mysqli_query($con,$query3)or die(mysqli_error());
                while($row3=mysqli_fetch_array($result3))
	                {
	                $todaynewvisit3=$row3['count(id)'];
	                }
	               
	                $query4="SELECT count(id) FROM `Customer_Details` WHERE projectid='$project_id' AND teleid='$mainid4' AND status='1'";
                    $result4=mysqli_query($con,$query4)or die(mysqli_error());
                while($row4=mysqli_fetch_array($result4))
	                {
	                $totalnewvisit=$row4['count(id)'];
    	            }
	               
                    $query5="SELECT count(id) FROM `Customer_Details` WHERE projectid='$project_id' AND teleid='$mainid4' AND status='2'";
                    $result5=mysqli_query($con,$query5)or die(mysqli_error());
                while($row5=mysqli_fetch_array($result5))
	                {
	                $totalnewvisit2=$row5['count(id)'];
    	            }
    	       
                echo '
                    <div class="col-xl-12 col-lg-12 col-md-6 col-12">
                        <div id="accordionWrap6" role="tablist" aria-multiselectable="true">
                            <div class="card accordion collapse-icon accordion-icon-rotate">
					            <a id="heading'.$project_id.'" class="card-header info collapsed" data-toggle="collapse" href="#accordion'.$project_id.'" aria-expanded="false" aria-controls="accordion'.$project_id.'" style="border-radius:8px!important;background:'.$project_color.'">
						            <div class="card-title lead white"><img src="'.$project_logo.'" style="width:30px">&nbsp;'.$project_name.'</div>
                                </a>
					            <div id="accordion'.$project_id.'" role="tabpanel" data-parent="#accordionWrap6" aria-labelledby="heading'.$project_id.'" class="card-collapse collapse" aria-expanded="true" style="">
						            <div class="card-content">
							            <div class="card-body">
							            
							            <div class="row">
							                <div class="col-xl-3 col-lg-6 col-md-6 col-6">
							                    <div class="card pull-up text-white box-shadow-0 bg-gradient-y-success">
                                                    <div class="card-content"><a href="todaysvisitor.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                   <i class="fa fa-user font-large-2 text-white"></i>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-white text-bold-500"><b>Today Visitor</b></h5>
                                                                    <h3 class="text-white text-bold-600" id="Tvisitcount">'.$todaynewvisit.'</h3>
                                                                </div>
                                                            </div>
                                                        </div></a>
                                                    </div>
                                                </div>
                                            </div>
							
								            <div class="col-xl-3 col-lg-6 col-md-6 col-6">
								                <div class="card pull-up card pull-up bg-gradient-y-info">
                                                    <div class="card-content"><a href="overallvisitor.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <i class="fa fa-users font-large-2 text-white"></i>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-white text-bold-500"><b>All Visitors</b></h5>
                                                                    <h3 class="text-white text-bold-600" id="Tvisitcount">'.$totalnewvisit.'</h3>
                                                                </div>
                                                            </div>
                                                        </div></a>
                                                    </div>
                                                </div>
                                            </div>
							
							                <div class="col-xl-3 col-lg-6 col-md-6 col-6">
							                    <div class="card pull-up text-white box-shadow-0 bg-gradient-y-success">
                                                    <div class="card-content"><a href="pendingvisitor.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <i class="fa fa-user font-large-2 text-white"></i>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-white text-bold-500"><b>Today Pending Visitor</b></h5>
                                                                    <h3 class="text-white text-bold-600" id="Tvisitcount">'.$todaynewvisit3.'</h3>
                                                                </div>
                                                            </div>
                                                        </div></a>
                                                    </div>
                                                </div>
                                            </div>
                                
                                            <div class="col-xl-3 col-lg-6 col-md-6 col-6">
								                <div class="card pull-up card pull-up bg-gradient-y-info">
                                                    <div class="card-content"><a href="overallpendinglist.php?projectid='.$project_id.'">
                                                        <div class="card-body">
                                                            <div class="media d-flex">
                                                                <div class="align-self-center">
                                                                    <i class="fa fa-users font-large-2 text-white"></i>
                                                                </div>
                                                                <div class="media-body text-right">
                                                                    <h5 class="text-white text-bold-500"><b>All Pending Visitors</b></h5>
                                                                    <h3 class="text-white text-bold-600" id="Tvisitcount">'.$totalnewvisit2.'</h3>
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
         <!--<div class="row">-->
         <!--                                   <div class="col-12">-->
         <!--                                       <div class="card">-->
         <!--                                           <div class="card-header" style="padding-bottom:0px; text-align:center;">-->
         <!--                                               <h4 class="card-title"><span style="background:#ff4961; padding:7px 18px; border-radius:7px; color:#fff;">Followup List</span></h4>-->
         <!--                                           </div>-->
         <!--                                           <div class="card-content collapse show">-->
         <!--                                               <div class="card-body card-dashboard">-->
         <!--                                                   <p class="card-text"></p>-->
         <!--                                                   <div class="table-responsive">-->
         <!--                                                       <table id="demo-list" class="table table-striped table-bordered sourced-data">-->
         <!--                                                           <thead>-->
         <!--                                                               <tr>-->
         <!--                                                                   <th>SrNo</th>-->
         <!--                                                                   <th>Date</th>-->
         <!--                                                                   <th>Full Name</th>-->
         <!--                                                                   <th>Phone</th>-->
         <!--                                                                   <th>Email</th>-->
         <!--                                                                   <th>Action</th>-->
         <!--                                                               </tr>-->
         <!--                                                           </thead>-->
         <!--                                                           <tbody>';-->
         <!--                                                               $query8="SELECT * FROM `teledata` WHERE project='$project_id' and status='1' and tele_id='$mainid4'";-->
         <!--                                                                   // echo $query8;-->
         <!--                                                                   $result8=mysqli_query($con,$query8);-->
         <!--                                                                   $counter=0;-->
         <!--                                                               while($row8=mysqli_fetch_array($result8))-->
         <!--                                                                   {-->
         <!--                                                                   $id=$row8['id'];-->
         <!--                                                                   $date=$row8['cdate'];-->
         <!--                                                                   $name=$row8['name'];-->
         <!--                                                                   $number=$row8['number'];-->
         <!--                                                                   $email=$row8['email'];-->
                                                                            
         <!--                                                           echo '<tr class="odd gradeX">-->
         <!--                                                                   <td>'.++$counter.'</td>-->
         <!--                                                                   <td>'.$date.'</td>-->
         <!--                                                                   <td>'.$name.'</td>-->
         <!--                                                                   <td>'.$number.'</td>-->
         <!--                                                                   <td>'.$email.'</td>-->
         <!--                                                                   <td><button class="btn btn-success" data-toggle="modal" data-target="#inlineForm" style="padding:4px 15px;">Update</button></td>-->
         <!--                                                                   </tr>';-->
         <!--                                                                   }-->
         <!--                                                       echo '</tbody>-->
         <!--                                                       </table>-->
					    <!--                                    </div>-->
					                                        
				     <!--                                   </div>-->
         <!--                                           </div>-->
         <!--                                       </div>-->
         <!--                                   </div>-->
         <!--                               </div>-->
        </div>
      </div>
    </div>
    <!-- END: Content-->
    
        <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
                <div class="modal-body">
                  <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12" style="font-weight:bold">Full Name:</div>
                            <br>
                            <div class="col-md-12"><input type="text" name="" class="form-control"></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-12" style="font-weight:bold">Age Group:</div>
                            <br>
                            <div class="col-md-12"><input type="text" name="" class="form-control"></div>
                        </div>
                    </div>
                  </div>
                </div>
            </div>
          </div>
        </div>
    
    <?php include('footer.php'); ?>
    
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
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatables-sources.min.js"></script>
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>