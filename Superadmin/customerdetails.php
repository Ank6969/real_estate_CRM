<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include('../db.php');

    $urlid = $_GET['id'];
    
    $query = "Select projectid from Customer_Details where id='$urlid'";
        $result=mysqli_query($con,$query);
        while($row=mysqli_fetch_array($result))
        {
        $projectid=$row['projectid'];
        }
    $query1="SELECT * FROM `logo`";
        $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
        }
        
    $query2="SELECT * FROM `Customer_Details` where status='1' and id='$urlid' order by id DESC";
        $result2=mysqli_query($con,$query2);
        while($row2=mysqli_fetch_array($result2))
        {
            $cusid=$row2['id'];
            $vidate=$row2['visit_date'];
            $phone=$row2['mobile'];
            $time=$row2['visit_time'];
            $fname=$row2['fname'];
            $lname=$row2['lname'];   
            $customervisit=$row2['customervisit']; 
            $phone=$row2['mobile'];
            $email=$row2['email'];
            $resaddress=$row2['resaddress'];
            $age=$row2['age'];
            $visitthr=$row2['visit'];
            $cpid=$row2['cpid'];
            $sourceid=$row2['sourceid'];
            $receptionid=$row2['receptionid'];
            $closingid=$row2['closingid'];
            $teleid=$row2['teleid'];
            $Teledataid=$row2['Teledata_id'];
        }
    $query3="SELECT * FROM `Staff` where status='1' and staff_id='$receptionid'";
        $result3=mysqli_query($con,$query3);
        while($row3=mysqli_fetch_array($result3))
        {
        $recepname=$row3['fullname'];
        }
    $query4="SELECT * FROM `Staff` where status='1' and staff_id='$closingid'";
        $result4=mysqli_query($con,$query4);
        while($row4=mysqli_fetch_array($result4))
        {
        $closname=$row4['fullname'];
        }
    $query5="SELECT * FROM `Staff` where status='1' and staff_id='$teleid'";
        $result5=mysqli_query($con,$query5);
        while($row5=mysqli_fetch_array($result5))
        {
        $telename=$row5['fullname'];
        }
    $query6="SELECT a.name, a.mobile, b.fullname FROM CP_Details a INNER JOIN Staff b ON a.Sourcing_ID=b.staff_id where a.status='1' and a.id='$cpid'";
        $result6=mysqli_query($con,$query6);
        while($row6=mysqli_fetch_array($result6))
        {
        $cpname=$row6['name'];
        $cpmobile=$row6['mobile'];
        $sourcename=$row6['fullname'];
        }
    $query7="SELECT * FROM Booking where status='1' and customer_id='$urlid'";
        $result7=mysqli_query($con,$query7);
        while($row7=mysqli_fetch_array($result7))
        {
        $bookingid =$row7['booking_id '];
        $bookingdate=$row7['date'];
        $bookingwing=$row7['wing'];
        $bookingno=$row7['flat_no'];
        $bookingtype=$row7['flat_type'];
        $bookingstatus=$row7['booked'];
        }
?>
<!doctype html>
<html lang="en" dir="ltr">
	<head>
		<!-- META DATA -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<!-- FAVICON -->
		<link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>" />
		<!-- TITLE -->
		<title>Customer Booked Form</title>
		<!-- BOOTSTRAP CSS -->
	</head>
