<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
    
    $id=$_SESSION['username'];
    
    $query2="SELECT * FROM `Project` where status!='0' and project_id='$_GET[id]'";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2)){
            $id1=$row2['project_id'];
            $project_image1=$row2['project_logo'];
            $project_name1=$row2['project_name'];
            $project_rera1=$row2['project_rera'];
            $p_head1=$row2['phead'];
            $p_accholder1=$row2['paccholder'];
            $p_address1=$row2['paddress'];
            $project_brochure1=$row2['brochure'];
            $project_video1=$row2['video'];
            $project_costsheet1=$row2['costsheet'];
            $p_accno1=$row2['paccno'];
            $p_bank1=$row2['pbank'];
            $p_ifsc1=$row2['pifsc'];
            $p_branch1=$row2['pbranch'];
            $p_micr1=$row2['pmicr'];
        }
        
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    $serverUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
    $sphoto = $serverUrl . "/app-assets/images/nophoto.png";
?>


<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Add Project</title>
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
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <section>
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add New Project</h4>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
								<div class="card-text"><p></p></div>
								<form class="form" action="Project_MasterDB.php" method="POST" enctype="multipart/form-data">
									<div class="form-body">
										<input type="hidden" name="mainid" id="mainid" value="<?php echo $id1 ?>">
										<div class="row">
										    <div class="col-md-3">
												<div class="form-group">
													<a class="mr-2" href="#">
												        <img src="<?php echo $sphoto ?>" alt="users avatar" id="output" name="output" class="users-avatar-shadow rounded-circle" height="64" width="64">
												    </a>
												    <label for="image" class="btn btn-sm btn-primary mr-25" style="margin-bottom: 0rem;">Upload</label>
												        <input style="display:none" class="btn btn-sm btn-primary mr-25" type="file" name="image" id="image" accept="image/*" onchange="loadFile(event)">
												        <?php if (empty($_FILES['image']['name']) && !empty($project_image1)) { ?>
			                                             <input type="hidden" name="img_value" value="<?php echo $project_image1; ?>">
		                                                <?php } ?>
												    <input type="hidden" name="imagename" id="imagename" value="<?php echo $sphoto ?>">
												</div>
											</div>
											<div class="col-md-3">
											    <div class="form-group">
											        <img src="<?php echo $project_image1 ?>" style="width:150px;">
											    </div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-4">
												<div class="form-group">
													<label for="project">Project Name</label>
													<input type="text" id="project" class="form-control" placeholder="Project Name" name="project" value="<?php echo $project_name1 ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="rera">Project RERA No.</label>
													<input type="text" id="rera" class="form-control" placeholder="RERA No." name="rera" value="<?php echo $project_rera1 ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="phead">Project Head</label>
													<input type="text" id="phead" class="form-control" placeholder="Head Name" name="phead" value="<?php echo $p_head1 ?>">
												</div>
											</div>
											<div class="col-md-8">
												<div class="form-group">
													<label for="paddress">Project Address</label>
													<input type="text" id="paddress" class="form-control" placeholder="Address" name="paddress" value="<?php echo $p_address1 ?>">
												</div>
											</div>
										</div>
										<div class="row">
										    <div class="col-md-4">
												<div class="form-group">
													<label for="brochure">Project Brochure</label>
													<input type="file" id="brochure" class="form-control" placeholder="Brochure" name="brochure">
													<input type="hidden" name="brochureup" value="<?php echo $project_brochure1 ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="brochure">Project Video</label>
													<input type="file" id="video" class="form-control" placeholder="Video" name="video">
													<input type="hidden" name="videoup" value="<?php echo $project_video1 ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="brochure">Project Costsheet</label>
													<input type="file" id="costsheet" class="form-control" placeholder="Costsheet" name="costsheet">
													<input type="hidden" name="costsheetup" value="<?php echo $project_costsheet1 ?>">
												</div>
											</div>
										</div>
									</div>
									<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                        <legend style="color:#000">A/c Details for DD and NOC</legend>
										<div class="row">
										    <div class="col-md-4">
												<div class="form-group">
													<label for="paccholder">Project A/c Holder</label>
													<input type="text" id="paccholder" class="form-control" placeholder="A/c Holder Name" name="paccholder" value="<?php echo $p_accholder1 ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="paccno">A/c No.</label>
													<input type="text" id="paccno" class="form-control" placeholder="A/c No." name="paccno" maxlength="16" value="<?php echo $p_accno1 ?>" pattern=".{9,15}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
												</div>
											</div>
                                            <div class="col-md-4">
												<div class="form-group">
													<label for="pbank">Bank name</label>
													<input type="text" id="pbank" class="form-control" placeholder="Bank Name" name="pbank" value="<?php echo $p_bank1 ?>">
												</div>
											</div>
                                            <div class="col-md-4">
												<div class="form-group">
													<label for="pifsc">IFSC Code</label>
													<input type="text" id="pifsc" class="form-control" placeholder="IFSC Code" name="pifsc" value="<?php echo $p_ifsc1 ?>">
												</div>
											</div>
											<div class="col-md-4">
												<div class="form-group">
													<label for="pbranch">Branch Name</label>
													<input type="text" id="pbranch" class="form-control" placeholder="Branch Name" name="pbranch" value="<?php echo $p_branch1 ?>">
												</div>
											</div>
                                            <div class="col-md-4">
												<div class="form-group">
													<label for="pmicr">MICR Code</label>
													<input type="text" id="pmicr" class="form-control" placeholder="MICR Code" name="pmicr" value="<?php echo $p_micr1 ?>">
												</div>
											</div>
										</div>
									</fieldset>
									<div class="form-actions text-center">
										<button type="reset" class="btn btn-warning mr-1">
											<i class="ft-x"></i> Cancel
										</button>
										<button type="submit" name="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Save
										</button>
									</div>
								</form>	
							</div>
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
                        <div class="card-header"><h4 class="card-title">All Project List</h4></div>
                        <div class="card-content collapse show">
                            <div class="card-body card-dashboard">
                                <p class="card-text"></p>
                                <div class="table-responsive">
						            <?php
							            $query="SELECT * FROM `Project` where status!='0' order by project_id DESC";
							            $result=mysqli_query($con,$query)or die(mysqli_error());
							            
							            if(mysqli_affected_rows($con))
							            {
                                            echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo'<th>Delete</th>';
                                            // echo'<th>SrNo</th>';
                                            // echo'<th>Date</th>';
                                            echo '<th>Project Name</th>';
                                            echo '<th>Rera No.</th>';
                                            echo '<th>Head</th>';
                                            echo '<th>Acc. Holder</th>';
                                            echo '<th>Address</th>';
                                            echo '<th>Brochure</th>';
                                            echo '<th>Video</th>';
                                            echo '<th>Costsheet</th>';
                                            
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            $counter = 0;
									    while($row=mysqli_fetch_array($result))
									    {
									        $id=$row['project_id'];
                                            // $date=$row['date'];
                                            // $date1 = date('d-m-Y', strtotime($date));
									        $project_name=$row['project_name'];
                                            $project_rera=$row['project_rera'];
                                            $phead=$row['phead'];
                                            $paccholder=$row['paccholder'];
                                            $paddress=$row['paddress'];
										    $project_color=$row['default_color'];
										    $brochure=$row['brochure'];
										    $video=$row['video'];
										    $costsheet=$row['costsheet'];
										    
                                            echo'<tr class="odd gradeX">';
                                            echo'<td style="text-align: -webkit-center;"><a href="#" onclick="delette('.$id.')" name="delette" id="delette"><i class="fa fa-trash-o" style="font-size:20px;color:red"></i> &nbsp;</a>
                                                <a href="Project_Master.php?id='.$id.'"> &nbsp;<i class="fa fa-edit" style="font-size:20px;color:green"></i></a></td>';
                                            // echo'<td>'.++$counter.'</td>';
                                            // echo'<td>'.$date1.'</td>';
                                            echo'<td>'.$project_name.'</td>';
                                            echo'<td>'.$project_rera.'</td>';
                                            echo'<td>'.$phead.'</td>';
                                            echo'<td>'.$paccholder.'</td>';
                                            echo'<td>'.$paddress.'</td>';
                                            echo'<td><a href="'.$brochure.'" download="'.$project_name.'_Brochure">Brochure</a></td>';
                                            echo'<td><a href="'.$video.'" download="'.$project_name.'_Video">Video</a></td>';
                                            echo'<td><a href="'.$costsheet.'" download="'.$project_name.'_Costsheet">Costsheet</a></td>';
                                            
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
        if (r==true)
        {
        var tablename = "Project";
            $.ajax({
            type: "POST",
            url: "delete.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="Project_Master.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });          
        }
    };
</script>
	
	<script>
    var loadFile = function(event) {
        var image = document.getElementById('output');
        image.src = URL.createObjectURL(event.target.files[0]);
        var files = document.getElementById('image').files;
      if (files.length > 0) {
        getBase64(files[0]);
      }
    };
    function getBase64(file) {
      var reader = new FileReader();
      reader.readAsDataURL(file);
      reader.onload = function () {
         console.log(reader.result);
         document.getElementById('imagename').value = reader.result;
      };
      reader.onerror = function (error) {
         console.log('Error: ', error);
      };
    }
</script>

    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.html5.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.print.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.colVis.min.js"></script>
    <!-- END: Page Vendor JS-->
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
  </body>
</html>