<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
    
    $id=$_SESSION['username'];
    $invid=$_GET['id'] ?? '';
 
    $query2="SELECT * FROM `inventery` where status='1' and id='$invid'";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2))
        {
            $id1=$row2['id'];
            $Wing1=$row2['wing'];
            $floor1=$row2['floor'];
            $flat1=$row2['flat'];
            $flat_type1=$row2['flat_type'];
            $flat_area1=$row2['flat_area'];
            $usable_area1=$row2['usable_area'];
            $flat_cost1=$row2['flat_cost'];
        }
        
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    if (isset($_POST['invupdate'])) {
        $bulid = $_POST['bulid'];
        $bulwing = $_POST['bulwing'];
        $bulfloor = $_POST['bulfloor'];
        $bulflat = $_POST['bulflat'];
        $bulflattype = $_POST['bulflattype'];
        $bularea = $_POST['bularea'];
        $bulusablearea = $_POST['bulusablearea'];
        $bulcost = $_POST['bulcost'];
        
        // Check if identical values already exist for another record
        $checkQuery = "SELECT COUNT(*) FROM inventery WHERE wing = ? AND floor = ? AND flat = ? AND flat_type = ?";
        $checkStmt = $con->prepare($checkQuery);
        $checkStmt->bind_param('ssss', $bulwing, $bulfloor, $bulflat, $bulflattype);
        $checkStmt->execute();
        $checkStmt->bind_result($count);
        $checkStmt->fetch();
        $checkStmt->close();
        
        if ($count == 0) {
            // No identical record exists, proceed with the update
            $postQuery = "UPDATE inventery SET wing=?, floor=?, flat=?, flat_type=?, flat_area=?, usable_area=?, flat_cost=? WHERE id=?";
            $postStmt = $con->prepare($postQuery);
            $postStmt->bind_param('sssssssi', $bulwing, $bulfloor, $bulflat, $bulflattype, $bularea, $bulusablearea, $bulcost, $bulid);
            $postStmt->execute();
            
            if ($postStmt) {
                echo '<script>alert("Inventory Updated"); window.location.href="Upload_inv.php";</script>';
            }
            $postStmt->close();
        } else {
            // Identical record exists, do not update
            echo '<script>alert("No update made. Identical inventory entry exists."); window.location.href="Upload_inv.php";</script>';
        }
    }
?>

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
    <!-- BEGIN: Head-->
    
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Add Inventory</title>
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
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/forms/selects/select2.min.css">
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

  </head>
  <!-- END: Head-->
<style>
    .table td{
        padding:0.75rem;
    }
      .multiselect {
      width: 200px;
       border: 6px solid transparent;
    }
    .selectBox {
      position: relative;
    }
    .selectBox select {
      width: 100%;
      font-weight: bold;
       border-top-color: #000;
    }
    .overSelect {
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
    }
    #checkboxes {
      display: none;
      border: 1px #dadada solid;
    }
    #checkboxes label {
      display: block;
    }
    #checkboxes label:hover {
      background-color: #1e90ff;
    }
