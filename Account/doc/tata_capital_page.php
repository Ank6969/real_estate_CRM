<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include('../../db.php');
    
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $cbookid=$_GET['bookid'];
    $cdate=$_GET['date'];
    $formattedDate = date('m/d/Y', strtotime($cdate));
    
    $query1 = "SELECT * FROM Booking where status='1' and booking_id ='$cbookid'";
        $result1 = mysqli_query($con, $query1);
        while ($row1 = mysqli_fetch_array($result1)) {
            $fname1 = $row1['fname1'];
            $lname1 = $row1['lname1'];
            $fname2 = $row1['fname2'];
            $lname2 = $row1['lname2'];
            $pack2 = $row1['pack2'];
            $area_use = $row1['area_use'];
            $downpay = $row1['downpay'];
            $reamaingamt = (float)$pack2 - (float)$downpay;
        }
        
    $query2 = "SELECT * FROM inventery where status='1' and book_id ='$cbookid'";
        $result2 = mysqli_query($con, $query2);
        while ($row2 = mysqli_fetch_array($result2)) {
            $wing = $row2['wing'];
            $floor = $row2['floor'];
            $flat = $row2['flat'];
        }
        
    $query4 = "SELECT * FROM Project where status='1' and project_id='$sessionprojectid'";
        $result4 = mysqli_query($con, $query4);
        while ($row4 = mysqli_fetch_array($result4)) {
            $project_name = $row4['project_name'];
            $paddress = $row4['paddress'];
            $paccholder = $row4['paccholder'];
        }
?>

<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Print</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
    body {
      height: 100vh;
      display: grid;
      place-items: center;
    }
    .invoice {
      width: min(800px,90vw);
      font: 100 1rem 'Times New Romar';
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .invoice-wrapper {
      display: flex;
      justify-content: space-between;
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
      justify-content: space-between;
      gap: 2rem;
      margin: 0.1rem 0;
    }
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
      display: inline-block;
    padding: 11px 20px;
    font-size: 1rem;
    color: white;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
     background-color: #d3ac2b; /* Green */
    border: 2px solid #d3ac2b;
    }
    .invoice-print:hover {
      background-color: transparent;
    color: #d3ac2b;
    }
    .invoice-back {
      display: inline-block;
    padding: 11px 20px;
    font-size: 1rem;
    color: white;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
     background-color: #d3ac2b; /* Green */
    border: 2px solid #d3ac2b;
    }
    .invoice-back:hover {
      background-color: transparent;
    color: #d3ac2b;
    }
    .capi{
        text-transform: uppercase;
    }
    </style>
</head>
<body>
<main class='invoice' id='content' style='padding:30px; text-align:justify;' contenteditable>
    <div style="display:flex; align-self:center; gap:10px;">
        <!--<a href="createdd.php" class='invoice-back'>Back</a>-->
        <button name="print-outline" class='invoice-print'>Print</button>
    </div>
  <div class='invoice-wrapper'>
      <div class='invoice-info'><span>Date: <?php echo $formattedDate ?></span></div>  
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-info'><span>To,</span></div>    
  </div>
  <div class='invoice-wrapper' style='margin-top:-20px;'>
    <div class='invoice-info'><span>M/S TATACAPITAL HOUSING FINANCE LIMITED</span></div>    
  </div>
  <div class='invoice-wrapper' style='margin-top:-20px;'>
    <div class='invoice-info'><span>Virar</span></div>    
  </div>
  <div class='invoice-wrapper'>
      <div class='invoice-info'><span>Dear Sirs,</span></div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-info'>
      <span>Re: No Objection Certificate for Mortgaging Flat No.<b><?php echo $flat ?></b>, wing "<b><?php echo $wing ?></b>", in the “Building No.1”, admeasuring <b><?php echo $area_use ?></b> sq.ft and balcony admeasuring area 21.42 sq.ft in the Building known as "<b><?php echo $project_name ?></b>" situated at <?php echo $paddress ?>.</span>
    </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>This is to confirm that <b class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> are the bonafide owners of Flat No.<b><?php echo $flat ?></b>, wing "<b><?php echo $wing ?></b>", in the “Building No.1”, admeasuring <b><?php echo $area_use?></b> sq.ft and balcony admeasuring area <b>21.42</b> sq.ft in the Building known as "<b><?php echo $project_name ?></b>" situated at <?php echo $paddress ?>, pursuant to an Agreement of Sale / Conveyance Deed dated <b><?php echo $formattedDate ?></b> bearing Registration No. <b>VSI4-13527-2024</b>.</span>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>We confirm that we have obtained necessary permissions/approvals/sanctions for construction of the said Building from all the concerned competent authorities and the construction of the building as well as flat is in accordance with the approved plans. We assure that the said flat as well as the said building and the land appurtenant thereto are not subject to any encumbrance, charge or liability of any kind whatsoever and that the entire property is free and marketable. We have a clear, legal and marketable title to the Said Property and every part thereof.</span>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>We confirm that possession of the said property has been given/shall be given in due course to <b class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b>.</span>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>We are aware that <b class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> has approached Tata Capital Housing Finance Ltd for a loan against the Said Property and Tata Capital Housing Finance Ltd. has agreed to sanction/grant the loan /Overdraft facility(“said Loan”) to <b class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b>, to purchase the Said Property and have agreed to mortgage the Said Property in your favour /in favour of your security trustee as security for due repayment of the dues under the said Loan. We hereby confirm that we have no objection to the said <b class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> mortgaging the Said Property to your Company/in favour of your security trustee as a security for due repayment of the said Loan. </span>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>We hereby agree to note the aforesaid charge in our books in respect of the Said Property and <b class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> will not be permitted to transfer, assign, sell off/cancel or in any other way/manner deal with the Said Property prejudicial to your rights/ interest as the mortgagee without your prior written consent. </span>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>We agree to inform and give proper notice to the Co-operative Society as and when formed, about the Said Property being mortgaged to your Company and to issue the Share certificate directly to your Company.</span>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>Yours faithfully,</span>
  </div>
</div>
<div class='invoice-wrapper' style='margin-top:-20px;'>
  <div class='invoice-info'><b>For <?php echo $paccholder ?>.</b></div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <span>Partner.</span>
  </div>
</div>
</main>

<script>
  const printButton = document.querySelector('.invoice-print');
  const media = window.matchMedia('print');
  const updateDisplay = (e) => {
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
