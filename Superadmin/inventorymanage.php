<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); } 
include("../db.php");
    
    $id=$_SESSION['username'];
    $buildingname = $_POST['buiname'] ?? '';
    $buildingwing = $_POST['buiwing'] ?? '';
    
  	$query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Inventory Management</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/pickers/daterange/daterangepicker.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
	<!-- END: Page CSS-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
    h4{
        text-align:center;
        color:#000;
        font-weight:800;
    }
    h3{
        color:#000;
        font-weight:800;
    }
    .col-lg-1{
        text-align:center;
        border-radius:5px;
    }
    .modal-header .close {
         padding: 0rem; 
        margin: -4rem -0.6rem -1rem -10px;
    }
    .abcd{
        font-weight: 700;
        color: #000c;
    }
    
    @media (min-width: 992px) {
        .col-lg-1 {
            flex: 0 0 6.33333%;
            max-width: 6.33333%;
        }
    }
    </style>
    
  </head>
  
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu-modern 2-columns fixed-navbar" onload="fetchWing(<?= $buildingname ?>)" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    
    <?php include('header.php'); ?> 
	
<!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        
        <section id="colors">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-header"><h3 style="text-align:center;">Building</h3></div>
                            <form method="post">
                                <div class="row" style="padding:0 30px">
                                    <div class="col-4">
                                        <label>Select Building</label>
                                        <select name="buiname" id="buiname" class="form-control" onchange="fetchWing(this.value)" required>
                                            <option value="" selected> </option>
                                            <?php
                                                $query2 = "SELECT * FROM inventery a INNER JOIN Project b ON a.building=b.project_id WHERE a.status='1' GROUP BY a.building";
                                                $result2 = mysqli_query($con, $query2);
                                                while ($row2 = mysqli_fetch_array($result2)) {
                                                    $building = $row2['building'];
                                                    $project_name = $row2['project_name'];
                                                    $selected = ($building == $buildingname) ? 'selected' : '';
                                                    echo '<option value="' . $building . '" ' . $selected . '>' . $project_name . '</option>';
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label>Select Wing</label>
                                        <select name="buiwing" id="buiwing" class="form-control" required>
                                            <?php
                                                // if (isset($_POST['buiname'])) {
                                                    $query3 = "SELECT wing FROM `inventery` WHERE building='$buildingname' AND status='1' GROUP BY wing";
                                                    $result3 = mysqli_query($con, $query3);
                                                    while ($row3 = mysqli_fetch_array($result3)) {
                                                        $wing = $row3['wing'];
                                                        $selected = ($wing == $buildingwing) ? 'selected' : '';
                                                        echo '<option value="' . $wing . '" ' . $selected . '>' . $wing . '</option>';
                                                    }
                                                // }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-4" style="align-self:end;">
                                        <button type="submit" class="btn btn-primary">Show</button>
                                    </div>
                                </div>
                            </form>
                            
                        <div class="card-body">
                            <?php if (!empty($buildingwing)) { ?>
                            <div class="card-body" id="" style="border:2px solid #000; border-bottom:none; background:aliceblue;">
                                <?php
                                $query1 = "SELECT * FROM inventery WHERE status='1' AND building='$buildingname' AND wing='$buildingwing' ORDER BY CAST(floor AS UNSIGNED) ASC"; // Numeric sorting in SQL
                                $result1 = mysqli_query($con, $query1);
                                
                                $floorFlats = array(); // Associative array to group flats by floor number
                                
                                // Group flats by floor
                                while ($row1 = mysqli_fetch_array($result1)) {
                                    $floor = $row1['floor'];
                                    $flat = $row1['flat'];
                                    $availability = $row1['availability'];
                                    $flat_type = $row1['flat_type'];
                                    $flat_area = $row1['flat_area'];
                                    $book_id = $row1['book_id'];
                                
                                    // If the floor is not yet added to the array, initialize it
                                    if (!isset($floorFlats[$floor])) {
                                        $floorFlats[$floor] = array();
                                    }
                                
                                    // Add flat details to the respective floor's array
                                    $floorFlats[$floor][] = array(
                                        'flat' => $flat,
                                        'availability' => $availability,
                                        'flat_type' => $flat_type,
                                        'flat_area' => $flat_area,
                                        'book_id' => $book_id
                                    );
                                }
                                
                                // Optionally, sort floors numerically if the SQL sorting wasn't applied
                                // ksort($floorFlats, SORT_NUMERIC);
                                
                                // Output heading for the wing if available
                                if ($building !== '' && $buildingwing !== '') {
                                    echo '<h3 style="text-align:center">( ' . $buildingwing . ' )</h3>';
                                    echo '<hr>';
                                }
                                
                                // Iterate over the grouped flats by floor
                                foreach ($floorFlats as $floor => $flats) {
                                    // Display the floor header
                                    echo '<h3 style="text-align:center">' . $floor . ' Floor</h3>';
                                    echo '<div class="row" style="place-content:center; gap:10px">';
                                
                                    // Display flats for the current floor
                                    foreach ($flats as $flatData) {
                                        $flat = $flatData['flat'];
                                        $availability = $flatData['availability'];
                                        $flat_type = $flatData['flat_type'];
                                        $flat_area = $flatData['flat_area'];
                                        $book_id = $flatData['book_id'];
                                        
                                        if ($availability != '') {
                                            // Flat is booked, green background
                                            echo '<div class="col-lg-1 mb-3 col-3" style="background:lightgreen;">
                                                    <a href="#" onclick="abc(' . $book_id . ')" data-toggle="modal" data-target="#zoomIn">
                                                        <h4>' . $flat . '</h4>
                                                        <img src="../app-assets/win.png" style="width:35px">
                                                    </a>
                                                </div>';
                                        } else {
                                            // Flat is available, blue background
                                            echo '<div class="col-lg-1 mb-3 col-3" style="background:lightblue;" data-toggle="tooltip" data-placement="top" title="Area : ' . $flat_area . ' / Flat Type : ' . $flat_type . '">
                                                    <h4>' . $flat . '</h4>
                                                    <img src="../app-assets/win.png" style="width:35px">
                                                </div>';
                                        }
                                    }
                                    
                                    echo '</div>'; // End of the row for the current floor
                                }
                                ?>
                            </div>
                            <!--<a href="#" onclick="abc('.$bookid.');xyz('.$bookid.');tele('.$bookid.')" data-toggle="modal" data-target="#zoomIn"></a>-->
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
    </div>
    </div>
    </div>
    <!-- END: Content-->
    
    <?php include('footer.php'); ?>
    <?php include('../popups/showbookdata.php') ?>
    <script>
        function Updtethis(){
            var bookingid = document.getElementById('bookingid0').value;
            var flatno0=document.getElementById('flatno0').value;
            var wing0=document.getElementById('wing0').value;
            var flattype0=document.getElementById('flattype0').value;
            var projectname0=document.getElementById('projectname0').value;
            var customerid0=document.getElementById('customer_id0').value;
            
                $.ajax({
                type: "POST",
                url: "UpdateBookingForm.php",
                data:{flatno0:flatno0,wing0:wing0,flattype0:flattype0,projectname0:projectname0,customerid0:customerid0,bookingid:bookingid},
                        })
                        .done(function(data){
                    window.location.reload();
                    })
                    .fail(function(){
                    alert("Oops!!");
                });
            };
    </script>
    
    <script type="text/javascript">
        function delette(id){
           var r=confirm("Are you sure? You want to Delete Information?");
            if (r==true) {
            var tablename = "inventery";
                $.ajax({
                type: "POST",
                url: "delete.php",
                    data:{id:id,tablename:tablename},
                })
                .done(function(data){
                 var response = $.parseJSON(data);
                 console.log(data);
                    window.location="BuildingOverView.php";
                    alert("Your Details Deleted SuccessFully");
                    })
                    .fail(function(){
                    alert("Oops!!");
                });          
            }
        };
    </script>
    <script>
        function fetchWing(buildingName) {
            $.ajax({
                url: 'fetch_wings.php',
                method: 'POST',
                data: {building: buildingName},
                success: function(response) {
                    $('#buiwing').html(response);
                }
            });
        }
    </script>
    <script>
        $(function () {
          $('[data-toggle="tooltip"]').tooltip()
        })
    </script>
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/daterange/daterangepicker.js"></script>
    <script src="../app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
    <script src="../app-assets/vendors/js/forms/extended/inputmask/jquery.inputmask.bundle.min.js"></script>
    <script src="../app-assets/js/scripts/forms/extended/form-inputmask.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/forms/icheck/icheck.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/vendors/js/extensions/jquery.steps.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js"></script>
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/vendors/js/forms/repeater/jquery.repeater.min.js"></script>
    <!-- BEGIN: Page JS-->
     <script src="../app-assets/js/scripts/tables/datatables/datatable-basic.min.js"></script>
	 <script src="../app-assets/js/scripts/pages/invoice-template.min.js"></script>
    <!-- END: Page JS-->
    <script src="../app-assets/vendors/js/pickers/miniColors/jquery.minicolors.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/spectrum/spectrum.js"></script>
    <script src="../app-assets/js/scripts/pickers/colorpicker/picker-color.min.js"></script>
    <script src="../app-assets/js/scripts/forms/form-repeater.min.js"></script>
    <!-------excel shett---->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/js/scripts/tables/datatables/datatable-advanced.min.js"></script>
    <script src="../app-assets/js/scripts/forms/wizard-steps.min.js"></script>
    <!-------excel shett---->

  </body>
</html>