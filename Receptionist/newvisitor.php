<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    
	$query="SELECT * FROM `Assign_Project` WHERE project_id='$sessionprojectid'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $closid=$row1['Closing_Manager']; }	
    $perclose = explode(',' , $closid);
    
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
    <title>New Visitor Details</title>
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
                    <h4 class="card-title">New Visitor List <span class="badge badge badge-info badge-pill mr-2"><?php
                    $query3="SELECT count(id) FROM `Customer_Details` WHERE projectid='$sessionprojectid' AND customervisit='new' AND status='1' AND receptionid='$staff_id'";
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
							$query="SELECT * FROM `Customer_Details` WHERE projectid='$sessionprojectid' AND customervisit='new' AND status='1' AND receptionid='$staff_id' order by id desc";
							$result=mysqli_query($con,$query);
							if(mysqli_affected_rows($con))
							{
								echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo'<thead>';
                                    echo'<tr>';
                                    echo'<th>Update</th>';
                                    echo'<th>SrNo</th>';
                                    // echo'<th>Allocate</th>';
                                    echo'<th>Date</th>';
                                    echo'<th>Full Name</th>';
                                    echo'<th>Phone</th>';
                                    echo'<th>Email</th>';
                                    echo'<th>Location</th>';
                                    echo'<th>Closing Manager</th>';
								    echo'<th>Status</th>';
								    echo'<th>Remark</th>';
								    echo'<th>Booking Status</th>';
							        echo'<th>Interested/Not Interested</th>';
								    echo'<th>Followup Date</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									$id=$row['id'];
									$date=$row['visit_date'];
								// 	$date1 = date('d-m-Y', strtotime($date));
									$fname=$row['fname'];
									$lname=$row['lname'];
									$phone=$row['mobile'];
									$email=$row['email'];
									$nation=$row['nationality'];
									$age=$row['age'];
									$resaddress=$row['resaddress'];
									$preferance=$row['preference'];
									$description=$row['description'];
									$interested=$row['interested'];
									$bookingstatus=$row['bookingstatus'];
									$followdate=$row['followdate'];
								// 	$fdate1 = date('d-m-Y', strtotime($followdate));
									$srcmanage=$row['src_manager'];
									$salesmanage=$row['sales_manager'];
									$closingid=$row['closingid'];
									list($yy,$mm,$dd) = explode('-', $expire);
										
									$sql="select fullname from Staff where staff_id='$closingid'";
									$result1=mysqli_query($con,$sql);
									while($row=mysqli_fetch_array($result1))
									{ $cloname=$row['fullname']; }
                                       echo'<tr class="odd gradeX">';
                                       
                                       if($closingid == ''){
                                       echo'<td><button type="button" class="btn btn-sm round btn-outline-danger" data-toggle="modal" data-target="#rollIn" style="display:flex" onclick="custid('.$id.')">
                                                    Allocate
                                                </button>
                                            </td>';
                                       }else{
                                           echo'<td><button type="button" class="btn btn-sm round btn-outline-success" data-toggle="modal" data-target="#rollIn" style="display:flex" onclick="custid('.$id.')" disabled>
                                                    Allocate
                                                </button>
                                            </td>';
                                       }
                                       
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$cloname.'</td>';
										echo'<td>'.$preferance.'</td>';
										echo'<td>'.$description.'</td>';
										echo'<td>'.$bookingstatus.'</td>';
										echo'<td>'.$interested.'</td>';
										echo'<td>'.$followdate.'</td>';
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

<!-- Modalnew -->
									<div class="modal animated rollIn text-left" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel41">Allocation</h4>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
											
											    <form action="updatecm.php" method="post">
											        <input type="hidden" name="custid" id="custid"> 
											        <input type="hidden" name="page" id="page" value="newvisitor.php">
													<div class="modal-body">
                                                        <label>Closing / Sales Manager </label>
														<div class="form-group">
														    <select id="clossingmanager" name="clossingmanager" class="form-control">
											                    <?php
											                    foreach($perclose as $i =>$newcloseid) {
                                                                    $query2="SELECT * FROM `Staff` where status!='0' AND role_id='4' AND staff_id='$newcloseid'";
                                                                    $result2=mysqli_query($con,$query2);
															        while($row2=mysqli_fetch_array($result2))
                                                                    {    
                                                                        $id1=$row2['staff_id'];
                                                                        $mainid2=$row2['fullname'];
                  	                                                    echo '<option value="'.$id1.'">'.$mainid2.'</option>';
                                                                    }}
                                                                ?>
												            </select>
														</div>
													</div>
												    <div class="modal-footer">
													    <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button>
													    <button type="submit" class="btn btn-outline-primary">Save</button></a>
												    </div>
												</form>
											</div>
										</div>
									</div>
									
                        </div>
                </div>
        </div>
    <!-- END: Content-->
    
    <script type="text/javascript">
        function custid(id){
             $('#custid').val(id);
        }
    </script>
    
    <?php include('footer.php'); ?>
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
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