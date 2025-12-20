<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    $sourcingid=$_SESSION['staff_id'];
?>
<?php
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $sourceid=$row1['staff_id'];
        }
        
    $query3 = "SELECT * FROM Assign_Project where status='1' and project_id='$sessionprojectid'";
        $result3 = mysqli_query($con, $query3);
        while ($row3 = mysqli_fetch_array($result3)) {
            $aid = $row3['assign_project_id'];
            $aname = $row3['Sourcing_Manager'];
        }
        $persource = explode(',' , $aname);
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Registered CP List</title>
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
                    <h4 class="card-title">Registered CP List &nbsp;<span class="badge badge badge-info badge-pill mr-2">
                    <?php
                    $cdate = date('Y-m-d');
                    $query3="SELECT count(id) FROM `CP_Details` WHERE status='1' and Sourcing_ID='$sourcingid'";
                        $result3=mysqli_query($con,$query3);
                        if(mysqli_affected_rows($con))
                        {
                            $row3=mysqli_fetch_array($result3);
                            echo $row3['count(id)'];
                        }?>
                </span></h4>
                    <div class="col-md-3">
                            <select name="sourcemanager" class="form-control" style="padding:9px 0px; border-radius:6px;" onchange="SourcingManager(this.value);">
                                <option value="" selected></option>
                                <?php
                                    foreach ($persource as $value) {
                                        $query3 = "SELECT * FROM Staff where status='1' and staff_id='$value'";
                                        $result3 = mysqli_query($con, $query3);
                                        while ($row3 = mysqli_fetch_array($result3)) {
                                                $sid = $row3['staff_id'];
                                                $sname = $row3['fullname'];
                                            if($sid == $sourcingid){
                                            echo '<option  value="'.$sid.'" selected>'.$sname.'</option>';
                                            }else{
                                            echo '<option  value="'.$sid.'">'.$sname.'</option>';
                                            }
                                        }
                                    }
                                ?>
                            </select>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
	               
						<?php
							$query="SELECT * FROM `CP_Details` WHERE status='1' and Sourcing_ID='$sourcingid'";
							$result=mysqli_query($con,$query)or die(mysqli_error());
							    if(mysqli_affected_rows($con))
							    {
                                    echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>SrNo</th>';
                                    echo'<th>Date</th>';
                                    echo'<th>Full Name</th>';
                                    echo'<th>Phone</th>';
                                    echo'<th>Email</th>';
                                    echo'<th>Company</th>';
								    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
                                        $date=$row['date'];
                                        // $date1 = date('d-m-Y', strtotime($date));
                                        $fname=$row['name'];   
                                        $phone=$row['mobile'];
                                        $email=$row['email'];
                                        $company=$row['comapany'];
                                        echo'<tr class="odd gradeX">';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$company.'</td>';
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
    
    <script>
        function SourcingManager(value) {
            $.ajax({
                type: "POST",
                url: '../changesession.php', // change url as your
                data: 'sourcemanager=' + value,
                dataType: 'json',
                success: function (data) {
                }
            });
            window.location.reload();
        }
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

    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->

  </body>
  <!-- END: Body-->
</html>