<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");
$id=$_SESSION['username'];
$staff_id=$_SESSION['staff_id'];
 $sessionprojectid = $_SESSION['project_id'];

    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
            $telename=$row1['fullname'];
        }

    $query = "Select id from teledata where status='1' and contacted=''";
    $result=mysqli_query($con,$query);
    $rowcount = mysqli_num_rows($result);
    
    if($rowcount > 0) {
        
        $query1="SELECT * FROM `teledata` WHERE tele_id='$staff_id' and status='1' and contacted=''";
        $result1=mysqli_query($con,$query1);
        $rcount = mysqli_num_rows($result1);
        echo $sessionprojectid;
        if($rcount == 0){
            $querynew = "UPDATE teledata SET tele_id = '$staff_id' WHERE project = '$sessionprojectid' and tele_id='' ORDER BY RAND() LIMIT 1";
            $result=mysqli_query($con,$querynew);
            if ($result) {
                $affected_rows = mysqli_affected_rows($con);
            if($affected_rows > 0 ){
                echo '<script>window.location.reload();</script>';
            }else{
                $telemobile = "NO DATA FOUND";
            }
        }
        }else{
            while($row1=mysqli_fetch_array($result1))
            {
            $mainid4=$row1['id'];
            $exlname=$row1['name'];
            $exlmobile=$row1['number'];
            $exlemail=$row1['email'];
            }
        }
    }else{
        $telemobile = "NO DATA FOUND";
    }
        
    if (isset($_POST['addres'])) {
            $exlid = isset($_POST['exlid']) ? $_POST['exlid'] : '';
            $teleid = isset($_POST['teleid']) ? $_POST['teleid'] : '';
            $contacted = isset($_POST['contacted']) ? $_POST['contacted'] : '';
            $dispo = isset($_POST['dispo']) ? $_POST['dispo'] : '';
            $remark = isset($_POST['remark']) ? $_POST['remark'] : '';
            $fdate = isset($_POST['fdate']) ? $_POST['fdate'] : '';
            
                $updateQuery = "UPDATE teledata SET tele_id=?, contacted=?, descrip=?, remark=?, fdate=? WHERE id=?";
                $updateStmt = $con->prepare($updateQuery);
                
                if ($updateStmt) {
                    // Bind parameters and execute update
                    $updateStmt->bind_param('sssssi', $teleid, $contacted, $dispo, $remark, $fdate, $exlid);
                    
                    if ($updateStmt->execute()) {
                        
                        $name = isset($_POST['name']) ? $_POST['name'] : '';
                        $email = isset($_POST['email']) ? $_POST['email'] : '';
                        $phonenumber = isset($_POST['phonenumber']) ? $_POST['phonenumber'] : '';
                        $vidate = isset($_POST['vidate']) ? $_POST['vidate'] : '';
                        $vitime = isset($_POST['vitime']) ? $_POST['vitime'] : '';
                        $resaddress = isset($_POST['resaddress']) ? $_POST['resaddress'] : '';
                        $age = isset($_POST['age']) ? $_POST['age'] : '';
                        $respin = isset($_POST['respin']) ? $_POST['respin'] : '';
                        $budget = isset($_POST['budget']) ? $_POST['budget'] : '';
                        $configuration = isset($_POST['configuration']) ? $_POST['configuration'] : '';
                        $buyingpurpose = isset($_POST['buyingpurpose']) ? $_POST['buyingpurpose'] : '';
                        $construction = isset($_POST['construction']) ? $_POST['construction'] : '';
                        
                        $chk="";
                        foreach($configuration as $chk1)  
                           {  
                              $chk .= $chk1.",";  
                           }
                        $query="INSERT INTO Customer_Details (`teleid`,`projectid`,`customervisit`,`visit`,`visit_date`, `visit_time`,`fname`, `mobile`, `email`, `resaddress`,`age`,`configur`,`respin`, `budget`, `construct`, `buyingpurpose`,`status`)
                                                    VALUES ('$teleid','$sessionprojectid','televisit','Telecaller','$vidate','$vitime','$name','$phonenumber','$email','$resaddress','$age','$chk','$respin','$budget','$construction','$buyingpurpose','2')";
                        if($con->query($query) == TRUE){}
                        
                        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
                        <script>
                        Swal.fire({
                            icon: "success",
                            title: "Response Updated",
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = "telecaller.php";
                        });
                      </script>';
                    } else {
                        die("Error executing statement: " . $updateStmt->error);
                    }
                }  else {
                    die("Error preparing statement: " . $con->error);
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
    <title>Telecaller</title>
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
        .rad-input {
          position: absolute;
          left: 0;
          top: 0;
          width: 1px;
          height: 1px;
          opacity: 0;
          z-index: -1;
        }
        .rad-design {
          width: 17px;
          height: 17px;
          border-radius: 100px;
          background: linear-gradient(to right bottom, hsl(154, 97%, 62%), hsl(225, 97%, 62%));
          position: relative;
        }
        .rad-design::before {
          content: '';
          display: inline-block;
          width: inherit;
          height: inherit;
          border-radius: inherit;
          background: hsl(0, 0%, 90%);
          transform: scale(1.1);
          transition: .3s;
        }
        .rad-input:checked+.rad-design::before {
          transform: scale(0);
        }
        html body .content .content-wrapper {
            padding: 0.1rem 0 0 29px;
        }
        .rad-text {
          margin-left: 14px;
          letter-spacing: 1px;
          font-weight: 400;
          font-size: 14px;
          overflow-wrap: anywhere;
          transition: .3s;
        }
        .rad-text2 {
        margin-left: 14px;
        letter-spacing: 1px;
        font-weight: 700;
        font-size: 14px;
        transition: .3s;
        }
        .rad-label {
          display: flex;
          align-items: center;
          cursor: pointer;
          transition: .3s;
        }
        .rad-label2 {
          display: flex;
          align-items: center;
          cursor: pointer;
          transition: .3s;
          justify-content: center;
        }
    </style>
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body onload="getvisit()" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body"><section class="row flexbox-container">
		
		    <div class="row match-height" style="width:100%">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
						    <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2" style="font-size: 1.5rem!important;margin:auto;font-weight:bold"><p>TELECALLING DATA</p></h6>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							<h6 id="error" style="color:red;font-weight:bold;text-align:center">Contact Details:- <?= $telemobile?> </h6>
							    <div class="form-body" style="margin-bottom:30px;">
							        <form class="form" id="form" action="telecaller.php" method="post">
    								    <div class="row">
    										<div class="col-md-6">
    											<div class="form-group">
    												<span style="font-weight:bold;">Full Name* :</span>
                                                    <input type="text" name="name" id="Name" value="<?php echo $exlname ?>" class="form-control" required>
                                                    <input type="hidden" name="teleid" value="<?php echo $staff_id ?>">
                                                    <input type="hidden" name="exlid" value="<?php echo $mainid4 ?>">
    											</div>
    										</div>
    										<div class="col-md-6">
    											<div class="form-group">
    												<span style="font-weight:bold;">Email* :</span>
                                                    <input type="text" name="email" id="Email" value="<?php echo $exlemail ?>" class="form-control">
    											</div>
    										</div>
    										<div class="col-md-6">
    											<div class="form-group">
    												<span style="font-weight:bold;">Mobile Number* :</span>
                                                    <input type="text" name="phonenumber" id="phonenumber" value="<?php echo $exlmobile ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" maxlength="10">
    											</div>
    										</div>
    								    </div>
    								    <div class="row">
    										<div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="call_picked" style="font-weight:bold;">Contacted:</label>
                                                    <div class="col-md-6">
                                                        <input type="radio" name="contacted" id="yes" value="yes" class="form-control" style="display:inline-block; margin-right:10px;" checked>
                                                        <label for="yes">Yes</label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="radio" name="contacted" id="no" value="no" class="form-control" style="display:inline-block; margin-right:10px;">
                                                        <label for="no">No</label>
                                                    </div>
                                                </div>
                                            </div>
    										<div class="col-md-6">
    											<div class="form-group">
    												<span style="font-weight:bold;">disposition* :</span>
                                                    <select name="dispo" id="dispo" class="form-control" onchange="changedinterest(value)">
                                                        <option value=""> </option>
                                                        <option value="Lead">Lead</option>
                                                        <option value="Call Back">Call Back</option>
                                                        <option value="Already Applied">Already Applied</option>
                                                        <option value="DND">DND</option>
                                                        <option value="Not Interested">Not Interested</option>
                                                    </select>
    											</div>
    										</div>
    										<div class="col-md-6">
    											<div class="form-group">
    												<span style="font-weight:bold;">Remark* :</span>
                                                    <textarea name="remark" id="remark" class="form-control"></textarea>
    											</div>
    										</div>
    										<div class="col-md-6" id="fdate" style="display:none;">
    											<div class="form-group">
    												<span style="font-weight:bold;">Followup Date* :</span>
                                                    <input type="date" name="fdate" id="fdate" class="form-control">
    											</div>
    										</div>
    								    </div>
    								    <hr>
    								    
    								    <div id="leadform" style="display:none">
            			 				    <div class="row">
                            			            <div class="col-md-6 col-sm-6 col-12 float-sm-left text-center text-sm-left">
                            			                <fieldset class="form-group position-relative has-icon-left">
                            			                    <span style="font-weight:bold;">Date of Visit*: </span>
                            			                    <input type="date" class="form-control" id="vidate" name="vidate" required style="display:inline-block;padding:5px;width:70%">
                            			                </fieldser>
            							            </div>
                                                    <div class="col-md-6  float-sm-left text-center text-sm-left" style="text-align: center;">
                                                        <fieldset class="form-group position-relative has-icon-left">
                           					                <span style="font-weight:bold;">Time of Visit* :</span>
              							                    <select name="vitime" class="form-control"  id="vitime" required style="display:inline-block;padding:5px;width:70%">
                							                    <option value="9Am-12Pm" (( <?php echo $vtime ?> == 9Am-12Pm)?'selected="selected"':"")>9 AM - 12 PM</option>
                							                    <option value="12Pm-3Pm" (( <?php echo $vtime ?> == 12Pm-3Pm)?'selected="selected"':"")>12 PM - 3 PM</option>
                							                    <option value="3Pm-6Pm" (( <?php echo $vtime ?> == 3Pm-6Pm)?'selected="selected"':"")>3 PM - 6 PM</option>
                							                    <option value="6Pm-9Pm" (( <?php echo $vtime ?> == 6Pm-9Pm)?'selected="selected"':"")>6 PM - 9 PM</option>
             							                    </select>
            							                </fieldset>
            							            </div>
                         			            </div><br>
            						            <h3><span style="background:black;color:white">Customer Details : &nbsp;</span></h3><br>
            						            
            									<div class="form-body">
            										<div class="row">
            											<div class="col-md-6">
            												<div class="form-group">
            													<label for="eventInput3">Location</label>
            													<select  class="select2-placeholder-multiple form-control" name="resaddress">
                												<option value="virar">Virar</option>
                												<option value="nallasopara">Nallasopara</option>
                												<option value="vasai">Vasai</option>
                												<option value="naigaon">Naigaon</option>
                												<option value="bhayander">Bhayander</option>
                												<option value="borivali">Borivali</option>
                												<option value="kandivali">Kandivali</option>
                												<option value="malad">Malad</option>
                												<option value="goregaon">Goregaon</option>
                												<option value="ram mandir">Ram Mandir</option>
                												<option value="jogeshwari">Jogeshwari</option>
                												<option value="andheri">Andheri</option>
                												<option value="ville parle">Ville Parle</option>
                												<option value="santacruz">Santacruz</option>
                												<option value="khar road">Khar Road</option>
                												<option value="bandra">Bandra</option>
                												<option value="mahim">Mahim</option>
                												<option value="matunga road">Matunga Road</option>
                												<option value="dadar">Dadar</option>
                												<option value="prabhadevi">Prabhadevi</option>
                												<option value="lower parel">Lower Parel</option>
                												<option value="mahalxmi">Mahalxmi</option>
                												<option value="mumbai central">Mumbai Central</option>
                												<option value="grant road">Grant Road</option>
                												<option value="charni oad">Charni Road</option>
                												<option value="marine lines">Marine Lines</option>
                												<option value="">Churgate</option>
            													</select>
            												</div>
            											</div>
            											<div class="col-md-6">
            												<div class="form-group">
            													<label for="eventInput3">Age</label>
            													<select  class="select2-placeholder-multiple form-control" name="age">
            												        <option value="Under 25">Under 25</option>
                                                                    <option value="25-50">25-50</option>
                                                                    <option value="50-70">50-70</option>
                                                                    <option value="70 and Over">70 and Over</option>
            													</select>
            												</div>
            											</div>
            											
            											<div class="col-md-6">
            												<div class="form-group">
            													<label for="eventInput7">PIN Code :</label>
            													<input type="text" placeholder="PIN Code" minlength="6" maxlength="6" onkeypress='validate(event)' value="<?php echo $respin ?>" class="form-control" id="respin" name="respin"  style="display:inline-block;padding:7px;">
            												</div>
            											</div>
            										</div>	
            										
            										<?php if($cid==''){ ?>
            										<h3><span style="background:black;color:white">Customer Requirements :&nbsp;</span></h3><br>
            										<div class="row">
            											<div class="col-md-3">
            												<div class="form-group">
            													<label for="eventInput14">Budget* : </label><br>
            													<label class="rad-label">
            													    <input type="radio"  name="budget" value="25-30Lakh" class="rad-input"> 
            													    <div class="rad-design"></div>
                													<div class="rad-text">25-30 Lakh</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" name="budget" value="30-35Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">30-35 Lakh</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" name="budget" value="35-40Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">35-40 Lakh</div>
                												</label>
                												<label class="rad-label">
            													<input type="radio" name="budget" value="40-45Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">35-40 Lakh</div>
                												</label>
                												<label class="rad-label">
            													<input type="radio" value="45-50Lakh" name="budget" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">45-50 Lakh</div>
                												</label>
                												<label class="rad-label">
            													<input type="radio" name="budget" value="50-55Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">50-55 Lakh</div>
                												</label>
                												<label class="rad-label">
            													<input type="radio" name="budget" value="55-60Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">55-60 Lakh</div>
                												</label>
                												<label class="rad-label">
            													<input type="radio" name="budget" value="60-65Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">60-65 Lakh</div>
                												</label>
                												<label class="rad-label">
            													<input type="radio" name="budget" value="65Lakh" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">>65 Lakh</div>
                												</label>
            												</div>
            											</div>
            											<div class="col-md-3">
            												<div class="form-group">
            													<label for="eventInput13">Configuration* :</label><br> &nbsp;&nbsp;
            													<label class="rad-label">
            													<input type="checkbox" name="configuration[]" id="1bhk" value="1BHK" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">1 BHK</div>
                												</label>
            													<label class="rad-label">
            													<input type="checkbox" name="configuration[]" id="1.5bhk" value="1.5BHK" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">1.5 BHK</div>
                												</label>
            													<label class="rad-label">
            													<input type="checkbox" name="configuration[]" id="2bhk" value="2BHK" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">2 BHK</div>
                												</label>
            													<label class="rad-label">
            													<input type="checkbox" id="3bhk" name="configuration[]" value="3BHK" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">3 BHK</div>
                												</label>
            												</div>
            											</div>
            											
            											<div class="col-md-3">
            												<div class="form-group">
            													<label for="eventInput17">Purpose Of Buying* : </label><br>&nbsp;&nbsp;
            													<label class="rad-label">
            													<input type="radio" name="buyingpurpose" id="personal" value="Personal Use" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">Personal Use</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" id="investment" name="buyingpurpose" value="Investment" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">Investment</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" id="second" name="buyingpurpose" value="Second Home" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">Second Home</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" id="gift" name="buyingpurpose" value="Gift" class="rad-input">
            													<div class="rad-design"></div>
                													<div class="rad-text">Gift</div>
                												</label>
            												</div>
            											</div>
            											<div class="col-md-3">
            												<div class="form-group">
            													<label for="eventInput16">Construction Status* : </label><br> &nbsp;&nbsp;
            													<label class="rad-label">
            													<input type="radio" id="under" name="construction" value="Under Construction(>1yr.)" class="rad-input">
            														<div class="rad-design"></div>
                													<div class="rad-text">Under Construction(>1yr.)</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" name="construction" id="near" value="Near Completion(<1yr.)" class="rad-input">
            														<div class="rad-design"></div>
                													<div class="rad-text">Near Completion(<1yr.)</div>
                												</label>
            													<label class="rad-label">
            													<input type="radio" name="construction" id="ready" value="Ready Possession" class="rad-input">
            														<div class="rad-design"></div>
                													<div class="rad-text">Ready Possession</div>
                												</label>
            												</div>
            											</div>
            										</div>
            										<?php }?>
            
            										<h3><span style="background:black;color:white">Source Of Visit : Telecaller&nbsp;</span></h3><br>
            										    <div class="row">
                          								    <div class="col-md-6">
            											        Name : <input type="text" class="form-control" id="srcname" name="telename" value="<?= $telename ?>"><br>
                          								    </div>
            	                                        </div>
            									</div><br>
            								</div>
            							</div>
    								    
    								    <div class="form-actions text-center">
    										<button type="button" class="btn btn-warning mr-1">
    											<i class="ft-x"></i> Cancel
    										</button>
    										<button type="submit" name="addres" class="btn btn-primary">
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
            
    <script>
        function changedinterest(type){
            if(type == 'Call Back'){
                document.getElementById('fdate').style.display="block";
                document.getElementById('leadform').style.display="none";
            }else if(type == 'Lead'){
                document.getElementById('leadform').style.display="block";
                document.getElementById('fdate').style.display="none";
            }
            else{
                document.getElementById('fdate').style.display="none";
                document.getElementById('leadform').style.display="none";
            }
        };
	</script>
		
  <!-- for  mobile validation    -->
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->

  </body>
</html>