<style>
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 100%;
      margin: 0 auto;
      padding: 20px;
    }
    .content-table {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
    }
    .content-table thead tr {
      /* background-color: #a7a9ad; */
      color: #000;
      text-align: Center;
      font-weight: bold;
    }
    .content-table th,
    .content-table td {
      padding: 12px 15px;
    }
    /* Conetent Table 1 */
    .content-table1 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table1 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table1 th,
    .content-table1 td {
        padding: 12px 15px;
    }
    /* Content_table2 */
    .content-table2 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table2 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table2 th,
    .content-table2 td {
        padding: 12px 15px;
    }
    /*Content_table3 */
    .content-table3 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table3 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table3 th,
    .content-table3 td {
        padding: 6px 15px;
    }
    /* Content_table4 */
    .content-table4 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table4 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table4 th,
    .content-table4 td {
        padding: 12px 15px;
    }
    /* Content_table5 */
    .content-table5 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table5 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table5 th,
    .content-table5 td {
        padding: 12px 15px;
    }
    /*Content_table6 */
    .content-table6 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table6 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table6 th,
    .content-table6 td {
        padding: 12px 15px;
    }
    /* Content_table7 */
    .content-table7 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table7 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table7 th,
    .content-table7 td {
        padding: 12px 15px;
    }
    /* Content_table8*/
    .content-table8 {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      font-size: 0.9em;
      border-radius: 5px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 0 50px rgba(0, 0, 0, 0.15);
    }
    .content-table8 thead tr {
        background-color: #a7a9ad;
        color: #000;
        text-align: left;
        font-weight: bold;
        text-align: center;
    }
    .content-table8 th,
    .content-table8 td {
        padding: 12px 15px;
    }
    .card-body{
        width:100%;
    }
    /* Responsive Styles for Portrait Orientation */
    @media only screen and (max-width: 600px) and (orientation: portrait) {
    .content-table,.content-table1,
    .content-table2,.content-table3,.content-table4,.content-table5,.content-table6,.content-table7,.content-table8 {
      font-size: 0.8em;
    }

    .content-table th,
    .content-table td,
    .content-table1 th,
    .content-table1 td, .content-table2 th,
    .content-table2 td.content-table3 th,
    .content-table3 td ,.content-table4 th,
    .content-table4 td,
    .content-table5 th,
    .content-table5 td,.content-table6 th,
    .content-table6 td,.content-table7 th,
    .content-table7 td,.content-table8 th,
    .content-table8 td{
      padding: 5px 8px;
    }
    .content-table thead,.content-table3 thead ,.content-table5 thead ,.content-table4 thead ,
    .content-table1 thead,.content-table2 thead,.content-table6 thead ,.content-table7 thead ,.content-table8 thead   {
      display: none;
    }
    .content-table tbody tr,.content-table3 tbody tr ,.content-table4 tbody tr ,.content-table5 tbody tr ,
    .content-table1 tbody tr,.content-table2 tbody tr,.content-table6 tbody tr,.content-table7 tbody tr,.content-table8 tbody tr  {
      display: block;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }
    .content-table td, .content-table3 td, .content-table4 td, .content-table5 td,.content-table8 td,
    .content-table1 td, .content-table2 td, .content-table6 td, .content-table7 td{
      display: block;
      font-size: 0.8em;
      text-align: center;
    }
    .content-table td::before, .content-table3 td::before,.content-table8 td::before
    .content-table1 td::before,  .content-table2 td::before ,  .content-table4 td::before,  .content-table5 td::before {
      content: attr(data-label);
      float: left;
      font-weight: bold;
      text-align: center;
    }
  }
/* Print Styles */
@media print {
  .container {
    padding: 0;
    margin: 0;
    width: 100%;
  }

  .content-table {
    font-size: 0.8em;
  }

  .content-table th,
  .content-table td {
    padding: 8px 10px;
  }

  .content-table thead tr {
    /* background-color: #a7a9ad; */
    color: #000;
    text-align: center;
    font-weight: bold;
  }

  .content-table tbody tr {
    page-break-inside: avoid;
  }

  .content-table td::before {
    display: none;
  }
  .row1.print-button {
      display: none;
    }
}

