<?php
session_start();
?>
<html>
<head>
	  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>Submit</title>

    <style>
        button {
          background: cornflowerblue;
          color: white;
          border: none;
          padding: 10px;
          border-radius: 8px;
          font-family: 'Lato';
          margin: 5px;
          text-transform: uppercase;
          cursor: pointer;
          outline: none;
        
        }
        button:hover {
          background: orange;
        }
    </style>
	</head>
</html>

<?php
include('../db.php');
extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$today = date("H:i:s"); 
$dt1=date('Y-m-d');

$mainid3=$_POST['mainid3'];

$checkbox1=$_POST['configuration'];  
$chk="";
if (is_array($checkbox1)) {
    $chk = implode(",", $checkbox1);
} else {
    $chk = $checkbox1;
}

 $query="SELECT * FROM `Customer_Details` where status='2'";
 $result=mysqli_query($con,$query);
 $rowcount = mysqli_num_rows( $result );

  $query="INSERT INTO Customer_Details (`cpid`,`projectid`,`customervisit`,`visit`,`visit_date`,`visit_time`,`CP_tagtime`,`fname`, `lname`, `mobile`, `email`, `resaddress`,`age`,`configur`,`respin`, `budget`, `construct`, `buyingpurpose`,`visitname`,`sourceid`,`visitemail`, `visitmobile`, `visitcompany`, `visitrera`,`status`)
VALUES ('$mainid3','$project_id','cpvisit','Channel Partner','$date','$time','$dt1 $today','$fullname','$lastname','$mobile','$email','$resaddress','$age','$chk','$respin','$budget','$construction','$buyingpurpose','$srcname','$srcid','$srcemail','$srcphone','$srccompany','$rera','2')";

if($con->query($query) == TRUE)
    {
        $custid = $con->insert_id;
        
    $newquery = "INSERT INTO `Notification`(`project_id`,`notify_date`,`notify_time`,`notify_head`,`notify_name`, `notify_msg`, `cust_id`,`notify_to_role`, `notify_from_role`, `rnotify_status`, `rstatus`)
                                        VALUES('$project_id','$dt1','$today','New Client From CP','$fullname $lastname' ,'needs $chk Flat in $budget','$custid','5','cp','inserted','1')";
        $result=mysqli_query($con,$newquery);
    } 
    else
    {
        echo "Error : " .$query. "<br>" . $con->error;
    }
// echo "<script type='text/javascript'>alert('Details Added Successfully');window.location.href = 'tagging.php';</script>"; 
    echo '<script type="text/javascript">
        Swal.fire({
        icon: "success",
        title: "Details Added Successfully",
        }).then(function(){window.location.href = "tagging.php";})
        </script>';
?>

