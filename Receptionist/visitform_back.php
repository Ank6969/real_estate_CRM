<?php
session_start();
    $recp_id = $_SESSION['staff_id'];
    $project_id = $_SESSION['project_id'];
    include('../db.php');
    extract($_POST);
    date_default_timezone_set('Asia/Kolkata');
    $today = date("H:i:s"); 
    $dt1=date('Y-m-d');

    $query="SELECT * FROM `Assign_Project` WHERE project_id='$project_id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
            $closid=$row1['Closing_Manager'];
        }              
        $perclose = explode(',' , $closid);
?> 

<?php
    $checkbox1=$_POST['configuration'];  
    $chk="";
    if (is_array($checkbox1)) {
        $chk = implode(",", $checkbox1);
    } else {
        $chk = $checkbox1;
    }
    
    if(!empty($cpid)){
        if (is_numeric($cpid)) {
            $cpid1 = $cpid;
        } else {
            $cpquery = "INSERT INTO `CP_Details`(`date`,`name`,`mobile`,`company`,`rera`,`username`,`password`,`status`)
                                        VALUES('$dt1','$cpid','$srcphone','$srccompany','$rera','$srcphone','$srcphone','1')";
            if ($con->query($cpquery) === TRUE) {
                $cplast_id = $con->insert_id;
            }
            $cpid1 = "$cplast_id";
            $srcname = "$cpid";
        }
    }
    
    $query="SELECT * FROM `Customer_Details` where status='1'";
    $result=mysqli_query($con,$query);
    $rowcount = mysqli_num_rows( $result );

    if($visittype == 'cpvisit' && $status11=='2'){
            $query="UPDATE Customer_Details SET visit_time='$today',receptionid='$recp_id',visit_date='$dt1',fname='$fullname',lname='$lastname',mobile='$mobile',email='$email',resaddress='$resaddress',age='$age',respin='$respin',
            configur='$chk',budget='$budget',construct='$construction',buyingpurpose='$buyingpurpose',visit='$visit',cpid='$cpid1',sourceid='$srcid',visitemail='$srcemail',visitname='$srcname',visitmobile='$srcphone',visitcompany='$srccompany',visitrera='$rera',status='1' where id='$custid' and status='2'";
    }else if($visittype == 'televisit' && $status11=='2'){
            $query="UPDATE Customer_Details SET visit_time='$today',receptionid='$recp_id',visit_date='$dt1',fname='$fullname',lname='$lastname',mobile='$mobile',email='$email',resaddress='$resaddress',age='$age',respin='$respin',
            configur='$chk',budget='$budget',construct='$construction',buyingpurpose='$buyingpurpose',status='1' where id='$custid' and status='2'";
    }else {
        $query="INSERT INTO Customer_Details (`projectid`,`receptionid`,`visit_date`, `visit_time`, `customervisit`, `fname`, `lname`, `mobile`, `email`, `resaddress`,`age`,`respin`,`configur`, `budget`, `construct`, `buyingpurpose`, `visit`,`cpid`,`teleid`,`sourceid`,`visitemail`,`visitname`, `visitmobile`, `visitcompany`, `visitrera`,`status`)
                                VALUES ('$project_id','$recp_id','$dt1','$today','$visittype','$fullname','$lastname','$mobile','$email','$resaddress','$age','$respin','$chk','$budget','$construction','$buyingpurpose','$visit','$cpid1','$teleid','$srcid','$srcemail','$srcname','$srcphone','$srccompany','$rera','1')";
    }
    if($con->query($query) == TRUE)
        {
        if($visittype!='cpvisit' && $visittype!='televisit'){ $custid = $con->insert_id; }
        
        $newquery = "INSERT INTO `Notification`(`project_id`,`notify_head`,`notify_name`, `notify_msg`, `cust_id`, `notify_to`, `notify_from`,`notify_to_role`, `notify_from_role`, `notify_status`, `cstatus`)
            VALUES('$project_id','New Customer Visited','$fullname $lastname' ,'needs $chk Flat in $budget','$custid','','$recp_id','4','5','inserted','1')";
            $result=mysqli_query($con,$newquery);
      
       if ($cpid1 != '')
       {
            $newquery1 = "INSERT INTO `Notification`(`project_id`,`notify_date`,`notify_time`,`notify_head`,`notify_name`, `notify_msg`, `notify_to`, `cust_id`,`notify_from`,`notify_to_role`, `notify_from_role`, `notify_status`, `cstatus`)
            VALUES('$project_id','$dt1','$today','Your Client Visited Our Site','$fullname $lastname' ,'needs $chk Flat in $budget','$cpid1','$custid','$recp_id','6','5','inserted','1')";
            $result1=mysqli_query($con,$newquery1);
        }
    }
    else
    {
        echo "Error : " .$query. "<br>" . $con->error;
    }
?>
<html>
<head>
	  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <title>Visitor Form</title>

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
	<body style="background:#000000b8">
	    <div class="modal animated rollIn text-left show" id="rollIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel41" aria-hidden="true" style="display:none">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header"><h4 class="modal-title" id="myModalLabel41">Allocation</h4></div>
					<form action="updatecm.php" method="post" style="width: 100%;">
						<input type="hidden" name="custid" id="custid" value="<?= $custid ?>">
						<input type="hidden" name="page" id="page" value="visitform.php"> 
						<div class="modal-body">
                            <label>Closing / Sales Manager </label>
							<div class="form-group">
								<select id="clossingmanager" name="clossingmanager" class="form-control">
									<?php
									foreach($perclose as $i =>$newcloseid) {
                                    //echo $i.' '.$newcloseid .'</br>';
                                        $query2="SELECT * FROM `Staff` where status!='0' AND role_id='4' AND staff_id = '$newcloseid'";
                                        $result2=mysqli_query($con,$query2);
										while($row2=mysqli_fetch_array($result2))
                                        {    
                                            $id1=$row2['staff_id'];
                                            $mainid2=$row2['fullname'];
                  	                        echo '<option value="'.$id1.'">'.$mainid2.'</option>';
                                        }
                                    } 
                                    ?>
								</select>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn grey btn-secondary" onclick="skip()">Skip</button>
							<button type="submit" class="btn btn-primary">Save</button></a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</body>
</html>

<?php 
    echo '<script type="text/javascript">
    Swal.fire({
        icon: "success",
        title: "Visitor Data Saved",
      }).then(function(){document.getElementById("rollIn").style.display="block";})
      
      function skip(){
          window.location.href = "visitform.php";
      }
    </script>';
?>






