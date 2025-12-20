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
      <div class='invoice-info'><span>To,</span></div>
      <div class='invoice-info'><span>GIC Housing Finance Ltd, </span></div>
      <div class='invoice-info'><span>Boisar Branch,</span></div>
      <div class='invoice-info'><span>Dear Sir,</span></div>
    </div>
  </div>
  <div class='invoice-wrapper'>
    <div class='invoice-details'>
      <div class='invoice-info' style='text-align:justify;'>
        <ol style='gap: 2px; display: grid;'>
          <li>
            We confirm that we have sold / agreed to Sell Flat No. <?php echo $flat ?>, wing "<?php echo $wing ?>", in the “Building No.1”, admeasuring <?php echo $use_area ?> sq.ft and balcony admeasuring area 21.42 sq.ft in the Building known as "<?php echo $project_name ?>" situated at <?php echo $paddress ?> to <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> for a total consideration of Rs.<?php echo $pack2 ?>/- (Rupees <span id="inword"></span> Only). Under an agreement -VSI-4-8498-2024 & dated <?php echo $formattedDate ?> a copy of which is enclosed, measuring a Built Up Area is <?php echo $use_area ?> sq.ft and balcony admeasuring area 21.42 sq.ft
          </li>
          <li>
            The above agreement has been lodged for registration under no. VSI-4-8498-2024 on <?php echo $formattedDate ?> the sub-registrar of assurances VSI -4. We admitted. Execution of the said agreement at sub registrar office on VSI- 4. We undertake to admit execution of the said agreement at the sub-Registrar office with in the stipulated time limit.
          </li>
          <li>
            We further State as Follows:
            <ol type="A" style="margin-left: 20px;">
              <li>We have obtained necessary permission / approval / sanctions for the construction of the said building from the concerned competent authority.</li>
              <li>The construction of the building and of the flat is carried out in accordance with approved plans Vide sanction no. VVCMC/TP/CC/VP-0221/103/2023-24 dated <?php echo $formattedDate ?>.</li>
              <li>We have no objection to your giving loan the above buyer/s mortgaging the said flat to you as security for a loan of Rs. <?php echo $reamaingamt ?>/- (Rupees <span id="inwordremai"></span> only ) agreed to be obtained by <b><?php echo $fname1 ?> <?php echo $lname1 ?> <?php if($fname2){ echo '&'; } ?> <?php echo $fname2 ?> <?php echo $lname2 ?></b> in for the purpose of purchasing the said flat.</li>
              <li>We shall get the property in question conveyed to the Co - operative Housing Society After its registration.</li>
            </ol>
          </li>
          <li>
            We have not created any charge / encumbrance of whatsoever nature in relation to the building / flat in question till date.
          </li>
          <li>
            We shall not allow any transfer, sale, exchange and / or alienation of flat without your permission during the pendency of loan. 
          </li>
          <li>
            We undertake not to create any charge or encumbrance on the project land and / or superstructure constructed / being constructed thereon.
          </li>
          <li>
            We also shall give proper notice to the co-operative housing society about the mortgage of the said flat in favour of GIC HOUSING FINANCE LTD, 
          </li>
          <li>
            The allotment of the above property is irrevocable and NOC will not be revoked and the said flat agreement / allotment will not be cancelled without the written consent of GIC housing Finance ltd. would we repair directly to GIC Housing Finance LTD by us.
          </li>
          <li>
            Kindly Arrange To Draw The Disbursement Cheque In The Name Of ABHINAV REALTORS COLLECTION Having Account In AXIS BANK Bank., VASAI (E) Branch Account No. 923020015898003, IFSC Code: UTIB0004806 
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
            var remaiamt = <?= $reamaingamt ?>;
            document.getElementById('inword').innerHTML = inWords(amount);
            document.getElementById('inwordremai').innerHTML = inWords(remaiamt);
        };
    </script>
    
</body>
</html>