</style>
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content" style="min-height: calc(66% - 3.2rem);">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <section>
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header"><h4 class="card-title" id="basic-layout-form-center">Add New Inventory</h4></div>
						<div class="card-content collapse show">
							<div class="card-body">
								<form class="form" action="Upload_invDB.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<div class="row">
										    <div class="col-md-4">
												<div class="form-group">
												    <label for="brochure">Select Project</label>
													<select name="building" class="form-control">
													   <?php
													    $query1="SELECT * FROM `Project` WHERE status='1'";
                                                        $result1=mysqli_query($con,$query1);
                                                            while($row2=mysqli_fetch_array($result1))
                                                            {
                                                            $project_id=$row2['project_id'];
                                                            $project_name=$row2['project_name'];
                                                            echo '<option value="'.$project_id.'">'.$project_name.'</option>';
                                                            }
													    ?>
													</select>
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
												    <label for="brochure">For Uploading Excel (Only CSV)</label>
													<input type="file" id="excelfile" name="excelfile" class="form-control" accept=".csv" required>
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
												    <label for="brochure">For Create Excel</label>
													<button type="button" data-toggle="modal" data-target="#rollIn" class="btn btn-success form-control" name="buildingexcel" value="">Create</button>
												</div>
											</div>
										</div>
									</div>
									
									<div class="form-actions text-center">
										<button type="submit" name="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Save
										</button>
									</div>
								</form>
								<?php if($invid != '') { ?>
								<form class="form" action="Upload_inv.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<div class="row">
										    <div class="col-md-3">
												<div class="form-group">
												    <label for="bulwing">Wing</label>
													<input type="text" class="form-control" name="bulwing" value="<?= $Wing1 ?>">
												</div>
											</div>
											<input type="hidden" name="bulid" value="<?= $id1 ?>">
											<div class="col-md-3">
												<div class="form-group">
												    <label for="bulfloor">Floor</label>
													<input type="text" class="form-control" name="bulfloor" value="<?= $floor1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												    <label for="bulflat">Flat No.</label>
													<input type="text" class="form-control" name="bulflat" value="<?= $flat1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												    <label for="bulflattype">Flat Type</label>
													<input type="text" class="form-control" name="bulflattype" value="<?= $flat_type1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												    <label for="bularea">Rera Area</label>
													<input type="text" class="form-control" name="bularea" value="<?= $flat_area1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												    <label for="bulusablearea">Usable Area</label>
													<input type="text" class="form-control" name="bulusablearea" value="<?= $usable_area1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												    <label for="bulcost">Cost</label>
													<input type="text" class="form-control" name="bulcost" value="<?= $flat_cost1 ?>">
												</div>
											</div>
										</div>
									</div>
									<div class="form-actions text-center">
										<button type="submit" name="invupdate" value="invupdate" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Update
										</button>
									</div>
								</form>
								<?php } ?>
                                <?php
                                    if ($_SERVER["REQUEST_METHOD"] == "GET") {
                                        // Retrieve selected checkbox values
                                        // $p1 = isset($_GET['p1']) ? $_GET['p1'] : '';
                                        $p2 = isset($_GET['p2']) ? $_GET['p2'] : '';
                                        $p3 = isset($_GET['p3']) ? $_GET['p3'] : '';
                                        $p4 = isset($_GET['p4']) ? $_GET['p4'] : '';
                                        $p5 = isset($_GET['p5']) ? $_GET['p5'] : '';
                                        $p6 = isset($_GET['p6']) ? $_GET['p6'] : '';
                                        $p7 = isset($_GET['p7']) ? $_GET['p7'] : '';
                                        $p8 = isset($_GET['p8']) ? $_GET['p8'] : '';
                                        // $p9 = isset($_GET['p9']) ? $_GET['p9'] : '';
                                    
                                        // Display table with selected options
                                        echo '<table class="table table-striped table-bordered file-export"><thead><tr>';
                                        
                                        // if (!empty($p1)) { echo '<th>'.$p1.'</th>'; }
                                        if (!empty($p2)) { echo '<th>'.$p2.'</th>'; }
                                        if (!empty($p3)) { echo '<th>'.$p3.'</th>'; }
                                        if (!empty($p4)) { echo '<th>'.$p4.'</th>'; }
                                        if (!empty($p5)) { echo '<th>'.$p5.'</th>'; }
                                        if (!empty($p6)) { echo '<th>'.$p6.'</th>'; }
                                        if (!empty($p7)) { echo '<th>'.$p7.'</th>'; }
                                        if (!empty($p8)) { echo '<th>'.$p8.'</th>'; }
                                        // if (!empty($p9)) { echo '<th>'.$p9.'</th>'; }
                                        
                                        echo '</tr></thead></table>';
                                    }
                                ?>
                                <br>
							</div>
						</div>
					</div>
				</div>
			</div>	
			
				<div class="modal animated rollIn text-left" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myModalLabel41">Select</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form method="get" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                                    <table>
                                        <tr>
                                            <!--<td><input type="checkbox" id="check1" name="p1" value="building"></td>-->
                                            <!--<td><label for="check1">Building</label></td>-->
                                            <td style="pointer-events:none;"><input type="checkbox" id="check2" name="p2" value="wing" checked></td>
                                            <td style="pointer-events:none;"><label for="check2">Wing</label></td>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check3" name="p3" value="floor" checked></td>
                                            <td style="pointer-events:none;"><label for="check3">Floor</label></td>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check4" name="p4" value="flat_no" checked></td>
                                            <td style="pointer-events:none;"><label for="check4">Flat No.</label></td>
                                            <td style="pointer-events:none;"><input type="checkbox" id="check5" name="p5" value="flat_type" checked></td>
                                            <td style="pointer-events:none;"><label for="check5">Flat Type</label></td>
                                        </tr>
                                        <tr>
                                            <td><input type="checkbox" id="check6" name="p6" value="rera_area"></td>
                                            <td><label for="check6">Rera Area</label></td>
                                            <td><input type="checkbox" id="check7" name="p7" value="usable_area"></td>
                                            <td><label for="check7">Usable Area</label></td>
                                            <td><input type="checkbox" id="check8" name="p8" value="flat_cost"></td>
                                            <td><label for="check8">Flat Cost</label></td>
                                        </tr>
                                    </table>
                                    <button type="submit" id="btn" class="btn btn-success btn-min-width mr-1 mb-1">Create Table</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
			
            </div>
        </div>
    </div>
    
