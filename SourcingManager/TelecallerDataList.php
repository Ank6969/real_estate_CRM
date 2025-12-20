<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

    $id=$_SESSION['username'];
 
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
            $mainid4=$row1['staff_id'];
            $cpname=$row1['name'];
        }
        
    $query1="SELECT * FROM `logo`";
        $result1=mysqli_query($con,$query1);
            while($row2=mysqli_fetch_array($result1))
            {
            $logoimage=$row2['image'];
        }
        
        $cont = $_POST['cont'];
        $descr = $_POST['descr'];
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Telecaller Data List</title>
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
    <style>
    .form-control {
        height: calc(1em + 1rem);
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
                    <div class="card-title"><div class="card-title" style="justify-content:space-between; display:flex;"><span>Telecaller Data List</span><span><i class="fa fa-user text-danger"></i> Duplicate</span></div></div>
                    <div class="dropdown dropdown-language nav-item" style="margin-top:20px">
                        <form method="POST">
                        <div class="row">
                            <div class="col-md-2">
                                <label>Contacted</label>
                                <select name="cont" class="form-control" id="cont" onchange="filterDisposition()" required>
                                    <option value="">All</option>
                                    <option value="Yes" <?php if($cont == 'Yes'){ echo 'selected'; } ?>>Yes</option>
                                    <option value="No" <?php if($cont == 'No'){ echo 'selected'; } ?>>No</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Disposition</label>
                                <select name="descr" class="form-control" id="descr" required>
                                    <option class="No Yes" value="">All</option>
                                    
                                    <option class="No" value="Not in Service/Wrong No" <?php if($descr == 'Not in Service/Wrong No'){ echo 'selected'; } ?>>Not in Service/Wrong No</option>
                                    <option class="No" value="Not Reachable" <?php if($descr == 'Not Reachable'){ echo 'selected'; } ?>>Not Reachable</option>
                                    <option class="No" value="Ringing/Busy" <?php if($descr == 'Ringing/Busy'){ echo 'selected'; } ?>>Ringing/Busy</option>
                                    <option class="No" value="Switched Off" <?php if($descr == 'Switched Off'){ echo 'selected'; } ?>>Switched Off</option>
                                    
                                    <option class="Yes" value="Already Applied" <?php if($descr == 'Already Applied'){ echo 'selected'; } ?>>Already Applied</option>
                                    <option class="Yes" value="Callback" <?php if($descr == 'Callback'){ echo 'selected'; } ?>>Callback</option>
                                    <option class="Yes" value="DND" <?php if($descr == 'DND'){ echo 'selected'; } ?>>DND</option>
                                    <option class="Yes" value="Lead" <?php if($descr == 'Lead'){ echo 'selected'; } ?>>Lead</option>
                                    <option class="Yes" value="Not Interested" <?php if($descr == 'Not Interested'){ echo 'selected'; } ?>>Not Interested</option>
                                    
                                </select>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="product_pr_date_filter">&nbsp;</label><br>
                                    <button class="btn btn-primary" id="submit" name="submit">Show report</button>
                                </div>  
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
						<?php
						    if($descr == '' && $cont == ''){
							    $query="SELECT a.id, a.name, a.number, a.contacted, a.descrip, a.fdate, a.ftime, b.project_name, c.fullname, a.Callduration ,a.remark
							    FROM teledata a INNER JOIN Project b ON a.project=b.project_id LEFT JOIN Staff c ON a.tele_id=c.staff_id WHERE (a.status='1' or a.status='2' or a.status='3' or a.status='4') AND a.sourceid='$mainid4'";
						    }else if($descr == ''){
						        $query="SELECT a.id, a.name, a.number, a.contacted, a.descrip, a.fdate, a.ftime, b.project_name, c.fullname, a.Callduration ,a.remark
						        FROM teledata a INNER JOIN Project b ON a.project=b.project_id LEFT JOIN Staff c ON a.tele_id=c.staff_id WHERE (a.status='1' or a.status='2' or a.status='3' or a.status='4') AND a.contacted='$cont' AND a.sourceid='$mainid4'";
						    }else{
						        $query="SELECT a.id, a.name, a.number, a.contacted, a.descrip, a.fdate, a.ftime, b.project_name, c.fullname, a.Callduration ,a.remark
						        FROM teledata a INNER JOIN Project b ON a.project=b.project_id LEFT JOIN Staff c ON a.tele_id=c.staff_id WHERE (a.status='1' or a.status='2' or a.status='3' or a.status='4') AND a.contacted='$cont' AND a.descrip='$descr' AND a.sourceid='$mainid4'";
						    }
							 $result=mysqli_query($con,$query);
							 if(mysqli_affected_rows($con))
							    {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>SrNo</th>';
                                    echo'<th>Project</th>';
                                    echo'<th>Name</th>';
                                    echo'<th>Number</th>';
                                    echo '<th>Telecaller</th>';
                                    echo '<th>Contacted</th>';
                                    echo'<th>Call Duration</th>';
                                    echo '<th>Description</th>';
                                    echo'<th>Followup Date</th>';
                                    echo'<th>Remark</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									 while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									    $name=$row['name'];
									    $number=$row['number'];
									    $callduration=$row['Callduration'];
                                        $contacted=$row['contacted'];
                                        $descrip=$row['descrip'];
									   	$fdate=$row['fdate'];
									   	$ftime=$row['ftime'];
									   	$project_name=$row['project_name'];	
										$fullname=$row['fullname'];
										$remark=$row['remark'];
										
                                        if($status == '1' or $status='3'){
                                            echo'<tr class="odd gradeX">';
										}else{
										    echo'<tr class="odd gradeX" style="background-color: #ff496142 !important;">';
										}
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$project_name.'</td>';
                                        echo'<td>'.$name.'</td>';
                                        echo'<td>'.$number.'</td>';
                                        echo'<td>'.$fullname.'</td>';
                                        echo'<td>'.$contacted.'</td>';
                                        echo'<td>'.$callduration.'</td>';
                                        echo'<td>'.$descrip.'</td>';
                                        echo'<td>'.$fdate.'</td>';
                                        echo'<td><a data-toggle="modal" data-target="#calldet" onclick="callde('.$id.')">'.$remark.'</a></td>';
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
    
    <!-- Modal -->
    <div class="modal fade text-left" id="calldet" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content col-md-12">
				<h4 style="text-align:center;">DETAILS<hr></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="abcd" style="font-size:40px; position:absolute; top:0; right:0;">&times;</span>
				</button>
				<div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Last Call Date</th>
                                <th style="width: 15%;">Call Duration</th>
                                <th style="width: 70%;">Remark</th>
                            </tr>
                        </thead>
                        <tbody id="lastfollow">
                        </tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
	
    <?php include('footer.php'); ?>
    
    <script>
        function callde(id2) {
            $.ajax({
                type: "POST",
                url: "../Superadmin/Telecalldata.php",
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
                            var html = '<tr>';
                            html += '<td style="width:15%; padding:.5rem .5rem;">';
                            html += '<input type="text" class="form-control" value="' + response.calling_date + '" disabled>';
                            html += '</td>';
                            html += '<td style="width:15%; padding:.5rem .5rem;">';
                            html += '<input type="text" class="form-control" value="' + response.Call_duration + '" disabled>';
                            html += '</td>';
                            html += '<td style="width:70%; padding:.5rem .5rem;">';
                            html += '<input type="text" class="form-control" value="' + response.descrip + ', ' + response.remark + ', ' + response.date + '" disabled>';
                            html += '</td>';
                            html += '</tr>';
                            // Append HTML markup to the container
                            $('#lastfollow').append(html);
                        });
                    }
                }
            });
        }
    </script>
    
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
    <script>
    function filterDisposition() {
        var contValue = document.getElementById('cont').value;
        var descrOptions = document.getElementById('descr').options;
        
        for (var i = 0; i < descrOptions.length; i++) {
            if (contValue === 'Yes') {
                if (descrOptions[i].classList.contains('Yes')) {
                    descrOptions[i].style.display = '';
                } else {
                    descrOptions[i].style.display = 'none';
                }
            } else if (contValue === 'No') {
                if (descrOptions[i].classList.contains('No')) {
                    descrOptions[i].style.display = '';
                } else {
                    descrOptions[i].style.display = 'none';
                }
            } else {
                descrOptions[i].style.display = '';
            }
        }
    }
    filterDisposition();
    </script>
  </body>
  <!-- END: Body-->
</html>