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
    </style>
</head>
<body>
<main class='invoice' id='content' style='padding:30px; text-align:justify;' contenteditable>
    <div style="display:flex; align-self:center; gap:10px;">
        <!--<a href="createdd.php" class='invoice-back'>Back</a>-->
        <button name="print-outline" class='invoice-print'>Print</button>
    </div>
  <div class='invoice-wrapper' style="justify-content: end;">
      <span class='invoice-info-key'>Date : &nbsp;</span>
      <span class='invoice-info-value'><?php echo $formattedDate ?></span>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info'><span>Place: Thane</span></div>
      <div class='invoice-info'><span>To,</span></div>
      <div class='invoice-info'><span>Bajaj Housing Finance Limited</span></div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info' style='text-align:justify;'>
        <span><b>Subject</b>: Permission to mortgage Flat No.<b><?php echo $flat ?></b> wing "<b><?php echo $wing ?></b>", in the “Building No.1”, admeasuring <b><?php echo $area_use ?></b> sq.ft and balcony admeasuring area <b>21.42</b> sq.ft in the Building known as "<b><?php echo $project_name ?></b>" situated at <?php echo $paddress ?>. </span>
      </div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info'><span>Dear Ma’am,</span></div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info' style='text-align:justify;'>
        <ol style='gap: 15px; display: grid;'>
          <li>
            This is to confirm that I/we have allotted / sold the subject mentioned Flat of the Project under construction / constructed by us to <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> for a total consideration of Rs. <b><?php echo $pack2 ?></b>/- (Rupees <b id="inword"></b> Only) vide the Allotment Letter/Agreement for Sale / Sale Deed dated <b><?php echo $formattedDate ?></b>.
          </li>
          <li>
            I/We confirm that we have obtained necessary permission / approvals/ sanctions for construction of the Project from all concerned competent authorities and the construction of the building as well as of the Flat are in accordance with the approved plans. We have clear, legal and marketable title to land on which the Project is being developed.
          </li>
          <li>
            We assure that the said Flat as well as the said building and the land appurtenant thereto is not subject to any encumbrance, change or liability of any kind whatsoever other than those mentioned hereunder:<br>
            a.	[Insert details of Loans, if any]
          </li>
          <li>
            We further declare that there are no litigations pending against the said Project other than those mentioned hereunder:<br>
            a.	[Insert details of Litigations, if any]
          </li>
          <li>
            The <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> have paid an amount of Rs. <b><?php echo $downpay ?></b>/- (Rupees <b id="inworddown"></b> Only) and the remainder, if any, is to be paid towards the cost of said Flat. 
          </li>
          <li>
            Possession of the said Flat will be/has been given to the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> on or about <b><?php echo $formattedDate ?></b> or on payment of the full consideration of the Flat. 
          </li>
          <li>
            I/We are aware that the said <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> have approached Bajaj Housing Finance Limited (“<b>BHFL</b>”) for a loan purchasing/ acquiring the said Flat and that BHFL has agreed to sanction / grant the loan to the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> to purchase / acquire above Flat and the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> have agreed to mortgage the said Flat in your favor / in favor of your security trustee as security for the said loan. I/We hereby confirm that we have no objection to the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> mortgaging the said Flat to BHFL in favor of your security trustee by the way of security for repayment of the said loan, provided that I/we shall not be responsible and / or liable for repayment of the said loan or any part thereof.
          </li>
          <li>
            AND notwithstanding anything to the contrary contained in the said Allotment Letter/ Agreement for Sale/ Sale Deed, I/we hereby agree to note the aforesaid change in our books in respect of the said Flat and the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> will not be permitted to transfer, assign, sell off / cancel or in any other way / manner deal with the said Flat prejudicial to the interest of the aforesaid mortgage without the prior written consent of BHFL. 
          </li>
          <li>
            I/We undertake to form a Co-Operative Society/Condominium under the Apartment Ownership Act of the flat holders in the aforesaid building within the statutory period and I/we agree to inform and give proper notice to the Co-Operative Society/ Condominium as and when formed, about and said Flat being so mortgaged to BHFL/ the security trustee nominated by BHFL. 
          </li>
          <li>
            I/We further agree that in case the agreement to sale for the Flat executed between ourselves and the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> is terminated or otherwise the Flat transaction is cancelled on account of non-payment of own contribution or for any reason whatsoever, BHFL shall have priority over the sum/sums of money advanced to the <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> and paid to us and we hereby undertake to forthwith refund to you without demur such sum/sums of money paid to us. 
          </li>
        </ol>
      </div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info' style='font-weight:600;'><span>Yours faithfully,</span></div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info'><span>For <b><?php echo $paccholder ?></b>.</span></div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info'><span>Partner.</span></div>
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
            document.getElementById('inword').innerHTML = inWords(amount);
            document.getElementById('inworddown').innerHTML = inWords(downamt);
        };
    </script>
    
</body>
</html>
