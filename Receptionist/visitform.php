<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $uid=$_GET['id'] ?? '';
    $query0="SELECT * FROM `Customer_Details` where id='$uid'";
	$result0=mysqli_query($con,$query0)or die(mysqli_error());
	while($row0=mysqli_fetch_array($result0))
	{ $mobile=$row0['mobile']; }
	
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
    <title>Reception</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
    <link href="../app-assets/css/select2.min.css" rel="stylesheet"/>
   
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
      background:linear-gradient(to right bottom, hsl(58deg 100% 78%), hsl(45deg 65% 46%));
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
    @media only screen and (max-width:767px){
       .rad-label2 {
            display: ruby!important;
       }
    }
</style>
   
  </head>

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
						<h6 class="card-subtitle line-on-side text-muted text-center pt-2" style="font-size: 1.5rem!important;margin:auto;font-weight:bold"><p>CUSTOMER INFORMATION FORM</p></h6>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							   <div style="text-align:center"> <img src="<?= $project_image ?>" height="64px"></div>
							    <br>
							    <span id="mobilespan" style="text-align:center;font-weight:bold;display:block;padding-top:2%"> Mobile Number* :
                                    <input type="text" name="phonenumber" id="phonenumber"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" maxlength="10" style="width:40%;display:inline-block" onkeyup="getvisit()" value="<?php echo $mobile ?>">
                                </span>
							    <div style="text-align:center;display:none" id="loading">
							        <img src="../app-assets/images/loading1.gif" style="width: 90px;margin-top: 20px;">
							    </div>
							    <div style="text-align:center;font-weight:bold;display:none;margin-top:20px" id="mobile">
							        <label class="rad-label2">
                  	                <input type="radio" name="visitdetaill" id="newradio" value="new" onchange="getvisitdetail3()" class="rad-input">
                  	                    <div class="rad-design"></div>
                  	                    <div class="rad-text">New Visit</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="radio" id="revisitradio" name="visitdetaill" value="revisit" onchange="getvisitdetail3()" class="rad-input">
                                        <div class="rad-design"></div>
                  	                    <div class="rad-text">Re-Visit</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <input type="radio" id="cpradio" name="visitdetaill" value="cpvisit" onchange="getvisitdetail3()" class="rad-input">
                                        <div class="rad-design"></div>
                  	                    <div class="rad-text">CP-Visit</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  	                <input type="radio" id="teleradio" name="visitdetaill" value="televisit" onchange="getvisitdetail3()" class="rad-input">
                                        <div class="rad-design"></div>
                  	                    <div class="rad-text">Tele-Visit</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                  	             </label>
             	                </div>
             	                
                                <script>
                                    function getvisitdetail3(){
                                        var ele = document.getElementsByName('visitdetaill');
                                        for(i = 0; i < ele.length; i++) {
                                        if(ele[i].checked == true){
                                        document.getElementById("visittype").value = ele[i].value;
                                    }}
	                            };
                                </script>
			 				<form class="form" id="form" action="visitform_back.php" method="post" style="display:none">
			 				<div class="row">
			 				    <input type="hidden" id="custid" name="custid">
                			    <input type="hidden" id="visittype" name="visittype">
                			<!--<div class="col-md-5 col-sm-6 col-12 float-sm-left text-center text-sm-right">-->
                			<!--    <fieldset class="form-group position-relative has-icon-left">-->
                			<!--        Date of Visit*: <input type="date" class="form-control" id="date" name="date" value="" required style="display:inline-block;padding:5px;width:70%">-->
             			   <!--     </fieldset>-->
             			   <!-- </div>-->
             			    <div class="col-md-4 mt-2">
								<div class="form-group row">
								    <div class="col-md-4 col-4">
									    <label for="date">Date of Visit*</label>
									</div>
									<div class="col-md-8 col-8">
									    <input type="date" id="date" class="form-control" name="date" required>
									</div>
								</div>
							</div>
             			    <div class="col-md-5 col-sm-6 col-12 float-sm-left text-center text-sm-right">
             			     
                		        <fieldset class="form-group position-relative has-icon-left" style="font-size: 24px;">
                		            <span style="border:1px solid #9f9f9f; padding:2px 10px; border-radius:4px;background: #9f9f9f;color: white;">Visit Count : <span id="visitcount"></span></span>
             			        </fieldset>
             			    </div></div><br>
						  <h3><span style="background:black;color:white">Customer Details : &nbsp;</span></h3><br>
						    
								<div class="card-text"><p></p></div>
								
									<div class="form-body">
										<div class="row">
											
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">First Name*</label>
													<input type="text" id="fullname" class="form-control" placeholder="First Name" name="fullname" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">Last Name*</label>
													<input type="text" id="lastname" class="form-control" placeholder="Last Name" name="lastname" required>
													<input type="hidden" id="mainid" name="mainid">
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number*</label>
													<input type="text" id="mobile12" maxlength="10" minlength="10" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" placeholder="Mobile Number" name="mobile" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="Email ID" name="email">
												</div>
											</div>	
											
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Location</label>
													<select class="form-control" id="resaddress" name="resaddress">
												    <option value=""></option>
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
    												<option value="churchgate">Churchgate</option>
    											
													</select>
												</div>
											</div>
											
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput7">PIN Code</label>
													<input type="text" maxlength="6" minlength="6" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" id="respin" name="respin"  placeholder="Pincode" style="display:inline-block;padding:7px;">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Age</label>
													<select class="form-control" id="resage" name="age">
													    <option value=""></option>
												        <option value="Under 25">Under 25</option>
                                                        <option value="25-50">25-50</option>
                                                        <option value="50-70">50-70</option>
                                                        <option value="70 and Over">70 and Over</option>
													</select>
												</div>
											</div>
										</div>	
										
										<h3><span style="background:black;color:white">Customer Requirements :&nbsp;</span></h3><br>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput14">Budget</label>	
														<label class="rad-label">
													    <input type="radio" id="25-30lakh" name="budget" value="25-30 Lakh" class="rad-input"> 
													    <div class="rad-design"></div>
    													<div class="rad-text">25-30 Lakh</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="budget" id="30-35lakh" value="30-35 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">30-35 Lakh</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="budget" id="35-40lakh" value="35-40 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">35-40 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="40-45lakh" value="40-45 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">35-40 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" id="45-50lakh" name="budget" value="45-50 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">45-50 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="50-55lakh" value="50-55 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">50-55 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="55-60lakh" value="55-60 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">55-60 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="60-65lakh" value="60-65 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">60-65 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id=">65lakh" value=">65 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">>65 Lakh</div>
    												</label>
												</div>
											</div>
											
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput13">Configuration</label>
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
													<input type="checkbox" name="configuration[]" id="3bhk" value="3BHK" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">3 BHK</div>
    												</label>
												</div>
											</div>
										    
											<input type="hidden" id="status" name="status11">
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput17">Purpose Of Buying</label>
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
													<label for="eventInput16">Construction Status</label>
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
										
										<h3><span style="background:black;color:white">Source Of Visit</span></h3>
										<div class="row">
										    
										    <div class="col-md-3">
										        <label class="rad-label">
											        <input type="radio" name="visit" id="channel" value="Channel Partner" onchange="sourcecheck3();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Channel Partner</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" name="visit" id="website" value="Website" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Website</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required name="visit" id="newspaper" value="Newspaper Ad" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Newspaper Ad</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="hoarding" name="visit" value="Hoarding" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Hoarding</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="radio" name="visit" value="Telecaller" onchange="sourcecheck4();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Telecaller</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="sms" name="visit" value="Email/SMS" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Email/SMS</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="exhibition" name="visit" value="Exhibition" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Exhibition</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required name="visit" id="referral" value="Referral" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Referral</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="pasing" name="visit" value="Passing By" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Passing By</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required name="visit" id="property" value="Property Search Portal" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Property Search Portal</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="social" name="visit" value="Social Media" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Social Media (Facebook,Google,etc.)</div>
    											</label>
             								</div>
											<div class="col-md-3 optionhide">
											    <label class="rad-label">
											        <input type="radio" required id="social" name="visit" value="Telephonic" onchange="sourcecheck();" class="rad-input">
											        <div class="rad-design"></div>
    												<div class="rad-text">Call Center</div>
    											</label>
             								</div>
             						        <input type="hidden" name="project_id" id="project_id" value="<?php echo $sessionprojectid ?>">
                                            
											<input type="text" class="form-control" id="srcdesc" name="srcdesc" style="display:none;margin-top:5px;margin-bottom:10px"></div><br>
              								<div class="row">
											<div class="col-md-6" id="namemobile" style="display:none;">
											    Name : <select class="select2-tags form-control" name="cpid" id="cpid" onchange="getcpdetail(this.value)">
											        <option value=""> </option>
											        <?php 
											        $query="select * from CP_Details where status='1'";
											        $result=mysqli_query($con,$query);
                                                    while($row1=mysqli_fetch_array($result))
                                                        {
                                                            $CPid=$row1['id'];
                                                            $CPname=$row1['name'];
                                                            $CPcompany=$row1['company'];
                                                            
                                                            echo '<option value="'.$CPid.'">'.$CPname.' - ('.$CPcompany.')</option>';
                                                        }
                                                    ?>
                                                    </select>
                                                    &nbsp;<br>
											    <input type="hidden" id="srcname" name="srcname">
											    <input type="hidden"  id="srcemail" name="srcemail">
											    <input type="hidden" id="srcid" name="srcid">
											    
              								    Mobile No. : <input type="text" class="form-control" maxlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" id="srcphone" name="srcphone">
              								    </div>
             							 	    <div class="col-md-6" id="companyrera" style="display:none;">
             							 	        Company Name : <input type="text" class="form-control" id="srccompany" name="srccompany"><br>
              								        RERA No. : <input type="text" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" id="rera" name="rera">
              								    </div>
              								    <div class="col-md-6" id="telename" style="display:none;">
											        Name : <select class="select2-tags form-control" name="teleid" id="teleid">
											            <option value=""> </option>
    											        <?php 
    											            $query="select * from Staff where status!='0' and role_id='8'";
    											            $result=mysqli_query($con,$query);
                                                            while($row1=mysqli_fetch_array($result))
                                                                {
                                                                $teleid=$row1['staff_id'];
                                                                $telename=$row1['fullname'];
                                                                echo '<option value="'.$teleid.'">'.$telename.'</option>';
                                                                }
                                                        ?>
                                                    </select>
                                                    &nbsp;<br>
              								    </div>
              								    </div><br>
              								    
											</div>
											  
										    <div class="row"></div>
											<div class="form-actions text-center">
        										<button type="button" class="btn btn-warning mr-1">
        											<i class="ft-x"></i> Cancel
        										</button>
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
				
		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        var selectedCP = $('#cpid').val();
        if (selectedCP !== '') {
            getcpdetail(selectedCP);
        }
    });
    function getcpdetail(id){
        $.ajax({
            type:"POST",
            url:"Getcpdetail.php",
            data:{id:id},
            success:function(data){
                var response = $.parseJSON(data);
				console.log(response);
				$('#srcid').val(response.Sourcing_ID);
				$('#srcemail').val(response.email);
				$('#srcname').val(response.name);
				$('#srccompany').val(response.company);
				$('#srcphone').val(response.mobile);
				$('#rera').val(response.rera);
            }
        })
    };
    
	function getvisit(){
        var num = document.getElementById('phonenumber').value;
        var pid = "<?php echo $sessionprojectid ?>";
        if(num.length == '5' || num.length == '10'){
            document.getElementById('loading').style.display="block";
            	$.ajax({
			type: "POST",
			url: "getvisitdetails.php",
			data:{num:num,pid:pid},
			success:function (data)
			{
			   document.getElementById('loading').style.display="none";
			   if(data == '[]'){
			        $.ajax({
        			type: "POST",
        			url: "getanyvisitdetail.php",
        			data:{num:num},
        			success:function (nextdata)
        			{
			    if(nextdata == '[]'){
			            $('#fullname').val('');
			        	$('#lastname').val('');
			        	//$('#mobile12').val('');
			        	$('#email').val('');
			        	$('#resaddress').val('');
			        	$('#age').val('');
			        	$('#respin').val('');
			    }else{
			        var responses = $.parseJSON(nextdata);
				    console.log(responses);
			        	$('#fullname').val(responses.fname);
				        $('#lastname').val(responses.lname);
			        	$('#mobile12').val(responses.mobile);
			        	$('#email').val(responses.email);
			        	$('#resaddress').val(responses.resaddress);
			        	$('#respin').val(responses.respin);
			        }
			    }});
			    document.getElementById("form").style.display = "inline-block";
			    
			    document.getElementById("mobile").style.display = "block";
			    $("input[name=visitdetaill][value='new']").prop("checked",true);
			    $("input[name=visitdetaill][value='new']").removeAttr("disabled");
			    $("input[name=visitdetaill][value='revisit']").attr("disabled", true);
				$("input[name=visitdetaill][value='cpvisit']").attr("disabled", true);
				$("input[name=visitdetaill][value='televisit']").attr("disabled", true);
			    $('#id').val('');
				
				$("input[name=configuration]").prop("checked",false);
				$("input[name=budget]").prop("checked",false);
				$("input[name=construction]").prop("checked",false);
				$("input[name=buyingpurpose]").prop("checked",false);
				$("input[name=visit]").prop("checked",false);
				$('#srcname').val('');
				$('#srcemail').val('');
				$('#srccompany').val('');
				$('#srcphone').val('');
				$('#srcid').val('');
				$('#rera').val('');
				$('#mobile12').val(num);
				$('#select2-cpid-container').html('');
				document.getElementById('visitcount').innerHTML = '0';
				getvisitdetail3();
				sourcecheck();
			   }
			   else{
			       $.ajax({
    			type: "POST",
    			url: "visitorcount.php",
    			data:{num:num,pid:pid},
    			success:function (dataa)
    			{
    			    var responses = $.parseJSON(dataa);
    				console.log(responses);
    				document.getElementById('visitcount').innerHTML = responses[0];
    				//$('#visitcount').html(responses.count(id));
    			}});
			       
				var response = $.parseJSON(data);
				console.log(response);
				document.getElementById("form").style.display = "inline-block";
				document.getElementById("mobile").style.display = "block";
				if(response.customervisit == 'new' || response.customervisit == 'revisit'){
				    $("input[name=visitdetaill][value='revisit']").prop("checked",true);
				     $("input[name=visitdetaill][value='revisit']").removeAttr("disabled");
				    $("input[name=visitdetaill][value='cpvisit']").attr("disabled", true);
				    $("input[name=visitdetaill][value='new']").attr("disabled", true);
				    $("input[name=visitdetaill][value='televisit']").attr("disabled", true);
				}else if(response.customervisit == 'cpvisit'){
				    $("input[name=visitdetaill][value='cpvisit']").prop("checked",true);
				     $("input[name=visitdetaill][value='cpvisit']").removeAttr("disabled");
				    $("input[name=visitdetaill][value='revisit']").attr("disabled", true);
				    $("input[name=visitdetaill][value='new']").attr("disabled", true);
				    $("input[name=visitdetaill][value='televisit']").attr("disabled", true);
				}else if(response.customervisit == 'televisit'){
				    $("input[name=visitdetaill][value='televisit']").prop("checked",true);
				     $("input[name=visitdetaill][value='televisit']").removeAttr("disabled");
				    $("input[name=visitdetaill][value='revisit']").attr("disabled", true);
				    $("input[name=visitdetaill][value='new']").attr("disabled", true);
				    $("input[name=visitdetaill][value='cpvisit']").attr("disabled", true);
				}
				//document.getElementById("revisitradio").value = "cpvisit";
				$('#custid').val(response.id);
				$('#fullname').val(response.fname);
				$('#lastname').val(response.lname);
				$('#mobile12').val(response.mobile);
				$('#email').val(response.email);
				$('#resaddress').val(response.resaddress);
				$('#resage').val(response.age);
				$('#respin').val(response.respin);
				$('#reslocal').val(response.email);
				
				var configurValues = response.configur.split(',');
                    for (var i = 0; i < configurValues.length; i++) {
                        $("input[name='configuration[]'][value='" + configurValues[i].trim() + "']").prop("checked", true);
                    }
				
		  //  	$("input[name=configuration][value='"+response.configur+"']").prop("checked",true);
				$("input[name=budget][value='"+response.budget+"']").prop("checked",true);
				$("input[name=construction][value='"+response.construct+"']").prop("checked",true);
				$("input[name=buyingpurpose][value='"+response.buyingpurpose+"']").prop("checked",true);
				$("input[name=visit][value='"+response.visit+"']").prop("checked",true);
				$('#cpid option[value="' + response.cpid + '"]').prop('selected', true);
				$('#teleid option[value="' + response.teleid + '"]').prop('selected', true);
				$('#srcemail').val(response.visitemail);
				$('#srcid').val(response.sourceid);
				$('#srcname').val(response.visitname);
				$('#srccompany').val(response.visitcompany);
				$('#srcphone').val(response.visitmobile);
				$('#rera').val(response.visitrera);
				$('#status').val(response.status);
				$('#select2-cpid-container').html(response.visitname);
				$('#select2-teleid-container').html(response.visitname);
				getvisitdetail3()
				if(response.visit == "Channel Partner"){
				sourcecheck3();
				}
				if(response.visit == "Telecaller"){
				sourcecheck4();
				}
				
				if(response.visit == "Website" || response.visit == "Newspaper Ad" || response.visit == "Hoarding" || response.visit == "Telephonic" || response.visit == "Referral" || response.visit == "Radio" || response.visit == "Exhibition" || response.visit == "Email/SMS" || response.visit == "Property Search Portal" || response.visit == "Channel Partner"|| response.visit == "Social Media"){
				//sourcecheck();
				}
			}
		}
        });	
        }
        else{
            document.getElementById("form").style.display = "none"
            document.getElementById("mobile").style.display = "none"
        }
        
    }
    
    var date = new Date();
    var currentDate = date.toISOString().substring(0,10);
    document.getElementById('date').value = currentDate;
    
    function sourcecheck(){
        document.getElementById("namemobile").style.display = "none";
            document.getElementById("companyrera").style.display = "none";
            document.getElementById("srcdesc").style.display = "none";
            document.getElementById("srcdesc").value="";
            document.getElementById("srcname").value="";
            document.getElementById("srcphone").value="";
            document.getElementById("srccompany").value="";
            document.getElementById("rera").value="";
            document.getElementById("telename").style.display = "none";
    };
    
    function sourcecheck3(){
         document.getElementById("namemobile").style.display = "inline-block";
            document.getElementById("companyrera").style.display = "inline-block";
            document.getElementById("srcdesc").style.display = "none";
            document.getElementById("srcdesc").value="";
            document.getElementById("telename").style.display = "none";
    }
    
    function sourcecheck4(){
        document.getElementById("telename").style.display = "inline-block";
        document.getElementById("namemobile").style.display = "none";
        document.getElementById("companyrera").style.display = "none";
    }
</script>

	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/select2.full.min.js"></script>
    <script src="../app-assets/js/form-select2.min.js"></script>
<!--<script src="../app-assets/vendors/js/forms/select/select2.full.min.js"></script>-->
<!--<script src="../app-assets/js/scripts/forms/select/form-select2.min.js"></script>-->
    <!-- END: Page JS-->
    
  </body>
</html>