<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
    $id=$_SESSION['username'];
    // echo $con;
    $query2="SELECT * FROM `Staff` A inner join User_Role B on A.role_id=B.user_role_id where A.status!='0' and A.role_id!='1' and A.staff_id='$_GET[id]'";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2))
        {
            $id1=$row2['staff_id'];
            $id2=$row2['role_id'];
			$image1=$row2['staff_image'];
			$fname1=$row2['fullname'];
			$company1=$row2['company'];
			$mobile1=$row2['mobile'];
            $email1=$row2['email'];
            $desg1=$row2['desg'];
			$role_id1=$row2['user_type'];
            $uname1=$row2['username'];
            $pass1=$row2['password'];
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
    <title>Staff Master</title>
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
    <style>
    .table td{
        padding:0.75rem;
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
            <section>
			<div class="row match-height">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add New Staff</h4>
							<!--<div class="heading-elements">
								<ul class="list-inline mb-0">
									<button type="button" class="btn btn-info" data-toggle="modal" data-target="#rollIn" style="display:flex">
                                        Upload Staff Data
                                    </button>
								</ul>
							</div>-->
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
								<div class="card-text"><p></p></div>
								<form class="form" action="Staff_MasterDB.php" method="POST" enctype="multipart/form-data" autocomplete="off">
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
												        <?php if (empty($_FILES['image']['name']) && !empty($image1)) { ?>
			                                             <input type="hidden" name="img_value" value="<?php echo $image1; ?>">
		                                                <?php } ?>
												    <input type="hidden" name="imagename" id="imagename" value="<?php echo $sphoto ?>">
												</div>
											</div>
											<div class="col-md-3">
											    <div class="form-group">
											        <img src="<?php echo $image1 ?>" style="width:150px;">
											    </div>
											</div>
										</div>
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">Full Name</label>
													<input type="text" id="fullname" class="form-control" placeholder="Name" name="fullname" value="<?php echo $fname1 ?>" required>
												</div>
											</div>	
											<!-- <div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">Company</label>
													<input type="text" id="company" class="form-control" placeholder="company" name="company">
												</div>
											</div>	 -->
											<div class="col-md-6">
                                              <div class="form-group">
                                                <label for="eventInput3">Mobile Number</label>
                                                <input type="text" id="mobile" class="form-control" placeholder="Mobile Number" name="mobile" maxlength="10" minlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" onkeyup="checkMobile()" value="<?php echo $mobile1 ?>" required>
                                                <h5 id="mobileError" style="color:red;font-weight:bold;display:none;text-align:center">Mobile number already exists</h5>
                                              </div>
                                            </div>	
                                            <div class="col-md-6">
                                              <div class="form-group">
                                                <label for="eventInput4">Email</label>
                                                <input type="email" id="email" class="form-control" placeholder="Email" name="email" value="<?php echo $email1 ?>" onkeyup="checkEmail()">
                                                <h5 id="emailError" style="color:red;font-weight:bold;display:none;text-align:center">Email already exists</h5>
                                              </div>
                                            </div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Designation</label>
													<input type="text" id="desg" class="form-control" name="desg" value="<?php echo $desg1 ?>" placeholder="Designation">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Role</label>
													<select id="role" name="role" class="form-control" required>
													    <option value='Other'>Other</option>
													    <?php
													    $query="select * from User_Role where status!='0'";
													    $result=mysqli_query($con,$query);
			                                            while($row=mysqli_fetch_array($result))
									                        {
									                            $id=$row['user_role_id'];
									   	                        $type=$row['user_type'];
									   	                        if($type != 'Superadmin' && $type != 'Channel Partner'){
									   	                        echo '<option value="'.$id.'" '.(( $id == $id2)?'selected="selected"':"").'>'.$type.'</option>';}
									                        }
													    ?>
													</select>
												</div>
											</div>
											<?php if(empty($id1)){ ?>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Project</label>
													<select id="proj" name="proj" class="form-control" required>
													    <option value=""></option>
													    <?php
													    $query="select * from Project where status='1'";
													    $result=mysqli_query($con,$query);
			                                            while($row=mysqli_fetch_array($result))
									                        {
									                            $project_id=$row['project_id'];
									   	                        $project_name=$row['project_name'];
									   	                        echo '<option value="'.$project_id.'">'.$project_name.'</option>';
									                        }
													    ?>
													</select>
												</div>
											</div>
											<?php } ?>
										</div>
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="uname">Login Username</label>
													<input type="text" id="uname" class="form-control" name="uname" value="<?php echo $uname1 ?>" placeholder="Username" onkeyup="getvisit()" required  autocomplete="off">
												</div>
												<h5 id="error" style="color:red;font-weight:bold;display:none;text-align:center">USERNAME ALREADY EXIST</h5>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="pword">Password</label>
													<input type="password" id="pword" class="form-control" name="pword" placeholder="Password" value="<?php echo $pass1 ?>" required>
												<i class="fa fa-eye-slash" id="faicon1" onclick="myFunction()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
												</div>
											</div>
										</div>
									</div>

									<div class="form-actions text-center">
										<button type="button" class="btn btn-warning mr-1">
											<i class="ft-x"></i> Cancel
										</button>
										<button type="submit" name="submit" id="submit" class="btn btn-primary">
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
                                <div class="card-header">
                                    <h4 class="card-title">All Staff List</h4>
                                    <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
                                    <div class="heading-elements">
                                        <ul class="list-inline mb-0">
                                            <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                                            <li><a  onClick="window.location.reload();"><i class="ft-rotate-cw"></i></a></li>
                                            <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-content collapse show">
                                    <div class="card-body card-dashboard">
                                        <p class="card-text"></p>
                                        <div class="table-responsive">
                                        
                						<?php
                							$query="SELECT * FROM `Staff` A inner join User_Role B on A.role_id=B.user_role_id where A.status!='0' and A.role_id!='1' order by staff_id DESC";
                							$result=mysqli_query($con,$query);
                							if(mysqli_affected_rows($con))
                							{
                                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                                    echo '<thead>';
                                                    echo '<tr>';
                                                    echo'<th>Delete/Edit</th>';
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
	
<!-- Modalnew -->
				<div class="modal animated rollIn text-left" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
					<div class="modal-dialog" role="document">
						<div class="modal-content">
							<div class="modal-header">
								<h4 class="modal-title" id="myModalLabel41">Upload Staff Data</h4>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<form method="POST" action="StaffexcelUpload.php" enctype="multipart/form-data">
								<input type="hidden" name="custid" id="custid">
								<div class="modal-body">
			                        <label>Sample Excel :</label>
			                        <a href="https://avpride.in/Admin/assets/excel for staff add.csv" download="">Download</a>
		                        </div>
								<div class="modal-body">
			                        <label>Upload CSV File</label>
			                        <input type="file" name="file" class="form-control">
		                        </div>
								<div class="modal-footer">
									<button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button>
									<button type="submit" name="submit" class="btn btn-outline-primary">Save</button></a>
								</div>
							</form>
						</div>
					</div>
				</div>
		
    <script>
    function getvisit() {
        var num = document.getElementById('uname').value;
        if (num !== '') {
            $.ajax({
                type: "POST",
                url: "getdata.php",
                data: { num: num },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.username) {
                        document.getElementById('error').style.display = "block";
                        document.getElementById('submit').disabled = true;
                    } else {
                        document.getElementById('error').style.display = "none";
                        document.getElementById('submit').disabled = false;
                    }
                }
            });
        } else {
            document.getElementById('error').style.display = "none";
            document.getElementById('submit').disabled = false;
        }
    }
        
    function checkEmail() {
        var email = document.getElementById('email').value;
        if (email !== '') {
            $.ajax({
                type: "POST",
                url: "getdata1.php",
                data: { email: email },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.username) {
                        document.getElementById('emailError').style.display = "block";
                        document.getElementById('submit').disabled = true;
                    } else {
                        document.getElementById('emailError').style.display = "none";
                        document.getElementById('submit').disabled = false;
                    }
                }
            });
        } else {
            document.getElementById('emailError').style.display = "none";
            document.getElementById('submit').disabled = false;
        }
    }
    
    function checkMobile() {
        var mobile = document.getElementById('mobile').value;
        if (mobile !== '') {
            $.ajax({
                type: "POST",
                url: "getdata2.php",
                data: { mobile: mobile },
                success: function(response) {
                    var data = JSON.parse(response);
                    if (data.username) {
                        document.getElementById('mobileError').style.display = "block";
                        document.getElementById('submit').disabled = true;
                    } else {
                        document.getElementById('mobileError').style.display = "none";
                        document.getElementById('submit').disabled = false;
                    }
                }
            });
        } else {
            document.getElementById('mobileError').style.display = "none";
            document.getElementById('submit').disabled = false;
        }
    }

</script>
	 <!--      for show password    -->
<script>
    function myFunction() {
      var x = document.getElementById("pword");
      if (x.type === "password") {
        x.type = "text";
      } else {
        x.type = "password";
      }
      $('#faicon').toggleClass('fa-eye fa-eye-slash');
      $('#faicon1').toggleClass('fa-eye fa-eye-slash');
    }
  </script>
    
	<script type="text/javascript">
    function delette1(id){
       var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true) {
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
    
	<!--      for  mobile   validation    -->
    <script>
       function validate(evt) {
      var theEvent = evt || window.event;
      // Handle paste
      if (theEvent.type === 'paste') {
          key = event.clipboardData.getData('text/plain');
      } else {
      // Handle key press
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
      }
      var regex = /[0-9]|\../;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    </script>
	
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
  </body>
</html>