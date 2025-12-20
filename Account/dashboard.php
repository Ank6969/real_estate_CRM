<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $que="SELECT * FROM `Project` WHERE project_id='$sessionprojectid'";
    $resu=mysqli_query($con,$que);
    while($ro=mysqli_fetch_array($resu))
    { $pro_name=$ro['project_name']; }
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $staff_id=$row1['staff_id']; }
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    $query2 = "SELECT COUNT(*) AS totalCount FROM `inventery` WHERE availability='' AND status='1' AND building='$sessionprojectid'";
    $result2 = mysqli_query($con, $query2);
    $row2 = mysqli_fetch_assoc($result2);
    $availableCount = $row2['totalCount'];
    
    $query3 = "SELECT COUNT(*) AS totalnotCount FROM `inventery` WHERE availability!='' AND status='1' AND building='$sessionprojectid'";
    $result3 = mysqli_query($con, $query3);
    $row3 = mysqli_fetch_assoc($result3);
    $notavailableCount = $row3['totalnotCount'];
    
    $query4 = "SELECT * FROM payment WHERE status='1' AND proid='$sessionprojectid'";
    $result4 = mysqli_query($con, $query4);
    $totalpay = 0;
    $totalpack = 0;
    
    while ($row4 = mysqli_fetch_assoc($result4)) {
        $pay = (float) $row4['pay'];
        $pack2 = (float) $row4['pack2'];
        $totalpay += $pay;
        $totalpack += $pack2;
        $totalreceived = $totalpack - $totalpay;
    }
    
    // Format each value separately
    $totalpayFormatted = formatIndianNumber($totalpay);
    $totalreceivedFormatted = formatIndianNumber($totalreceived);
    
    function formatIndianNumber($num) {
        $num = (string)$num;
        $decimal = '';
        if (strpos($num, '.') !== false) {
            list($num, $decimal) = explode('.', $num, 2);
            $decimal = '.' . $decimal;
        }
        $lastThree = substr($num, -3);
        $rest = substr($num, 0, -3);
        if($rest != '') {
            $rest = preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest);
        }
        return $rest . ',' . $lastThree . $decimal;
    }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Account Dashboard</title>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    @media only screen and (max-width:676px){
        .mobileview{
            display:block!important;
            margin-top:10px;
        }
        .card-body{
            padding:0.4rem;
        }
    }
    @media only screen and (min-width:676px){
        .mobileview{
            display:none!important;
        }
    }
    .table-container {
        height: 500px;
        overflow-y: auto;
    }
    .text-white {
        color: rgb(50 61 81)!important;
    }
    a {
         text-decoration: none;
      }
      .zone {
         width: 100%;
      }
      .zone .classic .area.available {
         border-radius: 4px;
      }
      .area.available p.areavailability {
         text-transform: uppercase;
      }
      .zone a {
         position: relative;
      }
      .zone {
         height: calc(3px*15);
         position: relative;
         justify-content: center;
         display: flex;
      }
      .basic .area {
         margin-bottom: 8px;
      }
      .area {
         display: flex;
         align-items: center;
         justify-content: center;
         color: #000;
         cursor: pointer;
         position: relative;
         transition: .4s;
      }
      .x3x2 {
         width: calc(15px*3);
         height: calc(15px*2);
      }
      .basic.firstarea {
         left: 0;
      }
      .basic.secondarea {
         right: 0;
      }
      .zone>div {
         position: absolute;
      }
      .basic {
         top: 11%;
      }
      .classic.firstarea {
         bottom: 0;
         display: flex;
         left: 0;
         right: 0;
         width: fit-content;
         margin: auto;
      }
      .classic.firstarea .area {
         margin-right: 5px;
      }
      .premium .area {
         margin-right: 15px;
      }
      .x35x3 {
            width: calc(15px* 3.5);
            height: calc(13px* 3);
            border: 1px solid #000;
            border-radius: 5px;
      }
      .premium.firstarea {
         display: flex;
         width: -webkit-fill-available;
      }
      .bars.firstarea {
         left: 5%;
      }
      .tooltip {
         opacity: 0;
         color: white;
         position: absolute;
         padding: .5rem 1rem;
         background-color: #d2ab2b;
         white-space: nowrap;
         font-weight: 700;
         border-radius: .5rem;
         pointer-events: none;
         transition: .3s;
         text-align: center;
         box-shadow: 0 0 10px 0 black;
      }
      p.areavailability {
         text-transform: uppercase;
      }
      .tooltip-right {
         right: 0;
         transform: translateX(100%);
      }
      .tooltip-top {
         top: -2.25rem;
         left: 50%;
         transform: translateX(-50%);
      }
      .tooltip-top:after {
         left: 50%;
         transform: translate(-50%, 50%) rotate(45deg);
         bottom: 1px;
      }
      .area:hover .tooltip-top {
         top: -4.5rem;
      }
      .tooltip::after {
         content: '';
         position: absolute;
         width: 12px;
         height: 12px;
         background-color: #d2ab2b;
         border-radius: 3px;
      }
      .area:hover .tooltip {
         opacity: 1;
      }
      .area .tooltip p {
         margin: 0;
      }
      .area .tooltip .areaname:after {
         content: '';
         margin: 10px auto;
         transition: .6s;
         height: 1px;
         width: 0;
         background: white;
         display: block;
         box-shadow: 0 0 2px 0 white;
      }
      .area:hover .tooltip .areaname:after {
         width: 76%;
      }
      .area.available span {
         transition: .4s;
      }
      .acti{
          border: 5px solid #d2ab2b;
      }
      .d-flex{
            place-content: center;
      }
      .x3x2:before{
            content: "";
            position: absolute;
            width: 75%;
            height: 75%;
            top: 1px;
            left: 50%;
            transform: translate(-50%, 0%);
            background: rgba(255 255 255 / 17%);
            border-radius: 3px;
      }
