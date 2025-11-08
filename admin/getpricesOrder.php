<?php
include("../db/db.php");

if(isset($_GET['getAllInfo']))
{
	$vendor_name = $_GET['vendor_name'];
	$sql_gel_all="SELECT * FROM `purchase_orders` WHERE vendor_name='$vendor_name'";
	//echo $sql_gel_all;
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	$rowAlls = $STHAlls->fetch();
	$myArray = array("vendor_address" => $rowAlls['vendor_address'] ,"vendor_mobile" => $rowAlls['vendor_mobile'] ,"vendor_email" => $rowAlls['vendor_email'] ,"vendor_gstin" => $rowAlls['vendor_gstin'] );
	$myJSON = json_encode($myArray);
	echo $myJSON;
}

if(isset($_GET['removeiteminv']))
{
	$podescid = $_GET['podescid'];
	$poid = $_GET['poid'];
	
	//$sql_save="DELETE FROM stock WHERE inoutstock = 'S-$podescid'";
	//$save = $conn->query($sql_save);
	
	$sql_save="DELETE FROM purchase_orders_descriptions WHERE podescid = $podescid";
	$save = $conn->query($sql_save);

}


if(isset($_GET['addtocart']))
{
	$poid = $_GET["poid"];
	$product_id=$_GET["product_id"];
	$qty=$_GET["qty"];
	$price=$_GET["price"];
	$amt=$_GET["amt"];
	$podate=$_GET["podate"];
	$gst=$_GET["gst"];
	$gstamt=$_GET["gstamt"];
	
	$sql="select * from purchase_orders_descriptions where poid='$poid' AND product_id='$product_id'";
	//echo $sql;
	$STH = $conn->query($sql);
	$STH->setFetchMode(PDO::FETCH_ASSOC);
	$row = $STH->fetch();

	if($row)
	{
		echo "1";
	}
	else
	{
		$sql_save="INSERT INTO purchase_orders_descriptions SET poid  = '$poid', product_id = '".$product_id."', amt = '".$amt."', qty = '$qty', price = '$price', gst = '$gst', gstamt = '$gstamt', podate = '$podate'";
		$save = $conn->query($sql_save);
		echo "0";
	}
	

}


if(isset($_GET['displayPurchaseProductList']))
{
	$poid = $_GET["poid"];
	//$poid = $_GET['poid'];
	$sql="SELECT * FROM purchase_orders_descriptions WHERE poid = '$poid'";
	//echo $sql;
	$STH = $conn->query($sql);
	$STH->setFetchMode(PDO::FETCH_ASSOC);
	$totalAmountis=0.0;
	$totalGSTAmt=0.0;
	$nettotal = 0.0;
	$count=0;
	while($row = $STH->fetch())
	{
		$count++;
		$totalAmountis = $totalAmountis + $row['amt'];
		$totalGSTAmt = $totalGSTAmt + $row['gstamt'];
		$nettotal = $nettotal + ($row['price'] * $row['qty']);
		echo "<tr align='center'>
		<td>".$count."</td>
		<td align='left' colspan='3'>".getProductName($conn,$row['product_id'])."</td>
		<td>".$row['price']."</td>
		<td>".$row['qty']."</td>
		<td>".$row['gst']."</td>
		<td>".$row['gstamt']."</td>
		<td>".$row['amt']."</td>
		<td><button type='button' class='btn btn-danger' id='btnrmvoside' name='btnrmvoside'  value='".$row['podescid']."' onclick='removeiteminv(this.value)'>Remove</button></td>
	  </tr>";
	}
	echo "<tr align='right'>
		<td colspan='8'>Net Total</td>
		<td><input class='form-control' type='number' readonly id='nettotal' name='nettotal' value='".$nettotal."'></td>
		<td></td>
	  </tr>";
	echo "<tr align='right'>
		<td colspan='8'>GST Ammount</td>
		<td><input class='form-control' type='number' readonly id='totalGST' name='totalGST' value='".$totalGSTAmt."'></td>
		<td></td>
	  </tr>";
	echo "<tr align='right'>
		<td colspan='8'>Total</td>
		<td><input class='form-control' type='number' readonly id='total' name='total' value='".$totalAmountis."'></td>
		<td></td>
	  </tr>";
}

?>