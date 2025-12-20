<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php");
    $id2=$_SESSION['username'];
    $cdate = date('Y-m-d');
 
    $projectid=$_POST['project'];
 
    $query="SELECT * FROM `Staff` WHERE username='$id2'";
    $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $staff_id=$row1['staff_id'];
        }
        $logo="SELECT * FROM `logo`";
            $logores=mysqli_query($con,$logo);
            while($logorow=mysqli_fetch_array($logores))
            {
                $logoimage=$logorow['image'];
            }
?>
<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
    <!-- BEGIN: Head-->
    
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Follow Up Visitor List</title>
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
    <style>
     .abcd{
        color: #2b335e;
        font-weight: 700;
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
            
        <div class="row">
            
        <div class="col-12">
            <div class="card">
                
                <div class="card-header pb-0">
                    <div class="dropdown dropdown-language nav-item" style="margin-top:20px">
                        <form method="POST">
                        <div class="row">
                            <div class="col-md-2">
                                <label>Project</label>
                                <select name="project" class="form-control" id="project">
                                    <option value="">All</option>
                                    <?php
                                        $sql1="SELECT * FROM Project WHERE status='1'";
                                        $result1=mysqli_query($con,$sql1);
                                        while($row1=mysqli_fetch_array($result1))
                                        {
                                            $project_id1=$row1['project_id'];
                                            $project_name=$row1['project_name'];
                                            if($project_id1 == $projectid){
                                                echo '<option value="'.$project_id1.'" selected>'.$project_name.'</option>';
                                            }else{
                                                echo '<option value="'.$project_id1.'" >'.$project_name.'</option>';}
                                        }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="product_pr_date_filter">&nbsp;</label><br>
                                    <button class="btn btn-primary" type="submit">Show report</button>
                                </div>  
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
                
                <div class="card-header">
                    <h4 class="card-title">Followup List <span class="badge badge badge-info badge-pill mr-2"><?php
                    if($projectid != ''){
                        $query3="SELECT count(id) FROM Customer_Details WHERE projectid='$projectid' AND bookingstatus='Booklater' AND followdate<'$cdate' AND followtake='' AND status='1'";
                    } else{
                        $query3="SELECT count(id) FROM Customer_Details WHERE bookingstatus='Booklater' AND followdate<'$cdate' AND followtake='' AND status='1'";
                    }
                    $result3=mysqli_query($con,$query3);
                    if(mysqli_affected_rows($con))
                        {
                        $row3=mysqli_fetch_array($result3);
                        echo $row3['count(id)'];
                    } ?></span></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                 
                    <?php
                        if($projectid != ''){
                            $query="SELECT * FROM Customer_Details where status='1' and followdate<'$cdate' and followtake='' and bookingstatus='Booklater' and projectid='$projectid'";
                        } else{
                            $query="SELECT * FROM Customer_Details where status='1' and followdate<'$cdate' and followtake='' and bookingstatus='Booklater'";
                        }
                            $result=mysqli_query($con,$query);
                            if(mysqli_affected_rows($con))
                            {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>SrNo</th>';
                                    echo'<th>Date</th>';
                                    echo'<th>Project</th>';
                                    echo'<th>Closing</th>';
                                    echo'<th>Follow Date</th>';
                                    echo'<th>Full Name</th>';
                                    echo'<th>Phone</th>';
                                    echo'<th>Location</th>';
                                    echo'<th>Configuration</th>';
                                    echo'<th>Budget</th>';
                                    echo'<th>Construction Status</th>';
                                    echo'<th>Purpose of Buying</th>';
                                    echo'<th>Source of Visit</th>';
                                    echo'<th>Interest</th>';
                                    echo'<th>Remark</th>';
                                        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
                                    while($row=mysqli_fetch_array($result))
                                    {
                                        $id=$row['id'];
                                        $date=$row['visit_date'];
                                        $date1 = date('d-m-Y', strtotime($date));
                                        $fdate=$row['followdate'];
                                        $fdate1 = date('d-m-Y', strtotime($fdate));
                                        $fname=$row['fname'];
                                        $lname=$row['lname'];
                                        $phone=$row['mobile'];
                                        $resaddress=$row['resaddress'];
                                        $respin=$row['respin'];
                                        $configur=$row['configur'];
                                        $budget=$row['budget'];
                                        $construct=$row['construct'];
                                        $buying=$row['buyingpurpose'];
                                        $visit=$row['visit'];
                                        $interest=$row['interested'];
                                        $remark=$row['description'];
                                        $closingid=$row['closingid'];
                                        $projid=$row['projectid'];
                                        
                                        $query1="SELECT * FROM Staff where status='1' and staff_id='$closingid'";
                                        $result1=mysqli_query($con,$query1);
                                        while($row1=mysqli_fetch_array($result1)) { $sname=$row1['fullname']; }
                                        $query2="SELECT * FROM Project where status='1' and project_id='$projid'";
                                        $result2=mysqli_query($con,$query2);
                                        while($row2=mysqli_fetch_array($result2)) { $projname=$row2['project_name']; }
                                       
                                        echo'<tr class="odd gradeX">';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date1.'</td>';
                                        echo'<td>'.$projname.'</td>';
                                        echo'<td>'.$sname.'</td>';
                                        echo'<td>'.$fdate1.'</td>';
                                        echo'<td><a data-toggle="modal" data-target="#inlineForm" onclick="update('.$id.');show('.$id.')" style="color:#1e9ff2;">'.$fname.' '.$lname.'</a></td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$construct.'</td>';
                                        echo'<td>'.$buying.'</td>';
                                        echo'<td>'.$visit.'</td>';
                                        echo'<td>'.$interest.'</td>';
                                        echo'<td>'.$remark.'</td>';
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
  
  <!-- Modal -->
        <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"aria-hidden="true">
			<div class="modal-dialog" role="document" style="max-width:70%;">
				<div class="modal-content col-md-12">
				        
				        <h4 style="text-align:center; margin-top:11px;">VISITOR DETAILS<hr></h4>
				            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
							    <span aria-hidden="true" class="abcd" style="font-size:40px; float:right; margin-top:-49px; margin-right:7px;">&times;</span>
						    </button>
						    <h4 style="text-align: center;"><label id="projectname" style="text-decoration: underline;" class="abcd">
						        <?php
						            $sql11="SELECT * FROM Project WHERE status='1'";
				                    $result11=mysqli_query($con,$sql11);
				                    while($row21=mysqli_fetch_array($result11)){
				                        $project_id=$row21['project_id'];
                                        $project_name=$row21['project_name'];
                                    if($project_id == $projectid){
                                        echo $project_name;
				                    } }
				                ?>
				            </h4>
						    <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label >Budget :</label><br><label id="budgett" class="abcd"></label>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Configuration :</label><br><label id="configg" class="abcd"></label>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Purpose Of Buying :</label><br><label id="purposee" class="abcd"></label>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Status :</label><br><label id="statuss" class="abcd"></label>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label>Full Name :</label>&nbsp;&nbsp; <label id="fnamee" class="abcd"></label> <label id="lnamee" class="abcd"></label>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Mobile No. :</label>&nbsp;&nbsp; <label id="mobilee" class="abcd"></label>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Email :</label>&nbsp;&nbsp; <label id="emaill" class="abcd"></label>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label>Address :</label>&nbsp;&nbsp; <label id="resaddresss" class="abcd"></label>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-12">
                                    <label>Visit Type :</label>&nbsp;&nbsp; <label id="cpnamee" class="abcd"></label>
                                </div>
                            </div>
                            <div class="modal-header" style="border-top:1px solid #000; place-content:center;">
							<label class="modal-title text-text-bold-600" style="font-weight:700">Last Followup Details</label>
						</div>
						<div class="modal-body"><div id="lastfollow"></div></div>
				        <!--<form>
						<div class="modal-header" style="border-top:1px solid #000; place-content:center;">
							<label class="modal-title text-text-bold-600" id="myModalLabel33">Followup Details</label>
						</div>
						<div class="modal-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-12">
                                    <div class="form-group">
				                        <h5>Next Followup Date</h5>
					                    <div class="controls">
						                    <input type="date" class="form-control mb-1" id="date">
					                    </div>
			                        </div>
			                        <input type="hidden" id="id3">
			                        <input type="hidden" id="proid" value="<?php echo $project_id ?>">
			                         <input type="hidden" id="closeid" value="<?php echo $staff_id ?>">
			                        <div class="form-group">
				                        <h5>Call Time</h5>
					                    <div class="controls">
						                    <input type="text" class="form-control mb-1" id="time">
					                    </div>
			                        </div>
                                </div>
                                <div class="col-lg-8 col-md-12">
                                    <div class="form-group">
				                        <h5>FollowUp Details</h5>
					                    <div class="controls">
						                    <textarea class="form-control mb-1" rows="6" id="description"></textarea>
					                    </div>
			                        </div>
                                </div>
                            </div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-outline-secondary btn-lg" onclick="Updtefollow()">Dead</button>
							<button type="button" name="submit" class="btn btn-outline-primary btn-lg" onclick="Updtethis()">Save</button>
						</div>
					</form>-->
				</div>
			</div>
		</div>
    
<script type="text/javascript">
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
            $('#budgett').text(response.budget || '');
            $('#configg').text(response.configur || '');
            $('#purposee').text(response.buyingpurpose || '');
            $('#fnamee').text(response.fname || '');
            $('#lnamee').text(response.lname || '');
            $('#mobilee').text(response.mobile || '');
            $('#resaddresss').text(response.resaddress || '');
            $('#emaill').text(response.email || '');
            $('#statuss').text(response.construct || '');
            $('#cpnamee').text(response.visit || '');
            }
        }); 
    }
        
    function show(id2) {
        $.ajax({
            type: "POST",
            url: "../ClosingManager/GetFollowdata.php",
            data: { id2: id2 },
            success: function(data) {
                var responses = $.parseJSON(data);
                console.log(responses);
                // Clear previous rows
                $('#lastfollow').html('');
                if (responses.length > 0) {
                    // Loop through each row
                    $.each(responses, function(index, response) {
                        // Create HTML markup for each row
                        var html = '<div class="row">';
                        html += '<div class="col-lg-2 col-md-12">';
                        html += '<div class="form-group">';
                        html += '<h5>Last Followup Date</h5>';
                        html += '<div class="controls">';
                        html += '<input type="date" class="form-control mb-1" value="' + response.todaydate + '" disabled>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '<div class="col-lg-2 col-md-12">';
                        html += '<div class="form-group">';
                        html += '<h5>Call Duration</h5>';
                        html += '<div class="controls">';
                        html += '<input type="text" class="form-control mb-1" value="' + response.time + '" disabled>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '<div class="col-lg-8 col-md-12">';
                        html += '<div class="form-group">';
                        html += '<h5>FollowUp Details</h5>';
                        html += '<div class="controls">';
                        html += '<input type="text" class="form-control mb-1" value="' + response.followup_desc + '" disabled>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        html += '</div>';
                        // Append HTML markup to the container
                        $('#lastfollow').append(html);
                    });
                }
            }
        });
    }
    
        function Updtethis(){
            var $id = document.getElementById('id3').value;
            var proid = document.getElementById('proid').value;
            var closeid = document.getElementById('closeid').value;
            var date=document.getElementById('date').value;
            var time=document.getElementById('time').value;
            var description=document.getElementById('description').value;
            
            if (!$id || !proid || !closeid || !date || !time || !description) {
                alert("All fields are required.");
                return;
            }
            $.ajax({
            type: "POST",
            url: "../ClosingManager/updatefollowup.php",
            data:{id:$id,proid:proid,closeid:closeid,date:date,time:time,description:description},
                    })
            .done(function(data){
                window.location.reload();
                })
                .fail(function(){
                alert("Oops!!");
            });
        };
        
        function Updtefollow(){
            var $id = document.getElementById('id3').value;
            var proid = document.getElementById('proid').value;
            var closeid = document.getElementById('closeid').value;
            var description='';
            
            $.ajax({
            type: "POST",
            url: "../ClosingManager/updatefollowup.php",
            data:{id:$id,proid:proid,closeid:closeid,description:description}, })
            .done(function(data){
                window.location.reload();
                })
                .fail(function(){
                alert("Oops!!");
            });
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