</style>
  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content" style="overflow-x:inherit;">
        <div style="text-align:center;" class="mobileview"> <img src="<?= $project_image ?>" style="width:64px; height=64px;"></div>
        <div class="content-overlay"></div>
        <div class="content-wrapper" style="padding: 1rem 1.6rem 0;">
            <div class="content-header row"></div>
            <div class="content-body">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        <div class="card p-1">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                <h3 class="text-center" style="color:#d2ab2b; font-weight:700; border-bottom:1px solid;">Wings</h3>
                            </div>
                            <div class="zone">
                                <div class="premium firstarea">
                                    <?php
                                        $query10 = "SELECT * FROM inventery where status='1' and building='$sessionprojectid' group by wing";
                                        $result10 = mysqli_query($con, $query10);
                                        $count = 0;
                                        while ($row10 = mysqli_fetch_array($result10)) {
                                            $count++;
                                            $sty = ($count !== 1) ? '' : 'acti';
                                            $wing = $row10['wing'];
                                            echo '<div class="area available x35x3 '.$sty.'" onclick="showSection(\''.$wing.'\')"><span>'.$wing.'</span></div>';
                                        }
                                    ?>
                                </div>
                            </div>
                            
                            <?php
                            $queryw = "SELECT * FROM inventery where status='1' and building='$sessionprojectid' group by wing";
                            $resultw = mysqli_query($con, $queryw);
                            $counter = 0; // Initialize counter
                            
                            while ($roww = mysqli_fetch_array($resultw)) {
                                $wingw = $roww['wing'];
                                $counter++;
                                $style = ($counter === 1) ? '' : 'style="display:none;"';
                            ?>  
                                <div id="<?php echo $wingw ?>" <?php echo $style; ?>>
                                    <?php
                                        $querw = "SELECT * FROM inventery where status='1' and wing='$wingw' group by wing";
                                        $resulw = mysqli_query($con, $querw);
                                        while ($row = mysqli_fetch_array($resulw)) {
                                        $wing121 = $row['wing'];
                                        
                                    $query1 = "SELECT a.cust_id, a.book_id, a.building, a.wing, a.floor, a.flat, a.flat_type, a.flat_area, a.usable_area, a.availability, b.fname1, b.lname1, b.unitcost 
                                           FROM inventery a 
                                           LEFT JOIN Booking b ON a.book_id = b.booking_id AND b.status = '1'
                                           WHERE a.status = '1' AND a.wing = '$wing121' AND a.building = '$sessionprojectid'";
                                    $result1 = mysqli_query($con, $query1);
                                    $floorFlats = array();
                                    while ($row1 = mysqli_fetch_array($result1)) {
                                        $cust_id = $row1['cust_id'];
                                        $book_id = $row1['book_id'];
                                        $building = $row1['building'];
                                        $wing = $row1['wing'];
                                        $floor = $row1['floor'];
                                        $flat = $row1['flat'];
                                        $flat_type = $row1['flat_type'];
                                        $flat_area = $row1['flat_area'];
                                        $usable_area = $row1['usable_area'];
                                        $availability = $row1['availability'];
                                        $fname1 = $row1['fname1'];
                                        $lname1 = $row1['lname1'];
                                        $unitcost = $row1['unitcost'];
                                        
                                        if (!isset($floorFlats[$floor])) {
                                            // Initialize the floor array if it doesn't exist
                                            $floorFlats[$floor] = array();
                                        }
                                        
                                        // Add the flat to the respective floor array
                                        $floorFlats[$floor][] = array(
                                            'bookid' => $book_id,
                                            'flat' => $flat,
                                            'availability' => $availability,
                                            'flatarea' => $flat_area,
                                            'flattype' => $flat_type,
                                            'fname1' => $fname1,
                                            'lname1' => $lname1,
                                            'unitcost' => $unitcost
                                            
                                        );
                                    }
                                    // Iterate over the floor flats array
                                    foreach ($floorFlats as $floor => $flats) {
                                        echo '<div class="zone">
                                        <div class="classic firstarea">';
                                        foreach ($flats as $flatData) {
                                            $bookid = $flatData['bookid'];
                                            $flat = $flatData['flat'];
                                            $availability = $flatData['availability'];
                                            $flatarea = $flatData['flatarea'];
                                            $flattype = $flatData['flattype'];
                                            $fname1 = $flatData['fname1'];
                                            $lname1 = $flatData['lname1'];
                                            $unitcost = $flatData['unitcost'];
                                            
                                            if ($availability != '') {
                                                echo '<a href="showalldetails.php?bookid='.$bookid.'" class="modal__reserve dop-form">
                                                    <div class="area available x3x2" style="background-color:#ff00008f;">
                                                      <span>' . $flat . '</span>
                                                      <div class="tooltip tooltip-top">
                                                        <p class="areaname">'.$fname1.' '.$lname1.' ( '.$unitcost.' )</p>
                                                        <p class="areavailability">'.$availability.'</p>
                                                      </div>
                                                    </div>
                                                  </a>';
                                            } else if ($availability == '') {
                                                echo '<a href="#" class="modal__reserve dop-form">
                                                        <div class="area available x3x2" style="background-color:#00ff2480;">
                                                            <span>' . $flat . '</span>
                                                        </div>
                                                    </a>';
                                            }
                                        }
                                        echo '</div>
                                        </div>';
                                    } }
                                    ?>
                                <!--echo '<a href="#" onclick="abc('.$bookid.')" data-toggle="modal" data-target="#zoomIn" data-bs-toggle="modal" data-bs-target="#exampleModal" class="modal__reserve dop-form">-->
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    
                    <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                        <div class="card p-1">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                    <h3 class="text-center" style="color:#d2ab2b; font-weight:700; border-bottom:1px solid;"><?php echo $pro_name ?></h3>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-6">
                                    <div class="card-content">
                                        <a href="#">
                                            <div class="card-body">
                                                <div class="media d-flex">
                                                    <div class="align-self-center text-center">
                                                        <p class="text-dark text-bold-600">Total Flats Available</p>
                                                        <h3 class="text-success text-bold-600" id="Tvisitcount"><?php echo $availableCount ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-6">
                                    <div class="card-content">
                                        <a href="#">
                                            <div class="card-body">
                                                <div class="media d-flex">
                                                    <div class="align-self-center text-center">
                                                        <p class="text-dark text-bold-600">Total Flats Sold</p>
                                                        <h3 class="text-danger text-bold-600" id="Tvisitcount"><?php echo $notavailableCount ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-6">
                                    <div class="card-content">
                                        <a href="#">
                                            <div class="card-body">
                                                <div class="media d-flex">
                                                    <div class="align-self-center text-center">
                                                        <p class="text-dark text-bold-600">Total Payment Received</p>
                                                        <h3 class="text-success text-bold-600" id="Tvisitcount">₹ <?php echo $totalpayFormatted ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-6">
                                    <div class="card-content">
                                        <a href="#">
                                            <div class="card-body">
                                                <div class="media d-flex">
                                                    <div class="align-self-center text-center">
                                                        <p class="text-dark text-bold-600">Total Payment Pending</p>
                                                        <h3 class="text-danger text-bold-600" id="Tvisitcount">₹ <?php echo $totalreceivedFormatted ?></h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card p-1">
                            <div class="card-header card-header-transparent py-20">
                                <div class="btn-group">
                                    <a href="#" class="text-body blue-grey-700">Amount Month Wise</a>
                                </div>
                                <div class="nav nav-pills nav-pills-rounded chart-action float-right btn-group" role="group">
                                    <select id="monthsDropdown" class="form-control" style="height: auto!important">
                                        <?php
                                        $currentMonth = date('n');
                                        $currentYear = date('Y');
                                        
                                        for ($i = 0; $i < 12; $i++) {
                                            $month = $currentMonth - $i;
                                            $year = $currentYear;
                                            if ($month <= 0) {
                                                $month += 12;
                                                $year--;
                                            }
                                            $optionText = date('F Y', mktime(0, 0, 0, $month, 1, $year));
                                            $optionValue = $month . '-' . $year;
                                            echo "<option value=\"$optionValue\">$optionText</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <center><h4 style="font-weight:bold" id="totalmonthearned"></h4></center>
                            <div>
                                <canvas id="barChart" style="height:300px!important"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
    </div>
    
    <?php include('footer.php'); ?>
    
    <script>
        function showSection(sectionId) {
            // Hide all sections
            var allSections = document.querySelectorAll('.col-xl-6 > .card > div[id]'); // Select all divs with an id inside .col-xl-6
            allSections.forEach(function(section) {
                section.style.display = 'none'; // Hide each section
                section.classList.remove('acti'); // Remove active class from all sections
            });
            
            // Show the selected section
            var selectedSection = document.getElementById(sectionId);
            if (selectedSection) {
                selectedSection.style.display = 'block'; // Display the selected section
                // selectedSection.classList.add('acti'); // Add active class to the clicked section
            }
            
            // Optional: Update the appearance of the clicked "wing" button
            var allWingButtons = document.querySelectorAll('.area'); // Assuming buttons have the class 'area'
            allWingButtons.forEach(function(button) {
                button.classList.remove('acti'); // Remove active class from all buttons
            });
            
            var activeWingButton = document.querySelector('.area[onclick="showSection(\'' + sectionId + '\')"]');
            if (activeWingButton) {
                activeWingButton.classList.add('acti'); // Add active class to the clicked button
            }
        }
        
        // Modal event listener
        document.addEventListener("DOMContentLoaded", function() {
            var exampleModal = document.getElementById('exampleModal');
            
            if (exampleModal) {
                exampleModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var header = button.getAttribute('data-bs-sponsortitle');
                    var input = button.getAttribute('data-dops');
                    var modalTitle = exampleModal.querySelector('.modal-title');
                    var modalBodyInput = exampleModal.querySelector('#chosenArea');
                    modalTitle.textContent = header;
                    modalBodyInput.value = input;
                });
            }
        });
    </script>
    
    <script>
    // Initial chart configuration
    const config = {
        type: 'bar',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5'],
            datasets: [{
                label: 'Amount',
                backgroundColor: '#d2ab2b',
                borderColor: 'rgba(0, 0, 0, 1)',
                borderWidth: 1,
                data: [], // Placeholder for dynamic data
            }]
        },
        options: {
            scales: {
                x: {
                    display: true,
                    title: {
                        display: true
                    }
                },
                y: {
                    display: true,
                    title: {
                        display: true,
                        text: 'Sales - ₹'
                    }
                }
            }
        }
    };
    
    // Create the chart with initial configuration
    var myChart = new Chart(
        document.getElementById('barChart'),
        config
    );
    
    // Function to update the chart based on the selected month
    function updateChart(selectedMonth) {
        var project = <?php echo $sessionprojectid ?>;
        $.ajax({
            url: 'getamount.php',
            type: 'GET',
            data: { month: selectedMonth, project:project },
            success: function(response) {
                try {
                    var jsonData = JSON.parse(response);
                    
                    // Display total month earnings
                    var totalEarnings = jsonData[5]; // This is the last value in the array
                    $('#totalmonthearned').html('₹ ' + totalEarnings);
                    
                    // Update the chart with weekly data (first 5 values)
                    myChart.data.datasets[0].data = jsonData.slice(0, 5); 
                    myChart.update();
                } catch (error) {
                    console.error("Error parsing JSON response:", error);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX request failed:", error);
            }
        });
    }
    
    // Event listener for dropdown change
    document.getElementById('monthsDropdown').addEventListener('change', function() {
        var selectedMonth = this.value;
        updateChart(selectedMonth);
    });
    
    // Initial chart update with the default selected month
    var selectedMonth = document.getElementById('monthsDropdown').value;
    updateChart(selectedMonth);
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
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>