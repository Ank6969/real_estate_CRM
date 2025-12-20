<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $sourceid=$row1['staff_id'];
        }
    $logo="SELECT * FROM `logo`";
        $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        {
        $logoimage=$logorow['image'];
        }          
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Confirm List</title>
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
        
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Confirm Visitor List <span class="badge badge badge-info badge-pill mr-2"><?php
                    $query3="SELECT count(id) FROM `Customer_Details` WHERE projectid='$sessionprojectid' and status='1' and customervisit='cpvisit' and sourceid='$sourceid'";
                    $result3=mysqli_query($con,$query3);
                    if(mysqli_affected_rows($con))
                    {
                    $row3=mysqli_fetch_array($result3);
                    echo $row3['count(id)'];
                    }?></span></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
						<?php
							$query="SELECT * FROM `Customer_Details` WHERE projectid='$sessionprojectid' and status='1' and customervisit='cpvisit' and sourceid='$sourceid'";
							$result=mysqli_query($con,$query);
    							if(mysqli_affected_rows($con))
    							{
                                    echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>SrNo</th>';
                                            echo   '<th>Date</th>';
                                            echo ' <th>Follow Date</th>';
                                             echo   '<th>First Name</th>';
                                            echo ' <th>Phone</th>';
                                              echo ' <th>Email</th>';
                                              
                                              echo ' <th>Location</th>';
                                             
                                              echo ' <th>Configuration</th>';
                                              echo ' <th>Budget</th>';
                                              echo ' <th>Area</th>';
                                             
                                              echo ' <th>Purpose of Buying</th>';
                                              echo ' <th>Source of Visit</th>';
                                              echo ' <th>CP Name </th>';
                                              echo ' <th>CP Company Name</th>';
                                              echo ' <th>CP Mobile No.</th>';
                                              echo ' <th>CP Rera No.</th>';
                                              /*echo ' <th>Sourcing Manager</th>';*/
                                              echo ' <th>Interest</th>';
                                              echo ' <th>Remark</th>';
                                              echo ' <th>Status</th>';
                                              echo ' <th>Booking</th>';
                                              
								
                                        echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    
									    $id=$row['id'];
                                        $date=$row['visit_date'];
                                        $fdate=$row['followdate'];
                                        $fname=$row['fname'];
                                        $lname=$row['lname'];   
                                        $phone=$row['mobile'];
                                        $email=$row['email'];
                                       
                                        $resaddress=$row['resaddress'];
                                        
                                        $respin=$row['respin'];
                                       
                                        $configur=$row['configur'];
                                        $budget=$row['budget'];
                                       
                                        $construct=$row['construct'];
                                        $buying=$row['buyingpurpose'];
                                        $visit=$row['visit'];
                                        $visitname=$row['visitname'];
                                        $visitmobile=$row['visitmobile'];
                                        $visitcompany=$row['visitcompany'];
                                        $visitrera=$row['visitrera'];
                                        $book=$row['bookingstatus'];
                                        $interest=$row['interested'];
                                        $remark=$row['description'];
                                        $status=$row['preference'];
										$srcmanage=$row['src_manager'];
										$salesmanage=$row['sales_manager'];
										// list($yy,$mm,$dd) = explode('-', $expire);
                                       echo'<tr class="odd gradeX">';
                                       // echo'<td><a href="#" onclick="dellete('.$id.')">Delete</a></td>';
												//   echo'<td class="center" data-toggle="modal" data-target="#inlineForm"><a onclick="showdata()" name="edit" id="edit" style="color:#1e9ff2"><button type="button" class="btn btn-sm round btn-outline-success">Update</button></a>
            //               </td>';
												// <button type="button" class="btn btn-sm round btn-outline-success" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="display:flex">
            //                                         Action
            //                                         <i class="fa fa-angle-down" style="margin: 2px 0 0 4px;"></i>
            //                                     </button>
                                            echo'<td>'.++$counter.'</td>';
                                           echo'<td>'.$date.'</td>';
                                           echo'<td>'.$fdate.'</td>';
                                           echo'<td>'.$fname.' '.$lname.'</td>';
                                            echo'<td>'.$phone.'</td>';
                                         echo'<td>'.$email.'</td>';
                                        
                                         echo'<td>'.$resaddress.'</td>';
                                        
                                         echo'<td>'.$configur.'</td>';
                                         echo'<td>'.$budget.'</td>';
                                        
                                         echo'<td>'.$construct.'</td>';
                                         echo'<td>'.$buying.'</td>';
                                         echo'<td>'.$visit.'</td>';
                                         echo'<td>'.$visitname.'</td>';
                                         echo'<td>'.$visitcompany.'</td>';
                                         echo'<td>'.$visitmobile.'</td>';
                                         echo'<td>'.$visitrera.'</td>';
                                       /* echo'<td>'.$src.'</td>';*/
                                        echo'<td>'.$interest.'</td>';
                                        echo'<td>'.$remark.'</td>';
                                        echo'<td>'.$status.'</td>';
                                        echo'<td>'.$book.'</td>';
											
                                        echo'</tr>';
									}
                                    echo'</tbody>';
                                echo'</table>';
							}
							// mysqli_close($con);
							?>
					</div>
					<!--/ Invoices table -->
				</div>
            </div>
        </div>
    </div>
    
    </div>
        
        </div>
      </div>
    </div>
    <!-- END: Content-->
    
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
  <!-- END: Body-->
</html>