<div class="app-content content">
    <div class="content-overlay"></div>
    <div class="content-wrapper" style="padding: 0 2rem 0 2rem;">
        <div class="content-header row"></div>
        <div class="content-body">
	        <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">All Inventory List</h4>
                        </div>
                        <div class="card-content collapse show">
                            <div class="card-body card-dashboard">
                                <p class="card-text"></p>
                                <div class="table-responsive">
						            <?php
							            $query="SELECT * FROM inventery a left join Project b on a.building=b.project_id where a.status='1' order by id DESC";
							            $result=mysqli_query($con,$query);
							            if(mysqli_affected_rows($con))
							            {
                                            echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo'<th>Action</th>';
                                            echo'<th>SrNo</th>';
                                            echo '<th>Project Name</th>';
                                            echo '<th>Wing</th>';
                                            echo '<th>Floor</th>';
                                            echo '<th>Flat</th>';
                                            echo '<th>Flat Type</th>';
                                            echo '<th>Rera Area</th>';
                                            echo '<th>Usable Area</th>';
                                            echo '<th>Cost</th>';
                                            
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            $counter = 0;
									    while($row=mysqli_fetch_array($result))
									    {
									        $id=$row['id'];
                                            $building=$row['project_name'];
									        $wing=$row['wing'];
                                            $floor=$row['floor'];
                                            $flat=$row['flat'];
										    $flat_type=$row['flat_type'];
										    $flat_area=$row['flat_area'];
										    $usable_area=$row['usable_area'];
										    $flat_cost=$row['flat_cost'];
										    
                                            echo'<tr class="odd gradeX">';
                                            echo'<td style="text-align: -webkit-center;">
                                                <a href="#" onclick="delette('.$id.')" name="delette" id="delette"><i class="fa fa-trash-o" style="font-size:20px;color:red"></i> &nbsp;</a>
                                                <a href="Upload_inv.php?id='.$id.'"> &nbsp;<i class="fa fa-edit" style="font-size:20px;color:green"></i></a>
                                                </td>';
                                            echo'<td>'.++$counter.'</td>';
                                            echo'<td>'.$building.'</td>';
                                            echo'<td>'.$wing.'</td>';
                                            echo'<td>'.$floor.'</td>';
                                            echo'<td>'.$flat.'</td>';
                                            echo'<td>'.$flat_type.'</td>';
                                            echo'<td>'.$flat_area.'</td>';
                                            echo'<td>'.$usable_area.'</td>';
                                            echo'<td>'.$flat_cost.'</td>';
                                            
                                            echo'</tr>';
									    }
                                            echo'</tbody>';
                                            echo'</table>';
							            }
							        ?>
					            </div>
				            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
	
<script type="text/javascript">
   function delette(id){
       var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true){
        var tablename = "inventery";
            $.ajax({
            type: "POST",
            url: "delete.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="Upload_inv.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });          
        }
    else{}
    };
</script>

	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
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
	<script src="../app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <script src="../app-assets/js/scripts/forms/select/form-select2.min.js"></script>
    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->
    <script>
        $(document).ready(function() {
            $('.file-export').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'csv'
                ]
            });
        });
    </script>
  </body>
</html>