<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php"); 
    
    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
        
        $query="SELECT * FROM `Staff` WHERE username='$id'";
            $result=mysqli_query($con,$query);
            while($row1=mysqli_fetch_array($result))
            { $staff_id=$row1['staff_id']; }
            
        $logo="SELECT * FROM `logo`";
            $logores=mysqli_query($con,$logo);
            while($logorow=mysqli_fetch_array($logores))
            { $logoimage=$logorow['image']; }
        
    $currentdate = date('Y-m-d'); 
    	
    $query2="SELECT count(id) FROM Customer_Details A inner join Staff B on A.closingid=B.staff_id where A.status='1' and A.followdate <='$currentdate' and A.followtake='' and A.bookingstatus='Booklater' and A.projectid='$sessionprojectid' and A.closingid='$staff_id'";
    $result2=mysqli_query($con,$query2);
    while($row2=mysqli_fetch_array($result2))
    	{ $todayfollow=$row2['count(id)']; }
    	
    $query3="SELECT count(id) FROM Customer_Details A inner join Staff B on A.closingid=B.staff_id where A.status='1' and A.followdate !='' and A.bookingstatus='Booklater' and A.projectid='$sessionprojectid' and A.closingid='$staff_id'";
    $result3=mysqli_query($con,$query3);
    while($row3=mysqli_fetch_array($result3))
    	{ $followupvisit=$row3['count(id)']; }
    	
    $query4="SELECT count(id) FROM `Customer_Details` where interested='interested' and status='1' and projectid='$sessionprojectid' and closingid='$staff_id'";
    $result4=mysqli_query($con,$query4);
    while($row4=mysqli_fetch_array($result4))
    	{ $interestedvisitor=$row4['count(id)']; }
    	
    $query5="SELECT count(id) FROM `Customer_Details` where interested='Not Interested' and status='1' and projectid='$sessionprojectid' and closingid='$staff_id'";
    $result5=mysqli_query($con,$query5);
    while($row5=mysqli_fetch_array($result5))
    	{ $notinterested=$row5['count(id)']; }
    	
    	$query6="SELECT count(booking_id) FROM `Booking` WHERE close_id='$staff_id' AND project_id='$sessionprojectid' and status='1'";
    $result6=mysqli_query($con,$query6);
    while($row6=mysqli_fetch_array($result6))
    	{ $bookinglist=$row6['count(booking_id)']; }
    ?>

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Closing Manager Dashboard</title>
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
    
    <style>
        .dt-buttons {
            padding-left:16px;
        }
        .dataTables_wrapper {
            padding:10px;
        }
        @media (min-width: 576px){
        .modal-dialog {
                max-width: 900px;
            }
        }
        .abcd{
        color: #2b335e;
        font-weight: 700;
        }
        .mt-4{
        margin-top: 1rem!important;
        }
        .dfgh{
            margin-bottom: 0.5rem;
            padding: 5px;
        }
    .modal-title {
        text-align: center;
        margin: 0 370px;
    }
    .modal-content {
        background: linear-gradient(to bottom, #f8f9fa, #dee2e6); /* Gradient colors */
        border-radius: 0;
    }
    .modal-body {
        max-height: 80vh; /* Limit height of modal body */
        overflow-y: auto; /* Enable vertical scroll if needed */
    }
    .modal-dialog.modal-xl {
        max-width: 90%; /* Adjust width of extra large modal */
        margin: 1.75rem auto; /* Center modal on the screen */
    }
    /* Adjust table styles for better visibility */
    .table {
        margin-bottom: 0; /* Remove bottom margin */
    }
    .table thead th {
        background-color: #b9a11f; /* Header background color */
        border-color: #dee2e6; /* Header border color */
        color: #fff;
    }
    .table td, .table th {
        border: none; /* Remove cell borders */
        padding: 0.5rem 0.75rem; /* Adjust cell padding */
    }
    .table tbody tr:nth-of-type(even) {
        background-color: rgba(0, 0, 0, 0.05); 
    }
    .custom-select {
        width: 297%;
        margin-left: 30px;
        padding: 0.375rem 2.25rem 0.375rem 0.75rem;
        font-size: 1rem;
        line-height: 1.5;
        border-radius: 0.25rem;
        appearance: none;
      }
      .btn-primary {
        color: #fff;
        background-color: #b49b08;
        border-color: #b49b08;
    }
    .custom-date-input {
      width: 297%;
      margin-left: 30px;
    }
    textarea.form-control {
        width: 297%;
        height: auto;
        margin-left: 30px;
    }
    input[type=date].form-control{
      width: 297%;
      margin-left: 30px;
    }
    @media (max-width: 576px) {
    .modal-title {
        text-align: center;
        margin: 0 106px;
    }
      .modal-dialog.modal-lg {
        max-width: 100%; /* Adjust width of extra large modal for small screens */
        margin: 0;
      }
      .modal-header {
        padding: 10px; /* Adjust modal header padding for small screens */
      }
      .modal-title {
        font-size: 18px; /* Adjust modal title font size for small screens */
      }
      .table-responsive {
        overflow-x: auto; /* Add horizontal scroll for small screens */
      }
      .custom-select {
        width: 100%;
        margin-left: 0px;
      }
      textarea.form-control {
        width: 100%;
        height: auto;
        margin-left: 0px;
    }
    input[type=date].form-control{
      width: 100%;
      margin-left: 0px;
    }
    .table{
      font-size: 12px;
    }
    }
    </style>
  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
    <?php include('header.php'); ?>
    
    <script type="text/javascript">
    setInterval(function(){
       var xhttp = new XMLHttpRequest();
       xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response = this.responseText;
    				const myObj = JSON.parse(response);
    				var pendingallocatecount = myObj.pendingallocatecount;
    				for(i=0;i<pendingallocatecount;i++){
    				    var pendingid= myObj.pendingallocate[i].id;
    				    var srno= i+1;
    				    var name= myObj.pendingallocate[i].fname+' '+myObj.pendingallocate[i].lname;
    				    var mobile= myObj.pendingallocate[i].mobile;
    				    var visit= myObj.pendingallocate[i].visit;
    				    var cmid=myObj.pendingallocate[i].closingid;
    				      var str = ((document.getElementById('pending'+pendingid)||{}).value)||"";
    				   if(str){ }
    				   else {
    				       if(cmid==''){
    				           $('#pendingdetails').prepend('<tr role=\"row\" class=\"odd\"><td class=\"danger sorting_1\"><a data-toggle="modal" data-target="#inlineForm" onclick=\"update('+pendingid+')\">'+name+'</a></td><td>'+mobile+'</td><td>'+visit+'</td></tr>');
    				       }else{
    				           $('#pendingdetails').prepend('<tr role=\"row\" class=\"odd\"><td class=\"warning sorting_1\"><a data-toggle="modal" data-target="#inlineForm" onclick=\"update('+pendingid+')\">'+name+'</a></td><td>'+mobile+'</td><td>'+visit+'</td></tr>');
    				       }
    				        
    				        $("#createhidden").prepend('<input type=\"hidden\" id=\"pending'+pendingid+'\" value=\"'+pendingid+'\" >');
    				   }
    				}
    				
    				var allocatecount = myObj.allocatecount;
    				for(i=0;i<allocatecount;i++){
    				    var approveid= myObj.allocate[i].id;
    				    var srno= i+1;
    				    var name= myObj.allocate[i].fname+' '+myObj.allocate[i].lname;
    				    var mobile= myObj.allocate[i].mobile;
    				    var visit= myObj.allocate[i].visit;
    				    var cmid=myObj.allocate[i].closingid;
    				    var intr=myObj.allocate[i].interested;
    				    var book=myObj.allocate[i].bookingstatus;
    				    var str = ((document.getElementById('approve'+approveid)||{}).value)||"";
    				   if(str){ }
    				   else {
    				       if(intr=='Not Interested'){
    				           $('#attendeddetails').prepend('<tr role=\"row\" class=\"odd\"><td class=\"danger sorting_1\"><a data-toggle="modal" data-target="#inlineForm" onclick=\"update('+approveid+')\">'+name+'</a></td><td>'+mobile+'</td><td>'+visit+'</td></tr>');
    				       }else{
    				           if(book=='Booked' || book=='Booknow'){
                                    $('#attendeddetails').prepend('<tr role=\"row\" class=\"odd\"><td class=\"success sorting_1\"><a data-toggle="modal" data-target="#inlineForm" onclick=\"update('+approveid+')\">'+name+' <i class="fa fa-check-circle"></i></a></td><td>'+mobile+'</td><td>'+visit+'</td></tr>');
    				           }else if(book=='Booklater'){
    				               $('#attendeddetails').prepend('<tr role=\"row\" class=\"odd\"><td class=\"warning sorting_1\"><a data-toggle="modal" data-target="#inlineForm" onclick=\"update('+approveid+')\">'+name+'</a></td><td>'+mobile+'</td><td>'+visit+'</td></tr>');
    				           }
    				           else{
    				               $('#attendeddetails').prepend('<tr role=\"row\" class=\"odd\"><td class=\"success sorting_1\"><a data-toggle="modal" data-target="#inlineForm" onclick=\"update('+approveid+')\">'+name+'</a></td><td>'+mobile+'</td><td>'+visit+'</td></tr>');
    				           }
    				          }
    				        
    				        $("#createhidden").prepend('<input type=\"hidden\" id=\"approve'+approveid+'\" value=\"'+approveid+'\" >');
    				   }
    				}
            }
       };
       xhttp.open("GET", "getdata.php?pid=<?php echo $sessionprojectid ?>&cid=<?php echo $staff_id ?>", true);
       xhttp.send();
      },1000);
