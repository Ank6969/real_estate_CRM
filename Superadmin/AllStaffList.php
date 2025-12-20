<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    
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
    <title>All Staffs</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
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
  <!-- BEGIN: Body-->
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
                    <h4 class="card-title">Staff List <span class="badge badge badge-info badge-pill mr-2"><?php
                        $query3="SELECT COUNT( staff_id ) FROM `Staff` A inner join User_Role B on A.role_id=B.user_role_id where A.status='1' and A.role_id!='1'";
							$result3=mysqli_query($con,$query3);
							if(mysqli_affected_rows($con))
                                {
                                $row3=mysqli_fetch_array($result3);
	                            echo $row3['COUNT( staff_id )'];
                                }?></span></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
						<?php
							 $query="SELECT * FROM `Staff` A inner join User_Role B on A.role_id=B.user_role_id where A.status='1' and A.role_id!='1' order by staff_id DESC";
							 $result=mysqli_query($con,$query);
							    if(mysqli_affected_rows($con))
							    {
                                    echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                        echo '<tr>';
                                        echo'<th>Action</th>';
                                        echo'<th>SrNo</th>';
                                        echo'<th>Date</th>';
                                        echo '<th>Full Name</th>';
                                        echo '<th>Mobile</th>';
                                        echo '<th>Email</th>';
                                        echo '<th>Role</th>';
                                        echo '<th>desg</th>';
                                        
                                        echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									 while($row=mysqli_fetch_array($result))
									{
									    $id=$row['staff_id'];
									    $fname=$row['fullname'];
									   	$mobile=$row['mobile'];
									   	$email=$row['email'];
									   	$desg=$row['desg'];	
										$role_id=$row['user_type'];
										$date=$row['date'];
										$date1 = date('d-m-Y', strtotime($date));
                                        echo'<tr class="odd gradeX">';
                                        echo'<td style="text-align: -webkit-center;">
                                        <a href="#" onclick="delette1('.$id.')" name="delette1" id="delette1"><i class="fa fa-trash-o" style="font-size:20px;color:red"></i> &nbsp;</a>
                                        <a href="Staff_Master.php?id='.$id.'"> &nbsp;<i class="fa fa-edit" style="font-size:20px;color:green"></i></a>
                                        </td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date1.'</td>';
                                        echo'<td>'.$fname.'</td>';
                                        echo'<td>'.$mobile.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$role_id.'</td>';
                                        echo'<td>'.$desg.'</td>';
											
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
  
  <!-- Modal -->
  
  <script type="text/javascript">
    function delette1(id){
        var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true){
        var tablename = "Staff";
            $.ajax({
            type: "POST",
            url: "delete.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="AllStaffList.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });          
        }
    };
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