@media only screen and (max-width: 760px) and (max-device-width: 768px) {
  /* Force table to not be like tables anymore */
  .container .row1.img{
  height: 10px;
  width: 10px;
}
  .content-table, thead, tbody, th, td, tr {
    display: block;
  }
  /* Hide table headers (but not display: none;, for accessibility) */
  .content-table thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table tr {
    margin: 0 0 1rem 0;
  }
  .content-table tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table td {
    /* Behave  like a "row" */
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table td:before {
    /* Now like a table header */
    position: absolute;
    /* Top/left values mimic padding */
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
  .content-table1, thead, tbody, th, td, tr {
    display: block;
  }
  /*Table 1*/
  .content-table1 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table1 tr {
    margin: 0 0 1rem 0;
  }
  .content-table1 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table1 td {
    /* Behave  like a "row" */
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table1 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
    /*Table 2*/
    .content-table2 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table2 tr {
    margin: 0 0 1rem 0;
  }
  .content-table2 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table2 td {
    /* Behave  like a "row" */
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table2 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
      /*Table 3*/
.content-table3 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table3 tr {
    margin: 0 0 1rem 0;
  }
  .content-table3 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table3 td {
    /* Behave  like a "row" */
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table3 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
.content-table4 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table4 tr {
    margin: 0 0 1rem 0;
  }
  .content-table4 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table4 td {
    /* Behave  like a "row" */
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table4 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
.content-table5 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table5 tr {
    margin: 0 0 1rem 0;
  }
  .content-table5 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table5 td {

    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table5 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
.content-table6 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table6 tr {
    margin: 0 0 1rem 0;
  }
  .content-table6 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table6 td {
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table6 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
         /*Table 7*/
.content-table7 thead tr {
    position: absolute;
    top: -9999px; 
    left: -9999px;
  }
  .content-table7 tr {
    margin: 0 0 1rem 0;
  }
  .content-table7 tr:nth-child(odd) {
    background: #ccc;
  }
  .content-table7 td {

    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%;
  }
  .content-table7 td:before {
    position: absolute;
    top: 4px;
    left: 6px;
    width: 45%;
    padding-right: 10px;
    white-space: nowrap;
  }
   /*Table 8*/
    .content-table8 thead tr {
        position: absolute;
        top: -9999px; 
        left: -9999px;
      }
      .content-table8 tr {
        margin: 0 0 1rem 0;
      }
      .content-table8 tr:nth-child(odd) {
        background: #ccc;
      }
      .content-table8 td {
        border: none;
        border-bottom: 1px solid #eee;
        position: relative;
        padding-left: 50%;
      }
      .content-table8 td:before {
        position: absolute;
        top: 4px;
        left: 6px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
      }
    }
    hr{
      border-top: 1px dashed #000;
    }
    fieldset{
      border: 1px solid rgb(0,0,0);
      width: 60%;
      margin:auto;
    }
    @media (max-width: 767px) {
        /* Styles for mobile devices */
        .row {
            display: flex;
            flex-direction: column;
        }
        .row > div {
            height: auto;
        }
        .row img {
            display: block;
            margin: 15px auto;
        }
        .row span {
            text-align: center;
            display: block;
            margin: 5px 0;
        }
        .row div {
            float: none;
            margin: 0;
        }
        fieldset{
            width:100%!important;
        }
    }
</style>

	<body class="app sidebar-mini ltr light-mode">
		<!-- PAGE -->
		<div class="page">
			<div class="page-main">
				<div class="main-content mt-0" >
					<div class="side-app" >
						<!-- CONTAINER -->
						<div class="main-container container-fluid" >
                            <div class="container">
							<!-- PAGE-HEADER -->
                                <fieldset>
        							<div class="page-header">
                                        <div class="page-header">
                                            <h1 class="page-title" style="font-size: 20px; text-align:center;background-color:#b8a120;color:#fff;height:29px;margin:0">Client Details</h1>
                                        </div>
        							</div>
        							<!-- PAGE-HEADER END -->
        							<div class="row1">
        								<div class="col-md-12">
        									<div class="card">
        										<div class="card-body">
        											<div class="row">
        												<div style="height:120px; background: #a7a9ad;">
        													<div class="img1" style="text-align:-webkit-center;">
        													    <?php
                                                                    $query = "Select * from Project where project_id='$projectid'";
                                                                    $result=mysqli_query($con,$query);
                                                                    while($row=mysqli_fetch_array($result))
                                                                    {
                                                                        $projectlogo=$row['project_logo'];
                                                                    }
                                                                ?>
                                                                <img src="<?= $projectlogo ?>" width="100" style="margin-top:15px;"/>
                                                                <br/>
                                                            </div>
        												</div>
        											</div>
                                                    <table class="content-table">
                                                        <thead>
                                                            <tr>
                                                                <th>Date</th>
                                                                <th>Customer ID</th>
                                                                <th>Visit</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td><?= $vidate ?></td>
                                                                <td><?= $cusid ?></td>
                                                                <td><?= $visitthr ?></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                    <hr>
                                                    <legend style="text-align: left; color:#000; height:25px;font-weight:bold;font-size:19px;">Applicant Details:-</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <table class="content-table1">
                                                            <thead>
                                                                <tr>
                                                                    <th>First Name</th>
                                                                    <th>Last Name</th>
                                                                    <th>Email Address</th>
                                                                    <th>Mobile No</th>
                                                                    <th>Age Group</th>
                                                                    <th>Location</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?= $fname ?></td>
                                                                    <td><?= $lname ?></td>
                                                                    <td><?= $email ?></td>
                                                                    <td><?= $phone ?></td>
                                                                    <td><?= $age ?></td>
                                                                    <td><?= $resaddress ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <hr>
                                                    <legend style="text-align: left; color:#000; height:25px;font-weight:bold;font-size:19px;"> Follow up Details:-</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <table class="content-table8">
                                                            <thead>
                                                                <tr>
                                                                    <th>Receptionist</th>
                                                                    <th>Closing Manager</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?= $recepname ?></td>
                                                                    <td><?= $closname ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <?php
                                                        $queryf="SELECT * FROM Followup_Details where status='1' and visitorid='$urlid'";
                                                        $resultf=mysqli_query($con,$queryf);
                                                        $foll_countf = mysqli_num_rows($resultf);
                                                        if($foll_countf > 0){
                                                        if(mysqli_affected_rows($con))
                                                        {
                                                            echo'<table class="content-table3">';
                                                            echo'<thead>';
                                                            echo'<tr>';
                                                            echo'<th>No.</th>';
                                                            echo'<th>Call Date</th>';
                                                            echo'<th>Time</th>';
                                                            echo'<th>Remark</th>';
                                                            echo'</tr>';
                                                            echo'</thead>';
                                                            echo'<tbody>';
                                                            $counterf = 0;
                                                            while($rowf=mysqli_fetch_array($resultf))
                                                            {
                                                            $calldate=$rowf['todaydate'];
                                                            $calltime=$rowf['time'];
                                                            $decp=$rowf['followup_desc'];
                                                            echo '<tr>';
                                                            echo '<td>'. ++$counterf.'</td>';
                                                            echo '<td>'. $calldate.'</td>';
                                                            echo '<td>'.$calltime.'</td>';
                                                            echo '<td>'.$decp.'</td>';
                                                            echo '</tr>';
                                                            }
                                                            echo  '</tbody>';
                                                            echo '</table>';
                                                        }
                                                        }
                                                        ?>
                                                    </div>
                                                    <hr>
                                                    <?php if($telename !='') { ?>
                                                    <legend style="text-align:left; color:#000; height:25px;font-weight:bold;font-size:19px;"> Telecaller Details:-</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <table class="content-table8">
                                                            <thead>
                                                                <tr>
                                                                    <th>Telecaller</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?= $telename ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <?php
                                                        $queryt="SELECT * FROM Callback_details where status='1' and Teledata_id='$Teledataid'";
                                                        $resultt=mysqli_query($con,$queryt);
                                                        $foll_countt = mysqli_num_rows($resultt);
                                                        if($foll_countt > 0){
                                                        if(mysqli_affected_rows($con))
                                                        {
                                                            echo'<table class="content-table3">';
                                                            echo'<thead>';
                                                            echo'<tr>';
                                                            echo'<th>No.</th>';
                                                            echo'<th>Call Date</th>';
                                                            echo'<th>Time</th>';
                                                            echo'<th>Description</th>';
                                                            echo'<th>Remark</th>';
                                                            echo'</tr>';
                                                            echo'</thead>';
                                                            echo'<tbody>';
                                                            $countert = 0;
                                                            while($rowt=mysqli_fetch_array($resultt))
                                                            {
                                                            $calling_date=$rowt['calling_date'];
                                                            $Call_duration=$rowt['Call_duration'];
                                                            $descrip=$rowt['descrip'];
                                                            $remark=$rowt['remark'];
                                                            echo '<tr>';
                                                            echo '<td>'. ++$countert.'</td>';
                                                            echo '<td>'. $calling_date.'</td>';
                                                            echo '<td>'.$Call_duration.'</td>';
                                                            echo '<td>'.$descrip.'</td>';
                                                            echo '<td>'.$remark.'</td>';
                                                            echo '</tr>';
                                                            }
                                                            echo  '</tbody>';
                                                            echo '</table>';
                                                        }
                                                        }
                                                        ?>
                                                    </div>
                                                    <hr>
                                                    <?php } ?>
                                                    <?php if($cpname !='') { ?>
                                                    <legend style="text-align: left; color:#000;  height:25px;font-weight:bold;font-size:19px;">Channel Partner Details:-</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <table class="content-table4">
                                                            <thead>
                                                                <tr>
                                                                    <th>Full Name</th>
                                                                    <th>Mobile No</th>
                                                                    <th>Sourcing Name</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?= $cpname ?></td>
                                                                    <td><?= $cpmobile ?></td>
                                                                    <td><?= $sourcename ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <hr>
                                                    <?php } ?>
                                                    <?php if($bookingid != '') { ?>
                                                    <legend style="text-align: left; color:#000;  height:25px;font-weight:bold;font-size:19px;">Booked Details:-</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <table class="content-table5">
                                                            <thead>
                                                                <tr>
                                                                    <th>Id</th>
                                                                    <th>Date</th>
                                                                    <th>Wing</th>
                                                                    <th>Flat No.</th>
                                                                    <th>Type</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><?= $bookingid ?></td>
                                                                    <td><?= $bookingdate ?></td>
                                                                    <td><?= $bookingwing ?></td>
                                                                    <td><?= $bookingno ?></td>
                                                                    <td><?= $bookingtype ?></td>
                                                                    <td><?= $bookingstatus ?></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <?php } ?>
                                        		</div>
        									</div>
        								</div>
        							</div>
                                </fieldset>
                                <!--<center>-->
                                <!--    <button id="printButton" style="border-radius:4px; padding:10px 20px; background-color:rgb(175 149 6); color:#fff; border:none; cursor:pointer; margin-top:36px">Print</button>-->
                                <!--</center>-->
                            </div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
    <script>
      // Function to handle the print button click event
      function handlePrint() {
        window.print(); // Open the print dialog
        printButton.style.display = 'none'; // Hide the print button
      }
    
      // Add event listener to the print button
      const printButton = document.getElementById('printButton');
      printButton.addEventListener('click', handlePrint);
    
      // Show the print button after the page loads
      window.addEventListener('load', function () {
        printButton.style.display = 'block';
      });
    </script>
    
	</body>
</html>