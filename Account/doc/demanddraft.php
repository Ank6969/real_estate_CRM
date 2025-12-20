<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include('../../db.php');

    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $cbookid=$_POST['bookid'];
    $cdate=$_POST['date'];
    $formattedDate = date('m/d/Y', strtotime($cdate));
    $cpercen=$_POST['percen'];
    $capplicantname=$_POST['applicantname'];
    $ccoapplicantname=$_POST['coapplicantname'];
    $cflatno=$_POST['flatno'];
    $cwing=$_POST['wing'];
    $careause=$_POST['areause'];
    $cageval=$_POST['pack2'];
    $cperprice=$_POST['perprice'];
    $cddamt=$_POST['ddamt'];
    $cremaingamt=$_POST['remaingamt'];
    $cdownpay=$_POST['downpay'];
    
    // function indian_number_format($num) {
    //     $num = strrev($num);
    //     $num = preg_replace('/(\d{3})(\d)/', '$1,$2', $num); 
    //     $num = preg_replace('/(\d{2})(?=\d)(?!.*\d{3})/', '$1,', $num);
    //     return strrev($num);
    // }
    // $formatted_cpack2 = indian_number_format($cageval);
    
    $query4 = "SELECT * FROM Project where status='1' and project_id='$sessionprojectid'";
        $result4 = mysqli_query($con, $query4);
        while ($row4 = mysqli_fetch_array($result4)) {
            $project_name = $row4['project_name'];
            $paddress = $row4['paddress'];
            $paccholder = $row4['paccholder'];
            $paccno = $row4['paccno'];
            $pbank = $row4['pbank'];
            $pifsc = $row4['pifsc'];
            $pbranch = $row4['pbranch'];
            $pmicr = $row4['pmicr'];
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
        <div class='invoice-wrapper' style="justify-content: center;">
            <div class='invoice-company'>
                <h3 class=''>DEMAND LETTER</h3>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                  <div class='invoice-info'><span>To,</span></div>
                  <div class='invoice-info' style='font-weight:600;'><span><?php echo $capplicantname ?> &</span></div>
                  <div class='invoice-info' style='font-weight:600;'><span><?php echo $ccoapplicantname ?></span></div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info'>
                    <span Style='border-bottom:1px solid;'>SUBJECT: DEMAND FOR THE BALANCE AMOUNT AGAINST FLAT NO. <?php echo $cwing ?>/<?php echo $cflatno ?></span>
                </div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info'>
                    <span>Dear Sir/Mam, </span>
                </div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info'>
                    <p>This is to remind that you have purchased Flat No. <?php echo $cflatno ?>, wing "<?php echo $cwing ?>", in the “Building No.1”, admeasuring <?php echo $careause ?> sq.ft and balcony admeasuring area 21.42 sq.ft in the Building known as "<?php echo $project_name ?>" situated at <?php echo $paddress ?>, for the total consideration of Rs. <?php echo $cageval ?>/- (Rupees <span id="inword"></span>Only).</p>
                </div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info' style='text-align:justify;'>
                    <span>As <?php echo $cpercen ?>% work of the flat/building is completed as per agreement. You are requested to pay the balance amount as given below immediately.</span>
                </div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-info' style='padding:0px 100px; width:100%;'><span>Cost of the Flat as per agreement</span> <span>: Rs. <?php echo $cageval ?>/-</span></div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-info' style='padding:0px 100px; width:100%;'><span><?php echo $cpercen ?>% work completed amount of</span> <span>: Rs. <?php echo $cperprice ?>/-</span></div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-info' style='padding:0px 100px; width:100%;'><span>Less paid of</span> <span>: Rs. <?php echo $cddamt ?>/-</span></div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-info' style='padding:0px 100px; width:100%;'><span>Balance Amount</span> <span>: Rs. <?php echo $cremaingamt ?>/-</span></div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info' style='text-align:justify;'>
                    <p>We hereby request you to pay the above amount Rs. <?php echo $cremaingamt ?>/- (Rupees <span id="inwordper"></span> Only) within seven days from the date of this letter. Failing which, we will be compelled to charge penalty @ 18% interest p.a. on balance amount.</p>
                </div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info' style='text-align:justify;'>
                    <span>Therefore you are hereby requested to arrange for the payment. All cheques to be issued in the name of <?php echo $paccholder ?> . A/c No-<?php echo $paccno ?> BANK NAME- <?php echo $pbank ?> , IFSC CODE <?php echo $pifsc ?>,  Branch-<?php echo $pbranch ?>, MICR CODE: <?php echo $pmicr ?>.</span>
                </div>
            </div>
        </div>
        <div class='invoice-wrapper'>
            <div class='invoice-details'>
                <div class='invoice-info'><span>Thanking you,</span></div>
                <div class='invoice-info'><span>Yours faithfully,</span></div>
                <div class='invoice-info'><span>For <?php echo $paccholder?>.</span></div>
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
        printButton.style.display = e.matches ? 'none' : 'block';
        // backButton.style.display = e.matches ? 'none' : 'block';
      };
      function convert() {
        media.addEventListener('change', updateDisplay, false);
        window.print();
      }
      printButton.addEventListener('click', convert, false);
    </script>
    <script>
        var a = ['', 'One ', 'Two ', 'Three ', 'Four ', 'Five ', 'Six ', 'Seven ', 'Eight ', 'Nine ', 'Ten ', 'Eleven ', 'Twelve ', 'Thirteen ', 'Fourteen ', 'Fifteen ', 'Sixteen ', 'Seventeen ', 'Eighteen ', 'Nineteen'];
        var b = ['', '', 'Twenty ', 'Thirty ', 'Forty ', 'Fifty ', 'Sixty ', 'Seventy ', 'Eighty ', 'Ninety '];
        function inWords(num) {
            if (num == 0) return 'Zero';
            var numStr = '';
            if ((num = num.toString()).length > 9) return 'overflow';
            n = ('000000000' + num).substr(-9).match(/^(\d{2})(\d{2})(\d{2})(\d{1})(\d{2})$/);
            if (!n) return; 
            numStr += (n[1] != 0) ? (a[Number(n[1])] || b[n[1][0]] + a[n[1][1]]) + 'Crore ' : '';
            numStr += (n[2] != 0) ? (a[Number(n[2])] || b[n[2][0]] + a[n[2][1]]) + 'Lakh ' : '';
            numStr += (n[3] != 0) ? (a[Number(n[3])] || b[n[3][0]] + a[n[3][1]]) + 'Thousand ' : '';
            numStr += (n[4] != 0) ? (a[Number(n[4])] || b[n[4][0]] + a[n[4][1]]) + 'Hundred ' : '';
            numStr += (n[5] != 0) ? ((numStr != '') ? '' : '') + (a[Number(n[5])] || b[n[5][0]] + a[n[5][1]]) : '';
            return numStr;
        }
        window.onload = function () {
            var amount = <?= $cageval ?>;
            var peramount = <?= $cremaingamt ?>;
            document.getElementById('inword').innerHTML = inWords(amount);
            document.getElementById('inwordper').innerHTML = inWords(peramount);
        };
    </script>

</body>
</html>
