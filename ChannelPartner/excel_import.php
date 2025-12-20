<?php
session_start();

include("../db.php");

extract($_POST);
if(isset($_POST['export'])){
	
if(isset($_GET['id'])){
	$id = $_GET['id'];
	
header("Content-Type: application/xls");    
header("Content-Disposition: attachment; filename=Lead.xls");  
header("Pragma: no-cache"); 
header("Expires: 0");

$sep = "\t";
$sdate = date("d-m-Y",strtotime($txtStartDate));
$edate = date("d-m-Y",strtotime($txtEndDate));
	if($id=="newvisit"){
$sql="SELECT visit_date as 'Lead Date',fname as 'First Name',lname as 'Last Name',mobile as 'Mobile 1',email as 'Email 1',cmpname as 'Company',resaddress as 'Address1',offlocal as 'Address2',rescity  as  'City',respin as 'Postal Code',visit as 'Origin From',sales_manager as 'Owner',src_manager as 'Remarks',visit as 'Account Type',CONCAT(visitdesc, ' ', visitname) as Account,campain as 'Campaign Name',configur as 'Typology' from customer_details where customervisit='newvisit' and status='1' and (visit_date between '$sdate' and '$edate') "; 
}
else if($id=="revisit"){
$sql="SELECT visit_date as 'Lead Date',fname as 'First Name',lname as 'Last Name',mobile as 'Mobile 1',email as 'Email 1',cmpname as 'Company',resaddress as 'Address1',offlocal as 'Address2',rescity  as  'City',respin as 'Postal Code',visit as 'Origin From',sales_manager as 'Owner',src_manager as 'Remarks' from customer_details where customervisit='revisit' and status='1' and (visit_date between '$sdate' and '$edate') ";
}

}
$resultt = $con->query($sql);

while ($property = mysqli_fetch_field($resultt)) { //fetch table field name
    echo $property->name."\t";
}

print("\n");    

while($row = mysqli_fetch_row($resultt))  //fetch_table_data
{
    $schema_insert = "";
    for($j=0; $j< mysqli_num_fields($resultt);$j++)
    {
        if(!isset($row[$j]))
            $schema_insert .= "NULL".$sep;
        elseif ($row[$j] != "")
            $schema_insert .= "$row[$j]".$sep;
        else
            $schema_insert .= "".$sep;
    }
    $schema_insert = str_replace($sep."$", "", $schema_insert);
    $schema_insert = preg_replace("/\r\n|\n\r|\n|\r/", " ", $schema_insert);
    $schema_insert .= "\t";
    print(trim($schema_insert));
    print "\n";
}
}
?>		



					