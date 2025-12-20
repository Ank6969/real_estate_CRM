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
      /* gap: 1rem; */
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
    <div class='invoice-info'><span>Place: Vasai</span></div> 
  </div>
  <div class='invoice-wrapper'>
      <div class='invoice-info'><span>To,</span></div>  
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-info'><span>ICICI Bank Limited</span></div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-info'><span>Dear Sir,</span></div>    
  </div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    Re:	Permission to mortgage Flat no.<?php echo $wing ?>/<?php echo $flat ?> on the <?php echo $floor ?>th floor of the building proposed to be named as/named as <?php echo $project_name ?> situated at <?php echo $paddress?>.
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    <ol>
      <li>This is to confirm that we have allotted/sold Flat no.<?php echo $wing ?>/<?php echo $flat ?> admeasuring <?php echo $area_use ?> Square feet (Carpet area), and balcony admeasuring area 21.42 Square feet on the <?php echo $floor ?>th floor of the building proposed to be named as / known as <span class="capi"><?php echo $project_name ?></span> situated at <?php echo $paddress ?> under construction / constructed by us to <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> for a total consideration of Rs. <?php echo $pack2 ?>/- (Rupees <span id="inword" class="capi"></span> only) under an Agreement for Sale/Sale Deed dated <?php echo $formattedDate ?>.</li>
      <li>We confirm that we have obtained necessary permissions/approvals/sanctions for construction of the said building from all the concerned competent authorities and the construction of the building as well as of the flat are in accordance with the approved plans. We assure that the said flat as well as the said building and the land appurtenant thereto are not subject to any encumbrance, charge or liability of any kind whatsoever and that the entire property is free and marketable. We have a clear, legal and marketable title to the said property and every part thereof.</li>
      <li><span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> has paid an amount of Rs. <?php echo $downpay ?>/- (Rupees <span class="capi" id="inworddown"></span> only) and a sum of Rs. <?php echo $reamaingamt ?>/- (Rupees <span class="capi" id="inwordremai"></span> only) remains to be paid towards the cost of the said flat.</li>
      <li>Possession of the said flat will be given to <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> on or before <?php echo $formattedDate ?>.</li>
      <li>We are aware that the said <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> has approached ICICI Bank Ltd for a loan for purchasing/acquiring the said flat and that ICICI Bank Ltd has agreed to sanction/grant the loan to <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> to purchase / acquire the above flat and <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> has agreed to mortgage the said flat in your favour / in favour of your security trustee as security for the said loan. We hereby confirm that we have no objection to <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> mortgaging the said flat to your Company / in favour of your security trustee by way of security for repayment of the said loan.<br>
        AND notwithstanding anything to the contrary contained in the said Agreement for Sale, we hereby agree to note the aforesaid charge in our books in respect of the said flat and <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> will not be permitted to transfer, assign, sell off / cancel or in any other way / manner deal with the said flat prejudicial to the interest of the aforesaid mortgagee without the prior written consent of the aforesaid mortgagee.
        <ul style='margin-left:17px;'>
          <li>We undertake to form a Co-operative Society / Condominium under the Apartment Ownership Act of the premises/flat holders in the aforesaid building within the statutory period. And we agree to inform and give proper notice to the Co-operative Society/Condominium as and when formed, about and said unit/flat being so mortgaged to your Company / the security trustee nominated by your Company.</li>
          <li>"We further agree that in case the Agreement for sale of the flat/premises executed between ourselves and <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> is terminated or otherwise the flat / premises purchase transaction is cancelled on account of non-payment of own contribution or for any reason whatsoever, then your bank shall have priority over the sum or sums of money advanced to <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> and <span class="capi"><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></span> and paid to us, and we hereby undertake to forthwith refund to you without demur, such sum/sums of money paid to us".</li>
        </ul>
      </li>
      <li>We further agree and confirms that the Bank reserves the right to visit the above mentioned property being mortgaged to the bank whenever applicable for recovery of dues related to loans borrowed from ICICI Bank</li>
    </ol>
  </div>
</div>
<div class='invoice-wrapper'>
  <div class='invoice-info'>
    Yours faithfully,
  </div>
</div>
<div class='invoice-wrapper' style='margin-top: 20px;'>
  <div class='invoice-info'>
    Note:
	This NOC is to be signed on behalf of the Builders by the same persons who have signed the Agreement for sale in favour of the Purchaser/s (Borrower/s) or any person authorized by the Builders to sign on their behalf
  </div>
</div>
</main>

    <script>
      const printButton = document.querySelector('.invoice-print');
    //   const backButton = document.querySelector('.invoice-back');
      const media = window.matchMedia('print');
      const updateDisplay = (e) => {
        // backButton.style.display = e.matches ? 'none' : 'block';
        printButton.style.display = e.matches ? 'none' : 'block';
      };
      function convert() {
        media.addEventListener('change', updateDisplay, false);
        window.print();
      }
      printButton.addEventListener('click', convert, false);
    </script>
    <script>
        var a = ['', 'one ', 'two ', 'three ', 'four ', 'five ', 'six ', 'seven ', 'eight ', 'nine ', 'ten ', 'eleven ', 'twelve ', 'thirteen ', 'fourteen ', 'fifteen ', 'sixteen ', 'seventeen ', 'eighteen ', 'nineteen'];
        var b = ['', '', 'twenty ', 'thirty ', 'forty ', 'fifty ', 'sixty ', 'seventy ', 'eighty ', 'ninety '];
        function inWords(num) {
            if (num == 0) return 'zero';
            var numStr = '';
            if ((num = num.toString()).length > 9) return 'overflow';
            n = ('000000000' + num).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
            if (!n) return; 
            numStr += (n[1] != 0) ? (a[Number(n[1])] || b[n[1][0]] + a[n[1][1]]) + 'crore ' : '';
            numStr += (n[2] != 0) ? (a[Number(n[2])] || b[n[2][0]] + a[n[2][1]]) + 'lakh ' : '';
            numStr += (n[3] != 0) ? (a[Number(n[3])] || b[n[3][0]] + a[n[3][1]]) + 'thousand ' : '';
            numStr += (n[4] != 0) ? (a[Number(n[4])] || b[n[4][0]] + a[n[4][1]]) + 'hundred ' : '';
            numStr += (n[5] != 0) ? ((numStr != '') ? 'and ' : '') + (a[Number(n[5])] || b[n[5][0]] + a[n[5][1]]) : '';
            return numStr;
        }
        window.onload = function () {
            var amount = <?= $pack2 ?>;
            var downamt = <?= $downpay ?>;
            var reamaingamt = <?= $reamaingamt ?>;
            document.getElementById('inword').innerHTML = inWords(amount);
            document.getElementById('inworddown').innerHTML = inWords(downamt);
            document.getElementById('inwordremai').innerHTML = inWords(reamaingamt);
        };
    </script>
    
</body>
</html>
