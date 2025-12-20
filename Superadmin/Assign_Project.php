<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
    include("../db.php");
    
    $id=$_SESSION['username'];
    $assignid=$_POST['id'] ?? '';
    
    $query0="SELECT * FROM `Assign_Project` where assign_project_id='$assignid'";
		$result0=mysqli_query($con,$query0);
		while($row0=mysqli_fetch_array($result0))
			{
			$pid=$row0['project_id'];
			$source=$row0['Sourcing_Manager'];
			$close=$row0['Closing_Manager'];
			$recept=$row0['Receptionist'];
			$souhead=$row0['SourceHead'];
			$telecaller=$row0['Telecaller'];
			$sitehead=$row0['SiteHead'];
			}
			$persource = isset($source) && !empty($source) ? explode(',', $source) : [];
            $perclose = isset($close) && !empty($close) ? explode(',', $close) : [];
            $perrecept = isset($recept) && !empty($recept) ? explode(',', $recept) : [];
            $persouhead = isset($souhead) && !empty($souhead) ? explode(',', $souhead) : [];
            $pertele = isset($telecaller) && !empty($telecaller) ? explode(',', $telecaller) : [];
            $persite = isset($sitehead) && !empty($sitehead) ? explode(',', $sitehead) : [];
            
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
    <title>Assign Project</title>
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
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content" style="min-height: calc(85% - 3.2rem);">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <section>
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Assign New Project <?= $assignid ?></h4>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							    
								<div class="card-text"><p></p></div>
								
								<form class="form" action="Assign_ProjectDB.php" method="post" enctype="multipart/form-data">
									<div class="form-body">
										<input type="hidden" name="mainid" id="mainid" value="<?= $assignid ?>">
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="project">Select Project</label>
													<select id="project121" class="form-control" name="Select_Project" required>
                                                        <option> </option>
                                                        <?php
                                                        $query = "SELECT * FROM Project WHERE status='1'";
                                                        $result = mysqli_query($con, $query);
                                                        while ($row = mysqli_fetch_array($result)) {
                                                            $id = $row['project_id'];
                                                            $name = $row['project_name'];
                                                            $pcolor = $row['default_color'];
                                                            
                                                            $query1 = "SELECT * FROM Assign_Project WHERE project_id='$id' AND status='1'";
                                                            $result1 = mysqli_query($con, $query1);
                                                            $num_rows = mysqli_num_rows($result1);
                                                            
                                                            if ($num_rows == 0) { ?>
                                                                <option style="color:<?= $pcolor ?>" value="<?= $id ?>" <?= $id == $pid ? 'selected="selected"' : '' ?>>
                                                                    <?= $name ?> (Available)
                                                                </option>
                                                            <?php } else { ?>
                                                                <option style="color:<?= $pcolor ?>" value="<?= $id ?>" <?= $id == $pid ? 'selected="selected"' : '' ?> disabled>
                                                                    <?= $name ?> (Already Assigned)
                                                                </option>
                                                            <?php } } ?>
                                                    </select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Site Head</label>
													<select  class="select2-placeholder-multiple form-control" placeholder="Site Head" name="sitehead[]" multiple="multiple" id="sitehead">
													<option value=""></option>
													<?php
    													$query3="select * from Staff where role_id='2' and status!='0'";
    													$result3=mysqli_query($con,$query3);
                                            			while($row3=mysqli_fetch_array($result3)) {
                            							 $id=$row3['staff_id'];
   	                        							$name1=$row3['fullname'];
														?>
   	                        							<option value="<?= $id ?>" 
   	                        							<?php foreach($persite as $i =>$newsitedid) { if($id == $newsitedid){echo 'selected="selected"';}else{echo '';} } ?>><?= $name1 ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Source Head</label>
													<select  class="select2-placeholder-multiple form-control" placeholder="Source Head" name="sourcehead[]" multiple="multiple" id="sourcehead">
													<option value=""></option>
													<?php
													    $query3="select * from Staff where role_id='7' and status!='0'";
    													$result3=mysqli_query($con,$query3);
                                            			while($row3=mysqli_fetch_array($result3)) {
                            							    $id=$row3['staff_id'];
   	                        							    $name1=$row3['fullname'];
														?>
   	                        							<option value="<?= $id ?>" 
   	                        							<?php foreach($persouhead as $i =>$newsrcheadid) { if($id == $newsrcheadid){echo 'selected="selected"';}else{echo '';} } ?>	><?= $name1 ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Sourcing Manager</label>
													<select  class="select2-placeholder-multiple form-control" placeholder="Sourcing Manager" name="sourcingmanager[]" multiple="multiple" id="sourcingmanager">
													<option value=""></option>
													<?php
    													$query="select * from Staff where role_id='3' and status!='0'";
    													$result=mysqli_query($con,$query);
                                            			while($row=mysqli_fetch_array($result)) {
                            							    $id=$row['staff_id'];
   	                        							    $name1=$row['fullname'];
														?>
   	                        							<option value="<?= $id ?>" 
   	                        							<?php foreach($persource as $i =>$newsrcid) { if($id == $newsrcid){echo 'selected="selected"';}else{echo '';} } ?> ><?= $name1 ?></option>
														<?php } ?>
													</select>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">Closing Manager</label>
													<select  class="select2-placeholder-multiple form-control" placeholder="Closing Manager" name="closingmanager[]" multiple="multiple" id="closingmanager">
													<option value=""></option>
													<?php
    													$query1="select * from Staff where role_id='4' and status!='0'";
    													$result1=mysqli_query($con,$query1);
                                            			while($row1=mysqli_fetch_array($result1)) {
                            							    $id=$row1['staff_id'];
   	                        							    $name2=$row1['fullname'];
   	                        							?>
   	                        							<option value="<?= $id ?>" 
   	                        							<?php foreach($perclose as $i =>$newcloid) { if($id == $newcloid){echo 'selected="selected"';}else{echo '';} } ?> ><?= $name2 ?></option>';
   	                        							<?php } ?>
													</select>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Receptionist</label>
													<select  class="select2-placeholder-multiple form-control" placeholder="Receptionist" name="receptionist[]" multiple="multiple" id="receptionist">
													    <option value=""></option>
													<?php
    													$query2="select * from Staff where role_id='5' and status!='0'";
    													$result2=mysqli_query($con,$query2);
                                            			while($row2=mysqli_fetch_array($result2)) {
                            							    $id=$row2['staff_id'];
   	                        							    $name3=$row2['fullname'];
													    ?>
   	                        							<option value=" <?= $id ?>"
   	                        							<?php foreach($perrecept as $i =>$newrecid) { if($id == $newrecid){echo 'selected="selected"';}else{echo '';} } ?> ><?= $name3 ?></option>';
														<?php } ?>
													</select>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Telecaller</label>
													<select  class="select2-placeholder-multiple form-control" placeholder="Telecaller" name="telecaller[]" multiple="multiple" id="telecaller">
													    <option value=""></option>
													<?php
    													$query3="select * from Staff where role_id='8' and status!='0'";
    													$result3=mysqli_query($con,$query3);
                                            			while($row3=mysqli_fetch_array($result3)) {
                            							    $id=$row3['staff_id'];
   	                        							    $name4=$row3['fullname'];
													    ?>
   	                        							<option value=" <?= $id ?>"
   	                        							<?php foreach($pertele as $i =>$newteleid) { if($id == $newteleid){echo 'selected="selected"';}else{echo '';} } ?> ><?= $name4 ?></option>';
														<?php } ?>
													</select>
												</div>
											</div>
											
										</div>
									</div>
									
									<div class="form-actions text-center">
										<button type="reset" <?php if($assignid!=''){ ?> onclick="window.location.href='Assign_Project.php';" <?php } ?> class="btn btn-warning mr-1">
											<i class="ft-x"></i> Clear
										</button>
										<button type="submit" name="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i><?php if($assignid == ''){echo 'Save';}else{echo 'Update';} ?> 
										</button>
									</div>
								</form>	

							</div>
						</div>
					</div>
				</div>
			</div>	
			</section>
			
            </div>
        </div>
    </div>
    
	<div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper" style="padding:0 2rem 0 2rem;">
        <div class="content-header row"></div>
        <div class="content-body">
	    <div class="row">
        
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">All Assign Project List</h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
						<?php
                            $query = "SELECT a.project_name, b.assign_project_id, b.date, b.SiteHead as sithead, b.SourceHead as sourhead, b.Sourcing_Manager as source, b.Closing_Manager as close, b.Receptionist as recept, b.Telecaller as tele
                                      FROM Project a INNER JOIN Assign_Project b ON a.project_id = b.project_id
                                      WHERE b.status=1";
                            $result = mysqli_query($con, $query);
                            if (mysqli_num_rows($result) > 0) {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                echo '<thead>';
                                echo '<tr>';
                                echo '<th>Action</th>';
                                echo '<th>SrNo</th>';
                                echo '<th>Date</th>';
                                echo '<th>Project Name</th>';
                                echo '<th>Site Head</th>';
                                echo '<th>Source Head</th>';
                                echo '<th>Sourcing Manager</th>';
                                echo '<th>Closing Manager</th>';
                                echo '<th>Receptionist</th>';
                                echo '<th>Telecaller</th>';
                                echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                
                                $counter = 0;
                                
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $id = $row['assign_project_id'];
                                    $date = $row['date'];
                                    $formattedDate = date('d-m-Y', strtotime($date));
                                    $project_name = $row['project_name'];
                                    $sitHead = getStaffNames($con, $row['sithead']);
                                    $sourceHead = getStaffNames($con, $row['sourhead']);
                                    $sourcingManager = getStaffNames($con, $row['source']);
                                    $closingManager = getStaffNames($con, $row['close']);
                                    $receptionist = getStaffNames($con, $row['recept']);
                                    $telecaller = getStaffNames($con, $row['tele']);
                                        
                                    echo '<tr class="odd gradeX">';
                                    echo '<td><a onclick="delette('.$id.')" name="delete" id="delete"><i class="fa fa-trash-o" style="font-size:20px;color:red"></i></a> &nbsp;/
                                            <form id="assignProjectForm'.$id.'" action="Assign_Project.php" method="POST" style="display:none;">
                                                <input type="hidden" name="id" value="'.$id.'">
                                            </form>
                                            <a href="#" onclick="document.getElementById(\'assignProjectForm'.$id.'\').submit();">
                                                &nbsp;<i class="fa fa-edit" style="font-size:20px;color:green"></i>
                                            </a>
                                        </td>';
                                    echo '<td>' . ++$counter . '</td>';
                                    echo '<td>' . $formattedDate . '</td>';
                                    echo '<td>' . $project_name . '</td>';
                                    echo '<td>' . $sitHead . '</td>';
                                    echo '<td>' . $sourceHead . '</td>';
                                    echo '<td>' . $sourcingManager . '</td>';
                                    echo '<td>' . $closingManager . '</td>';
                                    echo '<td>' . $receptionist . '</td>';
                                    echo '<td>' . $telecaller . '</td>';
                                    echo '</tr>';
                                }
                                
                                echo '</tbody>';
                                echo '</table>';
                            } else {
                                echo 'No records found.';
                            }
                            
                            mysqli_close($con);
                            
                            function getStaffNames($con, $staffIds) {
                                $idsArray = explode(',', $staffIds);
                                $names = [];
                                
                                foreach ($idsArray as $id) {
                                    $query = "SELECT fullname FROM Staff WHERE staff_id=?";
                                    $stmt = mysqli_prepare($con, $query);
                                    mysqli_stmt_bind_param($stmt, "i", $id);
                                    mysqli_stmt_execute($stmt);
                                    $result = mysqli_stmt_get_result($stmt);
                                    $row = mysqli_fetch_assoc($result);
                                    if ($row) {
                                        $names[] = $row['fullname'];
                                    }
                                }
                                
                                return implode(',', $names);
                            }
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
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>	
    
    <script type="text/javascript">
        function delette(id){
            var r=confirm("Are you sure? You want to Delete Information?");
            if (r==true) {
            var tablename = "Assign_Project";
                $.ajax({
                type: "POST",
                url: "delete.php",
                    data:{id:id,tablename:tablename},
                })
                .done(function(data){
                 var response = $.parseJSON(data);
                 console.log(data);
                    window.location="Assign_Project.php";
                    alert("Your Details Deleted SuccessFully");
                    })
                    .fail(function(){
                    alert("Oops!!");
                });          
            }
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