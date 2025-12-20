<?php
session_start();
    if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include('../db.php');
    $id=$_SESSION['username'];
	
	$bookid=$_POST['bookid'];
	    $newquery = "select *, a.date from Booking a left join Staff b on a.close_id=b.staff_id where booking_id='$bookid'";
	    $newresult=mysqli_query($con,$newquery);
	    while($newrow=mysqli_fetch_array($newresult)) {
	    $book_id=$newrow['booking_id'];
	    $date=$newrow['date'];
	    $custid=$newrow['customer_id'];
	    $cid=$newrow['cp_id'];
	    $projeid=$newrow['project_id'];
	    $srcid=$newrow['src_id'];
	    $closeid=$newrow['close_id'];
	    $teleid=$newrow['tele_id'];
	    $visit=$newrow['visit_by'];
	    $flano=$newrow['flat_no'];
	    $win=$newrow['wing'];
	    $flatt=$newrow['flat_type'];
	    $areau=$newrow['area_use'];
	    $flacost=$newrow['flat_cost'];
	    $fname=$newrow['fname1'];
	    $lname=$newrow['lname1'];
	    $mobile=$newrow['mobile1'];
	    $mobi=$newrow['mobile2'];
	    $add=$newrow['address1'];
	    $fna=$newrow['fname2'];
	    $lna=$newrow['lname2'];
	    $uni=$newrow['unitcost'];
	    $agree=$newrow['agreementvalue'];
	    $stam=$newrow['stampduty'];
	    $regi=$newrow['registration'];
	    $gs=$newrow['gst'];
	    $soci=$newrow['societydevlopment'];
	    $leg=$newrow['legal'];
	    $par=$newrow['Parking'];
	    $maint=$newrow['maintenance'];
	    $amen=$newrow['amenitiescharges'];
	    $othercharges=$newrow['othercharges'];
	    $lon=$newrow['loan'];
	    $toke=$newrow['rec_amt'];
	    $topay=$newrow['token_pay'];
	    $typ=$newrow['type'];
	    $closmn=$newrow['fullname'];
	    $pack2=$newrow['pack2'];
	    $downpay=$newrow['downpay'];
	    $loanamt=$pack2-$downpay;
	}
	$query1="select * from Project where project_id='$projeid'";
	$result1=mysqli_query($con,$query1);
		while($row1=mysqli_fetch_array($result1))
			{
			$projectname=$row1['project_name'];
			$project_logo=$row1['project_logo'];
		}
	$query3="select * from inventery where book_id='$bookid' and status='1'";
	$result3=mysqli_query($con,$query3);
	while($row3=mysqli_fetch_array($result3))
		{ $reraarea=$row3['flat_area']; $usablearea=$row3['usable_area']; }
		
	$query4="select * from CP_Details where id='$cid' and status='1'";
	$result4=mysqli_query($con,$query4);
	while($row4=mysqli_fetch_array($result4))
		{
			$cnme=$row4['name'];
	        $cpmob=$row4['mobile'];
	        $cpco=$row4['company'];
		}
		
	$logo="SELECT * FROM `logo`";
    $logores=mysqli_query($con,$logo);
    while($logorow=mysqli_fetch_array($logores))
        { $logoimage=$logorow['image']; }
	?>
	
	<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Print Booking Form</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
      color-adjust: exact;
    }
    body {
      height: 100vh;
      display: grid;
      place-items: center;
    }
    .invoice {
      width: min(800px,90vw);
      font: 100 1rem 'myriad pro',helvetica,sans-serif;
      /* border: 0.5px solid black; */
      /* padding: 4rem 2rem; */
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .invoice-wrapper {
      display: flex;
      justify-content: space-between;
      padding: 0 1rem;
    }
    .invoice-company { text-align: right; }
    .invoice-company-name {
      font-size: 1.4rem;
      margin: 1.25rem;
    }
    .invoice-company-address {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .invoice-logo {
      width: 5rem;
      height: 5rem;
    }
    .invoice-billing-company {
      font-size: 0.65rem;
      margin-bottom: 0.25rem;
    }
    .invoice-billing-address {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .invoice-info {
      display: flex;
      /* justify-content: space-between; */
      gap: 2rem; 
      margin: 0.7rem 0;
    }
    /* .invoice-info:nth-of-type(5) { margin-top: 1.5rem; } */
    .invoice-info-value { font-weight: 700; }
    .invoicetable { width: 100%; }
    .invoice-table, th, td { border-collapse: collapse; }
    th, td {
      width: calc((600px - 3rem) / 4);
      text-align: center;
      padding: 0.75rem;
    }
    tr:nth-of-type(1) { background-color: rgba(0,0,0,0.2); }
    tr:nth-of-type(2), tr:nth-of-type(3) { border-bottom: 0.5px solid rgba(0,0,0,0.25); }
    .invoice-total { font-weight: 900; }
    .invoice-print {
      font-size: 1.25rem;
      margin: 0 auto;
      cursor: pointer;
      border: 1.25px solid black;
      border-radius: 50%;
      padding: 0.6rem;
    }
    .invoice-print:active {
      background-color: black;
      color: white;
    }
    .invoice-back {
      font-size: 1.25rem;
      margin: 0 auto;
      cursor: pointer;
      border: 1.25px solid black;
      border-radius: 50%;
      padding: 0.6rem;
    }
    .invoice-back:active {
      background-color: black;
      color: white;
    }
    </style>

</head>
<body>
<!-- partial:index.partial.html -->
<main class='invoice'>
    <form action="BookingList.php" method="POST" class="invoice-back-form" style="align-self: center;">
        <input type="hidden" name="project" value="<?php echo $projeid; ?>">
        <button type="submit" class="invoice-back">Back</button>
        <ion-icon name="print-outline" class='invoice-print'>Print</ion-icon> 
    </form>
  <div class='invoice-wrapper' style="justify-content:center;">
    <!--<img src='<?php echo $project_logo ?>' alt='logo' class='invoice-logo'>-->
  </div>
  <hr style="border:none; border-top:2px solid black;">
  <div class='invoice-wrapper' style="justify-content: end;">
      <span class='invoice-info-key'>Date : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
      <span class='invoice-info-value'><?php echo $date ?></span>
  </div>
  <div class='invoice-wrapper' style="justify-content: center;">
    <div class='invoice-company'>
      <h2 class=''>Booking Form</h2>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Project Name :</span>
        <span class='invoice-info-value'><?php echo $projectname ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Applicant :</span>
        <span class='invoice-info-value'><?php echo $fname ?> <?php echo $lname ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>co-Applicant :</span>
        <span class='invoice-info-value'><?php echo $fna ?> <?php echo $lna ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Address :</span>
        <span class='invoice-info-value'><?php echo $add ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Contact No. :</span>
        <span class='invoice-info-value'>1) <?php echo $mobile ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
        <span class='invoice-info-value'>2) <?php echo $mobi ?></span>
      </div>
      <hr>
    </div>
  </div>
  <div class='invoice-wrapper' style="justify-content: center;">
    <div class='invoice-company'>
      <h2 class='invoice-company-name' style='font-size: 1.2rem;'>FLAT / PROPERTY DETAILS </h2>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Wing :</span>
        <span class='invoice-info-value'><?php echo $win ?></span>
        <span class='invoice-info-key'>Unit No. :</span>
        <span class='invoice-info-value'><?php echo $flano ?></span>
        <span class='invoice-info-key'>Unit Type :</span>
        <span class='invoice-info-value'><?php echo $flatt ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Usable Carpet Area :</span>
        <span class='invoice-info-value'><?php echo $usablearea ?> </span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Rera Carpet :</span>
        <span class='invoice-info-value'><?php echo $reraarea ?> </span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Unit Cost :</span>
        <span class='invoice-info-value'> <?php echo $uni ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>SD + R + Legal Fee :</span>
        <span class='invoice-info-value'> <?php echo $stam ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
        <span class='invoice-info-value'>+</span>
        <span class='invoice-info-value'> <?php echo $regi ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
        <span class='invoice-info-value'>+</span>
        <span class='invoice-info-value'> <?php echo $leg ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>GST :</span>
        <span class='invoice-info-value'> <?php echo $gs ?></span>
      </div>
      <hr>
      <!--<div class='invoice-info'>-->
      <!--  <span class='invoice-info-key'>Total :</span>-->
      <!--  <span class='invoice-info-value'>083922</span>-->
      <!--</div>-->
      <!--<hr>-->
      <div class='invoice-info'>
        <span class='invoice-info-key'>Amenities Charges :</span>
        <span class='invoice-info-value'> <?php echo $amen ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
        <span class='invoice-info-key'>Misc Charges :</span>
        <span class='invoice-info-value'> <?php echo $othercharges ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Soc Dev Charges :</span>
        <span class='invoice-info-value'> <?php echo $soci ?> </span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Maintenance Charges :</span>
        <span class='invoice-info-value'> <?php echo $maint ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>
        <span class='invoice-info-key'>Parking :</span>
        <span class='invoice-info-value'> <?php echo $par ?> </span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Grand Total :</span>
        <span class='invoice-info-value'> <?php echo $pack2 ?> </span>
      </div>
      <hr>

      <div class='invoice-wrapper' style="justify-content:center; margin:15px 0;">
        <!--<img src='<?php echo $project_logo ?>' alt='logo' class='invoice-logo'>-->
      </div>
      <hr style="border:none; border-top:2px solid black;">
      <div class='invoice-wrapper' style="justify-content: center;">
        <div class='invoice-company'>
          <h2 class='invoice-company-name' style='font-size: 1.2rem;'>PAYMENT DETAILS </h2>
        </div>
      </div>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Total Downpayment :</span>
        <span class='invoice-info-value'> <?php echo $downpay ?></span>
        <span class='invoice-info-key'>Loan Amount :</span>
        <span class='invoice-info-value'> <?php echo $loanamt ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Booking Amount :</span>
        <span class='invoice-info-value'> <?php echo $toke ?></span>
        <span class='invoice-info-key'>Payment Mode :</span>
        <span class='invoice-info-value'><?php echo $topay ?></span>
      </div>
      <hr>
      <div class='invoice-wrapper' style="justify-content: center;">
        <div class='invoice-company'>
          <h2 class='invoice-company-name' style='font-size: 1.2rem;'>FOR OFFICE USE ONLY</h2>
        </div>
      </div>
      <div class='invoice-info'>
        <span class='invoice-info-key'>Source of Booking :</span>
        <span class='invoice-info-value'><?php echo $visit ?></span>
      </div>
      <hr>
      <div class='invoice-info'>
        <span class='invoice-info-key'>CP Name :</span>
        <span class='invoice-info-value'><?php echo $cnme ?></span>
        <span class='invoice-info-key'>CP Number :</span>
        <span class='invoice-info-value'><?php echo $cpmob ?></span>
      </div>
      <hr>
      <div class='invoice-wrapper' style='justify-content:center;'>
        <div class='invoice-company'>
          <h2 class='invoice-company-name' style='font-size:1rem; font-weight:100;'>Booking T&C</h2>
        </div>
      </div>
      <div class='invoice-info'>
        <span class='invoice-info-key' style='font-size:13px;'>Legal fee of Rs. 10,000/- per Flat to be paid on day of registration.</span>
      </div>
      <div class='invoice-info'>
        <span class='invoice-info-key' style='font-size:13px;'>Registration can be scheduled once sanction is received and margin money is released. Rates mentioned above 
          are final.</span>
      </div>
      <div class='invoice-info' style='justify-content:space-between; margin-top:60px;'>
        <span class='invoice-info-key' style='border-top:2px solid #000; width:185px; text-align:-webkit-center; font-size:smaller; padding-top:4px;'>APPLICANT’S SIGN</span>
        <span class='invoice-info-key' style='border-top:2px solid #000; width:185px; text-align:-webkit-center; font-size:smaller; padding-top:4px;'>CLOSING MANAGER’S SIGN</span>
        <span class='invoice-info-key' style='border-top:2px solid #000; width:185px; text-align:-webkit-center; font-size:smaller; padding-top:4px;'>SITE HEAD’S SIGN</span>
      </div>
    </div>
  </div>
  <!--<form action="BookingList.php" method="POST" class="invoice-back-form" style="align-self: center;">-->
  <!--      <input type="hidden" name="project" value="<?php echo $projeid; ?>">-->
  <!--      <button type="submit" class="invoice-back">Back</button>-->
  <!--      <ion-icon name="print-outline" class='invoice-print'>Print</ion-icon> -->
  <!--  </form>-->
  
</main>

    <script>
        const printButton = document.querySelector('.invoice-print');
        const backButton = document.querySelector('.invoice-back');
        const media = window.matchMedia('print');
        const updateDisplay = (e) => {
          backButton.style.display = e.matches ? 'none' : 'block';
          printButton.style.display = e.matches ? 'none' : 'block';
        };
        function convert() {
          media.addEventListener('change', updateDisplay, false);
          window.print();
        }
        printButton.addEventListener('click', convert, false);
    </script>
    
</body>
</html>