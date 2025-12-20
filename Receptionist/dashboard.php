<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");

 $id=$_SESSION['username'];
 $sessionprojectid = $_SESSION['project_id'];
?>
<?php
$currentdate=date('Y-m-d');

$query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $staff_id=$row1['staff_id']; }
    
    $query0="SELECT * FROM `Customer_Details` where projectid='$sessionprojectid' and customervisit='cpvisit' and status='2' and visit_date='$currentdate' order by id desc";
		$result0=mysqli_query($con,$query0);
		while($row0=mysqli_fetch_array($result0))
		{ $closingid=$row0['closingid']; }
		
	$query="SELECT * FROM `Assign_Project` WHERE project_id='$sessionprojectid'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        { $closid=$row1['Closing_Manager']; }		
        $perclose = explode(',' , $closid);
        
    $logo="SELECT * FROM `logo`";
    $logores=mysqli_query($con,$logo);
    while($logorow=mysqli_fetch_array($logores))
    { $logoimage=$logorow['image']; }
?>

<!DOCTYPE html>

<?php
    $query2="SELECT count(id) FROM Customer_Details A inner join Staff B on A.receptionid=B.staff_id where A.status='1' and A.followdate != '' and A.bookingstatus='Booklater' and A.projectid='$sessionprojectid' and B.username='$id'";
    $result2=mysqli_query($con,$query2);
    while($row2=mysqli_fetch_array($result2))
    	{ $followupvisit=$row2['count(id)']; }
    
    $query3="SELECT count(id) FROM `Customer_Details` where projectid='$sessionprojectid' and customervisit='cpvisit' and status='2' and visit_date='$currentdate' order by id desc";
    $result3=mysqli_query($con,$query3);
    while($row3=mysqli_fetch_array($result3))
    	{ $todaycpvisit=$row3['count(id)']; }
    	
    $query6="SELECT count(id) FROM `Customer_Details` where projectid='$sessionprojectid' and customervisit='televisit' and status='2' and visit_date='$currentdate' order by id desc";
    $result6=mysqli_query($con,$query6);
    while($row6=mysqli_fetch_array($result6))
    	{ $totaltele=$row6['count(id)']; }
    	
    $query7="SELECT count(id) FROM `Customer_Details` where projectid='$sessionprojectid' and status='1' and closingid='' order by id desc";
    $result7=mysqli_query($con,$query7);
    while($row7=mysqli_fetch_array($result7))
    	{ $pending=$row7['count(id)']; }
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Reception Dashboard</title>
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
    div.dataTables_wrapper div.dataTables_filter input{
        width:40%;
        border-radius: 15px;
    }
    .buttons-excel {
        padding:0px;
    }
    #DataTables_Table_1_info, #DataTables_Table_0_info, #DataTables_Table_2_info{
        display:none;
    }
    .table.table-xs td{
        padding: 10px 10px 10px 10px;
    }
    table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #000;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
        }
        th:first-child {
            border-top-left-radius: 10px;
        }
        th:last-child {
            border-top-right-radius: 10px;
        }
        tr:last-child td:first-child {
            border-bottom-left-radius: 10px;
        }
        tr:last-child td:last-child {
            border-bottom-right-radius: 10px;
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
    				    var date= myObj.pendingallocate[i].visit_date;
    				    var name= myObj.pendingallocate[i].fname+' '+myObj.pendingallocate[i].lname;
    				    var mobile= myObj.pendingallocate[i].mobile;
    				    var Email=myObj.pendingallocate[i].email;
    				    var address=myObj.pendingallocate[i].resaddress;
    				      var str = ((document.getElementById('pending'+pendingid)||{}).value)||"";
    				   if(str){ }
    				   else
    				   {
    				        $('#pendingdetails').append('<tr role=\"row\" class=\"odd gradeX\"><td>'+srno+'</td><td>'+date+'</td><td><a href="visitform.php?id='+pendingid+'" >'+name+'</a></td><td>'+mobile+'</td><td>'+Email+'</td></tr>');
    				        
    				        $("#createhidden").prepend('<input type=\"hidden\" id=\"pending'+pendingid+'\" value=\"'+pendingid+'\" >');
    				   }
    				}
    				
                }
            };
        xhttp.open("GET", "getdata.php?pid=<?php echo $sessionprojectid ?>&cid=<?php echo $staff_id ?>", true);
        xhttp.send();
        },1000);
        
        setInterval(function(){
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response = this.responseText;
    				const myObj = JSON.parse(response);
    				var pendingallocatecounttele = myObj.pendingallocatecounttele;
    				for(i=0;i<pendingallocatecounttele;i++){
    				    var pendingid= myObj.pendingallocatetele[i].id;
    				    var srno= i+1;
    				    var date= myObj.pendingallocatetele[i].visit_date;
    				    var name= myObj.pendingallocatetele[i].fname+' '+myObj.pendingallocatetele[i].lname;
    				    var mobile= myObj.pendingallocatetele[i].mobile;
    				    var Email=myObj.pendingallocatetele[i].email;
    				      var str = ((document.getElementById('pending'+pendingid)||{}).value)||"";
    				   if(str){ }
    				   else
    				   {
    				        $('#telependingdetails').append('<tr role=\"row\" class=\"odd gradeX\"><td>'+srno+'</td><td>'+date+'</td><td><a href="visitform.php?id='+pendingid+'" >'+name+'</a></td><td>'+mobile+'</td><td>'+Email+'</td></tr>');
    				        
    				        $("#telecreatehidden").prepend('<input type=\"hidden\" id=\"pending'+pendingid+'\" value=\"'+pendingid+'\" >');
    				   }
    				}
    				
                }
            };
        xhttp.open("GET", "getdatatele.php?pid=<?php echo $sessionprojectid ?>&cid=<?php echo $staff_id ?>", true);
        xhttp.send();
        },1000);
    </script>
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <div class="row">
                
                <div class="col-xl-3 col-lg-6 col-md-6 col-12">
            <div class="card pull-up text-white box-shadow-0" style="background:#dde0e4ef">
              <div class="card-content" onclick="showfollow()">
                <div class="card-body">
                  <div class="media d-flex">
                    <div class="align-self-center">
                    <h3 class=" text-bold-600" style="color:rgb(50 61 81);"><?php echo $followupvisit ?></h3>
                    </div>
                    <div class="media-body text-right">
                      <h5 class=" text-bold-500"  style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">Follow Up Visitors    </h5>
                     
                    </div>
                  </div>
                </div>
              </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-lg-6 col-md-6 col-12">
        <div class="card pull-up text-white box-shadow-0" style="background: #f3f3e9">
          <div class="card-content" onclick="showpending()">
              <!--<a href="newvisitor.php">-->
            <div class="card-body">
              <div class="media d-flex">
                <div class="align-self-center">
                <h3 class="text-bold-600" style="color:rgb(50 61 81);"><?= $pending ?></h3> 
                </div>
                <div class="media-body text-right" >
                  <h5 class=" text-bold-500"  style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">Pending visited allocation</h5>
                  
                </div>
              </div>
            </div>
            <!--</a>-->
          </div>
        </div>
      </div>
      
      <div class="col-xl-3 col-lg-6 col-md-6 col-12">
        <div class="card pull-up text-white box-shadow-0" style="background:  #fff3e8">
          <div class="card-content" onclick="showcpdata()">
              <!--<a href="revisitor.php">-->
            <div class="card-body">
              <div class="media d-flex">
                <div class="align-self-center">
                <h3 class=" text-bold-600" style="color:rgb(50 61 81);"><?= $todaycpvisit ?></h3> 
                </div>
                <div class="media-body text-right">
                  <h5 class="text-bold-500" style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">Today's CP-Visit Appoiments</h5>
                 
                </div>
              </div>
            </div>
            <!--</a>-->
          </div>
        </div>
      </div>
      
       <div class="col-xl-3 col-lg-6 col-md-6 col-12">
        <div class="card pull-up text-white box-shadow-0" style="background:#e0e8fd">
          <div class="card-content" onclick="showteledata()">
              <!--<a href="cpvisitor.php">-->
            <div class="card-body">
              <div class="media d-flex">
                <div class="align-self-center">
                <h3 class="text-bold-600" style="color:rgb(50 61 81);"><?= $totaltele ?></h3> 
                </div>
                <div class="media-body text-right">
                  <h5 class=" fs-10 text-bold-500" style="font-size:15px;margin-top:3px;color:rgb(50 61 81);">Today's Tele-Visit Appoiments</h5>
                  
                </div>
              </div>
            </div>
            <!--</a>-->
          </div>
        </div>
      </div>
         
            <div id="createhidden" style="display:none"></div>
            <div id="telecreatehidden" style="display:none"></div>
            
                <div class="col-lg-12 col-xl-12" id="pendingallo1" style="display:none;">
        			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
        				<div class="card accordion collapse-icon accordion-icon-rotate">
        					<a id="heading32" class="card-header "   style="background: #dfe2e6;border-radius:15px 15px 0 0 !important" data-toggle="collapse" href="#accordion32" aria-expanded="false" aria-controls="accordion32" style="border-radius:6px!important;">
        						<div class="card-title lead  collapsed" style="color:rgb(50 61 81)";>Followup List</div>
                            </a>
        					<div id="accordion32" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading32" class="card-collapse collapse show" aria-expanded="false">
        						<div class="card-content">
        							<div class="card-body card-dashboard" style="padding-top:0px;">
        								<div class="table-responsive mt-1">
                          
                                        <?php
                                    $query="SELECT * FROM Customer_Details A inner join Staff B on A.receptionid=B.staff_id where A.status='1' and A.followdate != '' and A.bookingstatus='Booklater' and A.projectid='$sessionprojectid' and B.username='$id'";
                                   $result=mysqli_query($con,$query);
                                    
                                    if(mysqli_affected_rows($con))
                                    {
                                        echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                            echo '<thead>';
                                               echo '<tr>';
                                              
                                                    echo'<th>SrNo</th>';
                                                    // echo'<th>Date</th>';
                                                    echo'<th>Follow Date</th>';
                                                    echo'<th>Full Name</th>';
                                                    echo'<th>Phone</th>';
                                                      echo'<th>Email</th>';
                                                      echo ' <th>Location</th>';
                                                      echo ' <th>Configuration</th>';
                                                      echo ' <th>Budget</th>';
                                                      echo ' <th>Area</th>';
                                                      echo ' <th>Purpose of Buying</th>';
                                                      echo ' <th>Source of Visit</th>';
                                                      echo ' <th>CP Name </th>';
                                                      echo ' <th>Sourcing Manager</th>';
                                                      echo ' <th>Interest</th>';
                                                      echo ' <th>Remark</th>';
                                                      echo ' <th>Status</th>';
                                                      echo ' <th>Booking</th>';
                                        
                                                echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            $counter = 0;
                                            while($row=mysqli_fetch_array($result))
                                            {
                                                
                                                $id=$row['id'];
                                                // $date=$row['visit_date'];
                                                $fdate=$row['followdate'];
                                                    $date1 = date('d-m-Y', strtotime($fdate));
                                                $fname=$row['fname'];
                                                $lname=$row['lname'];   
                                                $phone=$row['mobile'];
                                                $email=$row['email'];
                                               
                                                $resaddress=$row['resaddress'];
                                                
                                                $respin=$row['respin'];
                                               
                                                $configur=$row['configur'];
                                                $budget=$row['budget'];
                                               
                                                $construct=$row['construct'];
                                                $buying=$row['buyingpurpose'];
                                                $visit=$row['visit'];
                                                $visitname=$row['visitname'];
                                                $visitmobile=$row['visitmobile'];
                                                $visitcompany=$row['visitcompany'];
                                                $visitrera=$row['visitrera'];
                                                $book=$row['bookingstatus'];
                                                $interest=$row['interested'];
                                                $remark=$row['description'];
                                                $status=$row['preference'];
                                                $src=$row['fullname'];
                                               
                                               echo'<tr class="odd gradeX">';
                                               
                                                   echo'<td>'.++$counter.'</td>';
                                                   echo'<td>'.$date1.'</td>';
                                                   echo'<td>'.$fname.' '.$lname.'</td>';
                                                echo'<td>'.$phone.'</td>';
                                                 echo'<td>'.$email.'</td>';
                                                 echo'<td>'.$resaddress.'</td>';
                                                 echo'<td>'.$configur.'</td>';
                                                 echo'<td>'.$budget.'</td>';
                                                 echo'<td>'.$construct.'</td>';
                                                 echo'<td>'.$buying.'</td>';
                                                 echo'<td>'.$visit.'</td>';
                                                 echo'<td>'.$visitname.'</td>';
                                                echo'<td>'.$src.'</td>';
                                                echo'<td>'.$interest.'</td>';
                                                echo'<td>'.$remark.'</td>';
                                                echo'<td>'.$status.'</td>';
                                                echo'<td>'.$book.'</td>';
                                                echo'</tr>';
                                            }
                                            echo'</tbody>';
                                        echo'</table>';
                                    }
                                    // mysqli_close($con);
                                    ?>
                                </div>
        							</div>
        						</div>
        					</div>
        				</div>
        			</div>
        		</div>
               
                <div class="col-lg-12 col-xl-12" id="pendingallo" style="display:none;">
        			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
        				<div class="card accordion collapse-icon accordion-icon-rotate">
        					<a id="heading32" class="card-header "   style="background: #f3f3e9;border-radius:15px 15px 0 0 !important" data-toggle="collapse" href="#accordion32" aria-expanded="false" aria-controls="accordion32" style="border-radius:6px!important;">
        						<div class="card-title lead  collapsed" style="color:rgb(50 61 81)";>Pending visited allocation</div>
                            </a>
        					<div id="accordion32" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading32" class="card-collapse collapse show" aria-expanded="false">
        						<div class="card-content">
        							<div class="card-body card-dashboard" style="padding-top:0px;">
        								<div class="table-responsive mt-1">
                          
                                    <?php
        						        $cdate = date('Y-m-d');
        							    $query="SELECT * FROM `Customer_Details` where projectid='$sessionprojectid' and status='1' and closingid='' order by id desc";
        							    $result=mysqli_query($con,$query);
        							
        						        if(mysqli_affected_rows($con))
        							        {
                                            echo '<table  class="table table-xs table-bordered dataex-html5-background">';
                                                echo'<thead>';
                                                echo'<tr>';
                                                echo'<th>Update</th>';
                                                echo'<th>Date</th>';
                                                echo'<th>Name</th>';
                                                echo'<th>Mobile</th>';
                                                echo'<th>Email</th>';
        								        
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            $counter = 0;
        									while($row=mysqli_fetch_array($result))
        									{
        									    $id=$row['id'];
        									   	$date=$row['visit_date'];
        									   	$fname=$row['fname'];
        									   	$lname=$row['lname'];	
        										$phone=$row['mobile'];
        										$email=$row['email'];
        										$closingid=$row['closingid'];
        									
                                               echo'<tr class="odd gradeX">';
                                               
                                               if($closingid == ''){
                                               echo'<td><button type="button" class="btn btn-sm round btn-outline-danger" data-toggle="modal" data-target="#rollIn" style="display:flex" onclick="custid('.$id.')">
                                                            Allocate
                                                        </button>
                                                    </td>';
                                               }
                                                echo'<td>'.$date.'</td>';
                                                echo'<td>'.$fname.' '.$lname.'</td>';
                                                echo'<td>'.$phone.'</td>';
                                                echo'<td>'.$email.'</td>';
        											
                                                echo'</tr>';
        									}
                                            echo'</tbody>';
                                        echo'</table>';
        							}
        							// mysqli_close($con);
        							?>
                                </div>
        							</div>
        						</div>
        					</div>
        				</div>
        			</div>
        		</div>
                <div class="col-lg-12 col-xl-12" id="cpvisit" style="display:none;">
        			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
        				<div class="card accordion collapse-icon accordion-icon-rotate">
        					<a id="heading33" class="card-header  info" data-toggle="collapse" href="#accordion33" aria-expanded="false" aria-controls="accordion33" style="border-radius:15px 15px 0 0 !important;background-color: #fff3e8 !important;">
        						<div class="card-title lead collapsed"style="color:#323d51 !important;">Today's CP-Visit Appoiments</div>
                            </a>
        					<div id="accordion33" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading33" class="card-collapse collapse show" aria-expanded="false">
        						<div class="card-content">
        							<div class="card-body card-dashboard" style="padding-top:0px;">
        								<div class="table-responsive mt-1">
                                            <table class="table table-xs table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>SrNo</th>
                                                        <th>Date</th>
                                                        <th>First Name</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="pendingdetails">
                                    
                                                </tbody>
                                            </table>
                            
                                        </div>
        							</div>
        						</div>
        					</div>
        				</div>
        			</div>
        		</div>
        		
        		<div class="col-lg-12 col-xl-12" id="televisit" style="display:none;">
        			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
        				<div class="card accordion collapse-icon accordion-icon-rotate">
        					<a id="heading34" class="card-header bg-warning warning" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33"style="border-radius:15px 15px 0 0 !important;background-color: #e0e8fd!important;">
        						<div class="card-title lead  collapsed" style="color:#323d51 !important;">Today's Tele-Visit Appoiments</div>
                            </a>
        					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
        						<div class="card-content">
        							<div class="card-body card-dashboard" style="padding-top:0px;">
        								<div class="table-responsive mt-1">
                                            <table class="table table-xs table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>SrNo</th>
                                                        <th>Date</th>
                                                        <th>First Name</th>
                                                        <th>Phone</th>
                                                        <th>Email</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="telependingdetails">
                                                    
                                                </tbody>
                                            </table>
                                            
                                        </div>
        							</div>
        						</div>
        					</div>
        				</div>
        			</div>
        		</div>
        		
            </div>
                                <div class="modal animated rollIn text-left" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel41">Allocation</h4>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
											
											    <form action="updatecm.php" method="post">
											        <input type="hidden" name="custid" id="custid"> 
											        <input type="hidden" name="page" id="page" value="dashboard.php"> 
													<div class="modal-body">
                                                        <label>Closing / Sales Manager </label>
														<div class="form-group">
														    <select id="clossingmanager" name="clossingmanager" class="form-control">
											                    <?php
											                    foreach($perclose as $i =>$newcloseid) {
                                                                    $query2="SELECT * FROM `Staff` where status!='0' AND role_id='4' AND staff_id='$newcloseid'";
                                                                    $result2=mysqli_query($con,$query2);
															        while($row2=mysqli_fetch_array($result2))
                                                                    {    
                                                                        $id1=$row2['staff_id'];
                                                                        $mainid2=$row2['fullname'];
                  	                                                    echo '<option value="'.$id1.'">'.$mainid2.'</option>';
                                                                    }}
                                                                ?>
												            </select>
														</div>
													</div>
												    <div class="modal-footer">
													    <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button>
													    <button type="submit" class="btn btn-outline-primary">Save</button></a>
												    </div>
												</form>
											</div>
										</div>
									</div>
							
                </div>
            </div>
        </div>
    <!-- END: Content-->
    
    <script type="text/javascript">
        function custid(id){
            $('#custid').val(id);
        }
    </script>
    <script>
        function showfollow() {
            document.getElementById('pendingallo1').style.display = 'block';
            document.getElementById('pendingallo').style.display = 'none';
            document.getElementById('cpvisit').style.display = 'none';
            document.getElementById('televisit').style.display = 'none';
        }
        function showpending() {
            document.getElementById('pendingallo').style.display = 'block';
            document.getElementById('cpvisit').style.display = 'none';
            document.getElementById('televisit').style.display = 'none';
            document.getElementById('pendingallo1').style.display = 'none';
        }
        function showcpdata() {
            document.getElementById('pendingallo').style.display = 'none';
            document.getElementById('cpvisit').style.display = 'block';
            document.getElementById('televisit').style.display = 'none';
            document.getElementById('pendingallo1').style.display = 'none';
        }
        function showteledata() {
            document.getElementById('pendingallo').style.display = 'none';
            document.getElementById('cpvisit').style.display = 'none';
            document.getElementById('televisit').style.display = 'block';
            document.getElementById('pendingallo1').style.display = 'none';
        }
    </script>
    <!-- Buynow Button-->
    <?php include('footer.php'); ?>
    <?php
        if ($_GET['id'] == "1") {
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                  function login() {
                      const now = new Date();
                      const hours = now.getHours();
                      console.log("Current hour:", hours); // Debugging statement
                      let message = "";
                      if (hours >= 0 && hours < 12) {
                          message = "Good Morning!";
                      } else if (hours >= 12 && hours < 16) {
                          message = "Good Afternoon!";
                      } else {
                          message = "Good Evening!";
                      }
                      Swal.fire({
                          title: message,
                          text: "Welcome to the Dashboard!",
                          confirmButtonText: "Proceed",
                          timer: 2000,
                          timerProgressBar: true,
                      })
                  }
                  // Call login function when window loads
                  window.onload = function() {
                      login();
                  };
              </script>';
        }
    ?>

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
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>