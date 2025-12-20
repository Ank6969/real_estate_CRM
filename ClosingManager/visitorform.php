<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
    $id = $_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    $update = $_POST['update'] ?? '';
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        { $mainid4=$row1['staff_id']; }
    $logo="SELECT * FROM `logo`";
        $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        { $logoimage=$logorow['image']; }
        
    $sql="SELECT * FROM `clos_visit` WHERE vid='$update'";
        $sqlres=mysqli_query($con,$sql);
        while($sqlrow=mysqli_fetch_array($sqlres))
        {
            $visitdate=$sqlrow['visitdate'];
            $fname=$sqlrow['fname'];
            $lname=$sqlrow['lname'];
            $mobile=$sqlrow['mobile'];
            $email=$sqlrow['email'];
            $location=$sqlrow['location'];
            $pincode=$sqlrow['pincode'];
            $budget=$sqlrow['budget'];
            $config=$sqlrow['config'];
            $purpose=$sqlrow['purpose'];
            $construction=$sqlrow['construction'];
        }
    ?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Visitor Form</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <!--<link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">-->
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <!-- END: Page CSS-->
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
          background: linear-gradient(to right bottom, hsl(0deg 0% 100% / 66%), hsl(352deg 100% 49%));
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
        .select2-container--default .select2-selection--single{
            border-radius: 17px;
        }
    </style>
  
    </head>
    <!-- END: Head-->
    
    <body onload="getvisit(<?= $update ?>)" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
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
						<h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2" style="font-size:1.5rem!important;margin:auto;font-weight:bold"><p>CUSTOMER INFORMATION FORM</p></h6>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							    
							    <div class="form-body" style="margin-bottom:30px;">
								    <div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<span style="font-weight:bold;">Mobile Number* :</span>
                                                <input type="text" name="phonenumber" id="phonenumber" value="<?= $mobile ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" maxlength="10" onkeyup="getvisit()">
											</div>
										</div>
								    </div>
								    <h5 id="error" style="color:red;font-weight:bold;display:none;text-align:center">CUSTOMER ALREADY EXIST</h5>
								</div>
								
			 				<form class="form" id="form" action="visitorformDB.php" method="post" style="display:none">
			 				    <div class="row">
							            <input type="hidden" name="proid" value="<?= $sessionprojectid ?>">
										<input type="hidden" name="closid" value="<?= $mainid4 ?>">
										<input type="hidden" name="update" value="<?= $update ?>">
                			        <div class="col-md-6 col-sm-6 col-12 float-sm-left text-center text-sm-left">
                			            <span style="font-weight:bold;">Date of Visit*: </span>
                			            <input type="date" class="form-control" id="date" name="vdate" value="<?= $visitdate ?>" required style="display:inline-block;padding:5px;width:70%">
							        </div>
             			        </div><br>
						        <h3><span style="background:black;color:white">Customer Details : &nbsp;</span></h3><br>
								<div class="card-text"><p></p></div>
								
									<div class="form-body">
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">First Name*</label>
													<input type="text" id="fullname" class="form-control" placeholder="name" name="fname" value="<?= $fname ?>" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">Last Name*</label>
													<input type="text" id="lastname" class="form-control" placeholder="last name" name="lname" value="<?= $lname ?>" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number*</label>
													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile" minlength="10" maxlength="10" onkeypress='validate(event)' value="<?= $mobile ?>" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="email" name="email" value="<?= $email ?>">
													<div id="emailStatus"></div>
												</div>
											</div>
											
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Location</label>
													<select class="select2-placeholder-multiple form-control" name="location">
        												<option value="virar" <?php if($location == 'virar'){ echo 'selected'; } ?>>Virar</option>
        												<option value="nallasopara" <?php if($location == 'nallasopara'){ echo 'selected'; } ?>>Nallasopara</option>
        												<option value="vasai" <?php if($location == 'vasai'){ echo 'selected'; } ?>>Vasai</option>
        												<option value="naigaon" <?php if($location == 'naigaon'){ echo 'selected'; } ?>>Naigaon</option>
        												<option value="bhayander" <?php if($location == 'bhayander'){ echo 'selected'; } ?>>Bhayander</option>
        												<option value="borivali" <?php if($location == 'borivali'){ echo 'selected'; } ?>>Borivali</option>
        												<option value="kandivali" <?php if($location == 'kandivali'){ echo 'selected'; } ?>>Kandivali</option>
        												<option value="malad" <?php if($location == 'malad'){ echo 'selected'; } ?>>Malad</option>
        												<option value="goregaon" <?php if($location == 'goregaon'){ echo 'selected'; } ?>>Goregaon</option>
        												<option value="ram mandir" <?php if($location == 'ram mandir'){ echo 'selected'; } ?>>Ram Mandir</option>
        												<option value="jogeshwari" <?php if($location == 'jogeshwari'){ echo 'selected'; } ?>>Jogeshwari</option>
        												<option value="andheri" <?php if($location == 'andheri'){ echo 'selected'; } ?>>Andheri</option>
        												<option value="ville parle" <?php if($location == 'ville parle'){ echo 'selected'; } ?>>Ville Parle</option>
        												<option value="santacruz" <?php if($location == 'santacruz'){ echo 'selected'; } ?>>Santacruz</option>
        												<option value="khar road" <?php if($location == 'khar road'){ echo 'selected'; } ?>>Khar Road</option>
        												<option value="bandra" <?php if($location == 'bandra'){ echo 'selected'; } ?>>Bandra</option>
        												<option value="mahim" <?php if($location == 'mahim'){ echo 'selected'; } ?>>Mahim</option>
        												<option value="matunga road" <?php if($location == 'matunga road'){ echo 'selected'; } ?>>Matunga Road</option>
        												<option value="dadar" <?php if($location == 'dadar'){ echo 'selected'; } ?>>Dadar</option>
        												<option value="prabhadevi" <?php if($location == 'prabhadevi'){ echo 'selected'; } ?>>Prabhadevi</option>
        												<option value="lower parel" <?php if($location == 'lower parel'){ echo 'selected'; } ?>>Lower Parel</option>
        												<option value="mahalxmi" <?php if($location == 'mahalxmi'){ echo 'selected'; } ?>>Mahalxmi</option>
        												<option value="mumbai central" <?php if($location == 'mumbai central'){ echo 'selected'; } ?>>Mumbai Central</option>
        												<option value="grant road" <?php if($location == 'grant road'){ echo 'selected'; } ?>>Grant Road</option>
        												<option value="charni road" <?php if($location == 'charni road'){ echo 'selected'; } ?>>Charni Road</option>
        												<option value="marine lines" <?php if($location == 'marine lines'){ echo 'selected'; } ?>>Marine Lines</option>
        												<option value="churchgate" <?php if($location == 'churchgate'){ echo 'selected'; } ?>>Churchgate</option>
													</select>
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput7">PIN Code</label>
													<input type="text" placeholder="PIN Code" minlength="6" maxlength="6" onkeypress='validate(event)' class="form-control" name="pincode" value="<?= $pincode ?>" style="display:inline-block;padding:7px;">
												</div>
											</div>
										</div>
										<h3><span style="background:black;color:white">Customer Requirements :&nbsp;</span></h3><br>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput14">Budget </label><br> &nbsp;&nbsp;	
														<label class="rad-label">
													    <input type="radio" id="25-30lakh" name="budget" value="25-30 Lakh" class="rad-input" <?php if($budget == '25-30 Lakh'){ echo 'checked'; } ?>>
													    <div class="rad-design"></div>
    													<div class="rad-text">25-30 Lakh</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="budget" id="30-35lakh" value="30-35 Lakh" class="rad-input" <?php if($budget == '30-35 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">30-35 Lakh</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="budget" id="35-40lakh" value="35-40 Lakh" class="rad-input" <?php if($budget == '35-40 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">35-40 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="40-45lakh" value="40-45 Lakh" class="rad-input" <?php if($budget == '40-45 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">35-40 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" id="45-50lakh" name="budget" value="45-50 Lakh" class="rad-input" <?php if($budget == '45-50 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">45-50 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="50-55lakh" value="50-55 Lakh" class="rad-input" <?php if($budget == '50-55 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">50-55 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="55-60lakh" value="55-60 Lakh" class="rad-input" <?php if($budget == '55-60 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">55-60 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="60-65lakh" value="60-65 Lakh" class="rad-input" <?php if($budget == '60-65 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">60-65 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id=">65lakh" value=">65 Lakh" class="rad-input" <?php if($budget == '>65 Lakh'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">>65 Lakh</div>
    												</label>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput13">Configuration</label><br> &nbsp;&nbsp;
													<label class="rad-label">
													<input type="radio" name="config" id="1bhk" value="1BHK" class="rad-input" <?php if($config == '1BHK'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">1 BHK</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="config" id="1.5bhk" value="1.5BHK" class="rad-input" <?php if($config == '1.5BHK'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">1.5 BHK</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="config" id="2bhk" value="2BHK" class="rad-input" <?php if($config == '2BHK'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">2 BHK</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="3bhk" name="config" value="3BHK" class="rad-input" <?php if($config == '3BHK'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">3 BHK</div>
    												</label>
												</div>
											</div>
											
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput17">Purpose Of Buying</label><br>&nbsp;&nbsp;
													<label class="rad-label">
													<input type="radio" name="purpose" id="personal" value="Personal Use" class="rad-input" <?php if($purpose == 'Personal Use'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">Personal Use</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="investment" name="purpose" value="Investment" class="rad-input" <?php if($purpose == 'Investment'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">Investment</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="second" name="purpose" value="Second Home" class="rad-input" <?php if($purpose == 'Second Home'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">Second Home</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="gift" name="purpose" value="Gift" class="rad-input" <?php if($purpose == 'Gift'){ echo 'checked'; } ?>>
													<div class="rad-design"></div>
    													<div class="rad-text">Gift</div>
    												</label>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput16">Construction Status</label><br> &nbsp;&nbsp;
													<label class="rad-label">
													<input type="radio" id="under" name="construction" value="Under Construction" class="rad-input" <?php if($construction == 'Under Construction'){ echo 'checked'; } ?>>
														<div class="rad-design"></div>
    													<div class="rad-text">Under Construction</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="construction" id="near" value="Near Completion" class="rad-input" <?php if($construction == 'Near Completion'){ echo 'checked'; } ?>>
														<div class="rad-design"></div>
    													<div class="rad-text">Near Completion</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="construction" id="ready" value="Ready Possession" class="rad-input" <?php if($construction == 'Ready Possession'){ echo 'checked'; } ?>>
														<div class="rad-design"></div>
    													<div class="rad-text">Ready Possession</div>
    												</label>
												</div>
											</div>
										</div>
										<div class="form-actions text-center">
    										<button type="submit" class="btn btn-primary">
    											<i class="fa fa-check-square-o"></i> Save
    										</button>
    									</div>
									</div>
								</div>
							</div>
							
							</form>	
							</div>
							</div>
						</div>
					</div>
				</div>
		
	<script>
    function getvisit(){
        var project = <?= $sessionprojectid ?>;
        var num = document.getElementById('phonenumber').value;
        if(num.length == '10'){
            	$.ajax({
			type: "POST",
			url: "../ChannelPartner/getdata.php",
			data:{num:num,project:project},
			success:function (data)
			{
			if(data == '[]'){
			 document.getElementById('form').style.display="block";
			 document.getElementById("mobile").value = num;
			}else{
			    var response = $.parseJSON(data);
				console.log(response);
			    Date.prototype.addDays = function(days) {
                var date = new Date(this.valueOf());
                date.setDate(date.getDate() + days);
                return date;
                    }
                    var date = new Date(response.visit_date);
                    var updatedate = date.addDays(30);
                    var cdate = new Date();
                    if(cdate >= updatedate){
                        document.getElementById('form').style.display="block";
                        document.getElementById('error').style.display="none";
                    }else{
			        document.getElementById('form').style.display="none";
			        document.getElementById('error').style.display="block";
                    }
			    }
			}
            });
            }
            document.getElementById('form').style.display="none";
            document.getElementById('error').style.display="none";
        }
		</script>
    <!--  for  mobile   validation    -->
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
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    
  </body>
</html>