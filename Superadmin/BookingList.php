<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php");
    $id2=$_SESSION['username'];
    $sessionid = $_POST['project'] ?? '';
     
    $query="SELECT * FROM `Staff` WHERE username='$id2'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        { $staff_id=$row1['staff_id']; }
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
    <title>Booked List</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <!--<link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">-->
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
    .modal-header .close {
         padding: 0rem; 
        margin: -4rem -0.6rem -1rem -10px;
    }
    .abcd{
        font-weight: 700;
        color: #000c;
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
                <div class="card-header"><h4 class="card-title">Booking List</h4></div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <div class="col-3">
                            <label>Select Building</label>
                            <select name="project" class="form-control" onchange="updateSessionValue1(this.value)">
								    <option value=""></option>
								    <?php
                                        $query0="select * from Project where status='1'";
                                    	$result0=mysqli_query($con,$query0);
                                    	while($row0=mysqli_fetch_array($result0))
                                    	{
                                    		$projectname11=$row0['project_name'];
                                    		$project_id11=$row0['project_id'];
                                    		$selected = ($project_id11 == $sessionid) ? 'selected' : '';
                                    		echo '<option value="'.$project_id11.'" '.$selected.'>'.$projectname11.'</option>';
                                    	}
                                	?>
                            </select>
                        </div>
                    <p class="card-text"></p>
                    <div class="table-responsive">
	                <?php
                    $query = "SELECT * FROM `Booking` WHERE project_id='$sessionid' AND status='1' ORDER BY booking_id DESC";
                    $result = mysqli_query($con, $query);
                    
                    if (mysqli_affected_rows($con)) {
                        echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th>Edit</th>';
                        echo '<th>SrNo</th>';
                        echo '<th>Date</th>';
                        echo '<th>Flat No.(Area)</th>';
                        echo '<th>Wing</th>';
                        echo '<th>Full Name</th>';
                        echo '<th>Mobile No.</th>';
                        echo '<th>Email</th>';
                        echo '<th>Aadhar / Pan No.</th>';
                        echo '<th>Location</th>';
                        echo '<th>Show All</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';
                        $counter = 0;
                        while ($row = mysqli_fetch_array($result)) {
                            $id2 = $row['booking_id'];
                            $date = $row['date'];
                            $date1 = date('d-m-Y', strtotime($date));
                            $time = $row['time'];
                            $custid = $row['customer_id'];
                            $cpid = $row['cp_id'];
                            $projectid = $row['project_id'];
                            $srcid = $row['src_id'];
                            $closeid = $row['close_id'];
                            $flatno = $row['flat_no'];
                            $wing = $row['wing'];
                            $areause = $row['area_use'];
                            $fname1 = $row['fname1'];
                            $lname1 = $row['lname1'];
                            $mobile1 = $row['mobile1'];
                            $mobile2 = $row['mobile2'];
                            $email1 = $row['email1'];
                            $aadhar1 = $row['aadhar1'];
                            $pan1 = $row['pan1'];
                            $address1 = $row['address1'];
                            $status = $row['status'];
                             $booked = $row['booked'];
                            // Determine the background color based on the status
                            $bgColor = '';
                            if ($booked == 'Booked') {
                                $bgColor = 'background-color: lightgreen;';
                            } elseif ($booked == 'Hold') {
                                $bgColor = 'background-color: #FAE388;';
                            }
                                
                            echo '<tr class="odd gradeX" style="' . $bgColor . '">';
                            echo'<td style="text-align: -webkit-center;">
                                    <a href="#" onclick="delette('.$id2.')" name="delette" id="delette"><i class="fa fa-trash-o" style="font-size:20px;color:red"></i> &nbsp;</a>
                                    <a href="EditBookingForm.php?bookid=' . $id2 . '"> &nbsp;<i class="fa fa-edit" style="font-size:20px;color:green"></i></a>
                                </td>';
                            echo '<td>' . ++$counter . '</td>';
                            echo '<td>' . $date1 . '</td>';
                            echo '<td>' . $flatno . ' &nbsp;(' . $areause . ')</td>';
                            echo '<td>' . $wing . '</td>';
                            echo '<td>';
                            echo '<form action="BookingFormPrint.php" method="POST" style="display:inline;">';
                            echo '<input type="hidden" name="bookid" value="' . htmlspecialchars($id2, ENT_QUOTES, 'UTF-8') . '">';
                            echo '<button type="submit" style="background:none;border:none;color:blue;padding:0;">' . htmlspecialchars($fname1, ENT_QUOTES, 'UTF-8') . ' ' . htmlspecialchars($lname1, ENT_QUOTES, 'UTF-8') . '</button>';
                            echo '</form>';
                            echo '</td>';
                            echo '<td>' . $mobile1 . ' / ' . $mobile2 . '</td>';
                            echo '<td>' . $email1 . '</td>';
                            echo '<td>' . $aadhar1 . ' / ' . $pan1 . '</td>';
                            echo '<td>' . $address1 . '</td>';
                            echo '<td><a href="#" onclick="abc('.$id2.')" data-toggle="modal" data-target="#zoomIn">Show All</a></td>';
                            echo '</tr>';
                        }
                        echo '</tbody>';
                        echo '</table>';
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
		</div>
	</div>
        
    <script>
        function updateSessionValue1(value) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = window.location.href;
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'project';
            input.value = value;
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
    <script type="text/javascript">
        function delette(id){
            var r=confirm("Are you sure? You want to Delete Information?");
            if (r==true) {
            $.ajax({
            type: "POST",
            url: "../ClosingManager/deletebook.php",
                data:{id:id},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="BookingList.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });
            }
        };
    </script>
    <?php include('footer.php'); ?>
    <?php include('../popups/showbookdata.php') ?>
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