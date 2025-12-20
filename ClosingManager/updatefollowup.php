<?php

class ajaxvalid {

function formValidate(){
        include("../db.php");
        $return = array('Success');
        
        $id2=$_POST['id'];
        $proid=$_POST['proid'];
        $closeid=$_POST['closeid'];
        $date=$_POST['date'];
        $time=$_POST['time'];
        $description=$_POST['description'];
        date_default_timezone_set('Asia/Kolkata');
        $cudate =	date('Y-m-d');
        if($description != ''){
            $sql1 = "INSERT INTO Followup_Details(`visitorid` ,`projectid` ,`closingid` ,`todaydate` ,`nextdate` ,`time` ,`followup_desc` ,`status`)
                                            VALUES ('$id2' ,'$proid' ,'$closeid' ,'$cudate' ,'$date' ,'$time' ,'$description' ,'1')";
            $result =  mysqli_query($con,$sql1);
            $query1="UPDATE Customer_Details set followdate='$date' WHERE id='$id2'";
            $result1 =  mysqli_query($con,$query1);
        } else{
            $sql1 = "INSERT INTO Followup_Details(`visitorid` ,`projectid` ,`closingid` ,`todaydate` ,`followup_desc` ,`status`)
                                        VALUES ('$id2' ,'$proid' ,'$closeid' ,'$cudate' ,'Dead' ,'1')";
            $result =  mysqli_query($con,$sql1);
            $query1="UPDATE Customer_Details set preference='Dead', followtake='1' WHERE id='$id2'";
            $result1 =  mysqli_query($con,$query1);
        }
        return json_encode($return);
    }
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>