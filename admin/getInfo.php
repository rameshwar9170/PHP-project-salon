<?php
include("../db/db.php");



if(isset($_GET['getdataOfMembership']))
{
	$membership_id =$_GET['membership_id'];
	
	$sql_gel_all="SELECT * FROM `membership_master` WHERE `membership_id`='$membership_id'";
	//echo $sql_gel_all;
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	//echo "<option value=''>Select</option>";
	$rowAlls = $STHAlls->fetch();
	if($rowAlls)
	{
	echo $rowAlls['duration']."-".$rowAlls['price']."-".$rowAlls['mainPrice'];
	}
	else
	{
		echo "0-0";
	}
}







?>