</script>
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
        <?php if($project_id!=''){  ?>
            <div class="row">
                
                <?php if($todayfollow!='0'){ ?>
                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <div class="card pull-up text-white box-shadow-0 bg-gradient-y-success">
                  <div class="card-content"><a href="Todayfollowupvisitor.php">
                    <div class="card-body" style="padding:6px; background-image:linear-gradient(to bottom,#a52020 0,#dd4e4e 100%); border-radius:10px;">
                      <div class="media d-flex">
                        <div class="media-body text-center">
                          <h5 class="text-white text-bold-500">Today's Pending Follow Up  <span class="badge badge-warning badge-pill font-weight-bold"><?php echo $todayfollow ?></span> </h5>
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
              <?php } ?>
              <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0 bg-gradient-y-success" style="background:#dde0e4ef">
                  <div class="card-content"><a href="followupvisitor.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                          <h3 class="text-dark text-bold-600" id="Tvisitcount"><?php echo $followupvisit ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class="text-dark text-bold-500">Follow Up Visitors</h5>
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0 bg-gradient-y-info" style="background:#f3f3e9">
                  <div class="card-content"><a href="interestedcustomer.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                          <h3 class="text-dark text-bold-600" id="Tvisitcount"><?php echo $interestedvisitor ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class="text-dark text-bold-500">Interested Visitors</h5>
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div> 
             <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0 bg-gradient-y-warning" style="background:#fff3e8">
                  <div class="card-content"><a href="notinterestedcustomer.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                          <h3 class="text-dark text-bold-600" id="Tvisitcount"><?php echo $notinterested ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class="text-dark text-bold-500">Not Interested Visitors</h5>
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
              <div class="col-xl-3 col-lg-6 col-md-6 col-12">
                <div class="card pull-up text-white box-shadow-0 bg-gradient-y-danger" style="background:#e0e8fd">
                  <div class="card-content"><a href="BookingList.php">
                    <div class="card-body">
                      <div class="media d-flex">
                        <div class="align-self-center">
                          <h3 class="text-dark text-bold-600" id="Tvisitcount"><?php echo $bookinglist ?></h3>
                        </div>
                        <div class="media-body text-right">
                          <h5 class="text-dark text-bold-500">Booking List</h5>
                        </div>
                      </div>
                    </div></a>
                  </div>
                </div>
              </div>
             
            </div>
            <div id="createhidden" style="display:none"></div>
            <div class="row">
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header" style="padding-left:20px">
                            <h4 class="card-title">Visitor Waiting in Queue</h4>
                        </div>
                        <div class="card-content">
                            <div class="table-responsive">
                                <table class="table table-xs table-bordered ">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Visited Through</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pendingdetails">
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Todays Attended Visitors</h4>
                        </div>
                        <div class="card-content">
                            <div class="table-responsive">
                                <table class="table table-xs table-bordered ">
                                   <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Mobile Number</th>
                                            <th>Visited Through</th>
                                        </tr>
                                    </thead>
                                    <tbody id="attendeddetails">
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
            
        </div>
      </div>
    </div>
  
  
      <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header" style="background:#b9a11f;">
                <h3 class="modal-title" style="margin-right: 0px;color: #fff;font-weight: 800;" id="exampleModalLabel">Visitor Details</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <h4 style="text-align: center;"><label id="projectname" style="text-decoration: underline;" class="abcd">
                  <?php
                  $result1 = mysqli_query($con, $sql);
                  while ($row2 = mysqli_fetch_array($result1)) {
                    $project_id = $row2['project_id'];
                    $project_name = $row2['project_name'];
                    if ($project_id == $sessionprojectid) {
                      echo $project_name;
                    }
                  }
                  ?></h4>
              <div class="text-center table-responsive-sm">
                <table class="table" style="border: 12px solid #8b8e92">
                  <thead>
                    <tr>
                      <th>Budget</th>
                      <th>Configuration</th>
                      <th>Purpose Of Buying</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td><label id="budgett" class="abcd"></label></td>
                      <td><label id="configg" class="abcd"></label></td>
                      <td><label id="purposee" class="abcd"></label></td>
                      <td><label id="statuss" class="abcd"></label></td>
                    </tr>
                  </tbody>
                </table>
              </div>
                
              <br>
              <div class="modal-body" style="margin-top: -28px">
                <div class="row justify-content-center">
                  <div class="col-md-6">
                    <div class="dfgh card">
                      <div class="row">
                        <div class="col-6 text-right" style="font-weight:bold">Full Name:</div>
                        <div class="col-6"><label id="fnamee" name="fnamee" class="abcd"></label> <label id="lnamee" class="abcd"></label></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="dfgh card">
                      <div class="row">
                        <div class="col-6 text-right" style="font-weight:bold">Age Group:</div>
                        <div class="col-6"><label id="agegrp" class="abcd"></label></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="dfgh card">
                      <div class="row">
                        <div class="col-6 text-right" style="font-weight:bold">Mobile Number:</div>
                        <div class="col-6"><label id="mobilee" class="abcd"></label></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="dfgh card">
                      <div class="row">
                        <div class="col-6 text-right" style="font-weight:bold">Email Address:</div>
                        <div class="col-6"><label id="emaill" class="abcd"></label></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="dfgh card">
                      <div class="row">
                        <div class="col-6 text-right" style="font-weight:bold">Location:</div>
                        <div class="col-6"><label id="resaddresss" class="abcd"></label></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="dfgh card">
                      <div class="row">
                        <div class="col-6 text-right" style="font-weight:bold;">Visit Type:</div>
                        <div class="col-6"><label id="cpnamee" class="abcd"></label></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-header" style="background:#6c757d;">
                <h4 class="modal-title" style="margin-right: 0px;color: #fff;font-weight: 800;" id="myModalLabel33">Intrested Form</h4>
              </div>
              <div class="row justify-content-center" style="margin-top: 15px;">
                <div class="form-check mx-3">
                  <input class="form-check-input" type="radio" name="colorRadio" value="1" id="radio1" onclick="showStuff();">
                  <label class="form-check-label" for="radio1"> Intrested </label>
                </div>
                <div class="form-check mx-3">
                  <input class="form-check-input" type="radio" name="colorRadio" value="2" id="radio2" onclick="Stuff();">
                  <label class="form-check-label" for="radio2"> Not Intrested </label>
                </div>
              </div>
              <div class="col-md-12 text-center" id="answer2" style="display:none;margin-top:20px">
                <fieldset> <p class="text-muted">Why Not Interested Kindly Wright a Shot Note.</p> </fieldset>
              </div>
              <input type="hidden" id="id3" name="id3" value="">
              <input type="hidden" id="cmid" name="cmid" value="<?= $staff_id ?>">
              <div class="row mt-4" id="bookstatus" style="display: none;">
                <div class="col-md-4">
                  <select class="custom-select" name='pref' id="pref" onchange="changedinterest(value)">
                    <option value="">How Much interested</option>
                    <option value="Hot">Hot</option>
                    <option value="Warm">Warm</option>
                    <option value="Cold">Cold</option>
                    <option value="Dead">Dead</option>
                  </select>
                </div>
              </div>
              <div class="row mt-4" id="desc1" style="display:none;">
                <div class="col-md-4">
                  <textarea name="desc" class="form-control" id="desc" placeholder="Enter upto 250 characters.." maxlength="500" rows="5"></textarea>
                </div>
              </div>
              <div class="col-md-12" id="bstatus" style="display:none; margin-top:20px">
                <fieldset class="form-group position-relative" style="text-align: center;">
                  <div class="d-inline-block custom-control custom-radio mr-1">
                    <input type="radio" class="custom-control-input" name="booking" value="Booknow" id="radio11" onclick="now();">
                    <label class="custom-control-label" for="radio11">Book Now</label>
                  </div>
                  <div class="d-inline-block custom-control custom-radio mr-1">
                    <input type="radio" class="custom-control-input" name="booking" value="Booklater" id="radio22" onclick="later();">
                    <label class="custom-control-label" for="radio22">Book Later</label>
                  </div>
                </fieldset>
              </div>
                
              <div class="row mt-4" id="followdate" style="display:none;">
                <div class="col-md-4">
                  <input type="date" class="form-control" placeholder="Select a date" name="fdate" id="fdate">
                </div>
              </div>
                
              <div class="modal-header" style="background:#6c757d;color: #fff;padding-top: 1px;padding-bottom: 1px;margin-top:10px;"></div>
              <div class="modal-footer">
                <button type="reset" class="btn btn-secondary" data-dismiss="modal" value="close">Close</button>
                <button type="button" name="submit" class="btn btn-primary" onclick="Updtethis()">Save</button>
              </div>
            
            </div>
          </div>
        </div>
        
    <script>
        function Updtethis(){
            var session = "<?= $sessionprojectid ?>";
            var staffid = "<?= $staff_id ?>";
            var $id = document.getElementById('id3').value;
            var interest = document.querySelector('input[name="colorRadio"]:checked').value;
            var booking = ((document.querySelector('input[name="booking"]:checked')||{}).value)||"";
            var pref=document.getElementById('pref').value;
            var desc=document.getElementById('desc').value;
            var fdate=document.getElementById('fdate').value;
            var cmid = document.getElementById('cmid').value;
            var fname = document.getElementById('fnamee').textContent;
            var lname = document.getElementById('lnamee').textContent;
                
                $.ajax({
                type: "POST",
                url: "updateintrest.php",
                data:{id:$id,interest:interest,booking:booking,pref:pref,desc:desc,fdate:fdate,cmid:cmid,fname:fname,lname:lname,staffid:staffid,session:session},
                    })
                .done(function(data){
                $('#inlineForm').modal('hide');
                $("#createhidden").html('');
                $("#pendingdetails").html('');
                $("#attendeddetails").html('');
                
                if(booking=="Booknow"){ window.location="Bookingform.php?custid="+$id;} else { location.reload(); }
                    })
                    .fail(function(){
                    alert("Oops!!");
                });
            };
            
        function update(id){
          $('#id3').val(id);
            $.ajax({
          type: "POST",
          url: "../ChannelPartner/getvisitor.php",
          data:{id:id},
          success:function (data)
          {
            var response = $.parseJSON(data);
            console.log(response);
            $('#budgett').text(response.budget);
            $('#configg').text(response.configur);
            $('#purposee').text(response.buyingpurpose);
            $('#fnamee').text(response.fname);
            $('#lnamee').text(response.lname);
            $('#mobilee').text(response.mobile);
            $('#agegrp').text(response.age);
            $('#resaddresss').text(response.resaddress);
            $('#emaill').text(response.email);
            $('#statuss').text(response.construct);
            $('#cpnamee').text(response.visit);
            $('#desc').val(response.description);
            if(response.interested=='Interested'){
               $("input[name=colorRadio][value='1']").prop("checked",true); 
               $("#answer2").css("display", "none");
            }else if(response.interested=='Not Interested'){
                $("input[name=colorRadio][value='2']").prop("checked",true);
                 $("#answer2").css("display", "block");
            }
            else{
                $("input[name=colorRadio][value='1']").prop("checked",false);
                $("input[name=colorRadio][value='2']").prop("checked",false);
                $("#answer2").css("display", "none");
            }
            if(response.preference!=''){
                $("#bookstatus").css("display", "block");
                $('#pref').val(response.preference);
            }else{
                 $("#bookstatus").css("display", "none");
            }
            changedinterest(response.preference);
            if (response.bookingstatus == 'Booklater') {
                $("input[name=booking][value='Booklater']").prop("checked", true);
                $("#followdate").css("display", "block");
                $('#fdate').val(response.followdate);
            } else if (response.bookingstatus == 'Booknow' || response.bookingstatus == 'Booked') {
                $("input[name=booking][value='Booknow']").prop("checked", true);
                $("#followdate").css("display", "none");
            } else {
                // Optional: if bookingstatus is null or unrecognized
                $("input[name=booking]").prop("checked", false);
                $("#followdate").css("display", "none");
            }
            $('#fdate').val(response.followdate);
            }
        }); 
        }
    </script>

    <script>
        function changedinterest(type){
            if(type!='Dead' && type!=''){
            document.getElementById('bstatus').style.display="block";
            }
            else{
                document.getElementById('bstatus').style.display="none";
            }
        };
        function later(){
            document.getElementById('followdate').style.display="block";
        };
        function now(){
            document.getElementById('followdate').style.display="none";
        };
        function showStuff() {
            document.getElementById('bookstatus').style.display = 'block';
            document.getElementById('desc1').style.display = 'block';
            document.getElementById('answer2').style.display = 'none';
        }
        function Stuff() {
            document.getElementById('answer2').style.display = 'block';
            document.getElementById('desc1').style.display = 'block';
            document.getElementById('bookstatus').style.display = 'none';
            document.getElementById('bstatus').style.display = 'none';
            document.getElementById('followdate').style.display="none";
        }
    </script>
    
    <?php include('footer.php'); ?>
    <?php
    // if ($_GET['id'] == "1") {
    //     echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    //           <script>
    //               function login() {
    //                   const now = new Date();
    //                   const hours = now.getHours();
    //                   console.log("Current hour:", hours);
    //                   let message = "";
                      
    //                   if (hours >= 0 && hours < 12) {
    //                       message = "Good Morning!";
    //                   } else if (hours >= 12 && hours < 16) {
    //                       message = "Good Afternoon!";
    //                   } else {
    //                       message = "Good Evening!";
    //                   }
                      
    //                   Swal.fire({
    //                       title: message,
    //                       text: "Welcome to the Dashboard!",
    //                       confirmButtonText: "Proceed",
    //                       timer: 2000,
    //                       timerProgressBar: true,
    //                   })
    //               }
                  
    //               window.onload = function() {
    //                   login();
    //               };
    //           </script>';
    // }
    ?>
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