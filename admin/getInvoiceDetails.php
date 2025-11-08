<?php
include("../db/db.php");


if(isset($_GET['getCustInfo']))
{
	$full_name =$_GET['full_name'];
	
	$sql_gel_all="SELECT * FROM `customer_master` WHERE `full_name`='$full_name'";
	//echo $sql_gel_all;
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	//echo "<option value=''>Select</option>";
	$rowAlls = $STHAlls->fetch();
	if($rowAlls)
	{
		$walletamount = getWalletBalance($conn,$rowAlls['id']);
		$myArray = array("custid" => $rowAlls['id'] ,"mobile_number" => $rowAlls['mobile_number'] ,"date_of_birth" => $rowAlls['date_of_birth'],"gender" => $rowAlls['gender'],"address" => $rowAlls['address'],"city" => $rowAlls['city'] ,"walletamount" => $walletamount );
		$myJSON = json_encode($myArray);
		echo $myJSON;
	}
	else
	{
		$myArray = array("custid" => "0" ,"mobile_number" => "" ,"date_of_birth" => "0","gender" => "","address" => "","city" => "","walletamount" => "0");
		$myJSON = json_encode($myArray);
		echo $myJSON;
	}
}


if(isset($_GET['checkmobile']))
{
	$mobile_number =$_GET['mobile_number'];
	
	$sql_gel_all="SELECT * FROM `customer_master` WHERE `mobile_number`='$mobile_number'";
	//echo $sql_gel_all;
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	//echo "<option value=''>Select</option>";
	$rowAlls = $STHAlls->fetch();
	if($rowAlls)
	{
		$walletamount = getWalletBalance($conn,$rowAlls['id']);
		$myArray = array("custid" => $rowAlls['id'] ,"full_name" => $rowAlls['full_name'] ,"mobile_number" => $rowAlls['mobile_number'] ,"date_of_birth" => $rowAlls['date_of_birth'],"gender" => $rowAlls['gender'],"address" => $rowAlls['address'],"city" => $rowAlls['city'] ,"walletamount" => $walletamount);
		$myJSON = json_encode($myArray);
		echo $myJSON;
	}
	else
	{	
		$myArray = array("custid" => "0" ,"mobile_number" => "" ,"date_of_birth" => "0","gender" => "","address" => "","city" => "","walletamount" => "0");
		$myJSON = json_encode($myArray);
		echo $myJSON;
	}
}

if(isset($_GET['getServicePrice']))
{
	$service_id =$_GET['service_id'];
	
	$sql_gel_all="SELECT * FROM `service_master` WHERE `service_id`='$service_id'";
	//echo $sql_gel_all;
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	//echo "<option value=''>Select</option>";
	$rowAlls = $STHAlls->fetch();
	if($rowAlls)
	{
		$gstamt = $rowAlls['price'] * ($rowAlls['gst'] / 100 );

		$discountamt = $rowAlls['price'] * ($rowAlls['discount'] / 100 );

		$amount = $rowAlls['price'] + $gstamt - $discountamt;

		$myArray = array("sprice" => $rowAlls['price'] ,"sgst" => $rowAlls['gst'],"sgstAmount" => $gstamt,"sdiscount" => $rowAlls['discount'],"sdiscountAmount" => $discountamt,"samount" => $amount );

		$myJSON = json_encode($myArray);

		echo $myJSON;
	}
	else
	{
		$myArray = array("sprice" => '0' ,"sgst" => '0',"sgstAmount" => '0',"sdiscount" => '0',"sdiscountAmount" => '0',"samount" => '0' );

		$myJSON = json_encode($myArray);

		echo $myJSON;
	}
}

function ischeck($conn,$appointment_id,$service_id)
{
	$sql_gel_all = "SELECT * FROM invoiceservices WHERE appointment_id ='$appointment_id' AND service_id ='$service_id'";
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	$rowAlls = $STHAlls->fetch();
	if($rowAlls != null)
	{
		return 0;
	}
	else
	{
		return 1;
	}
}

if (isset($_GET['addServicetoinvoice'])) {

    $appointment_id = $_GET['appointment_id'];
    $service_id = $_GET['service_id'];
    $sprice = $_GET['sprice'];
    $sgst = $_GET['sgst'];
    $sgstAmount = $_GET['sgstAmount'];
    $sdiscount = $_GET['sdiscount'];
    $sdiscountAmount = $_GET['sdiscountAmount'];
    $samount = $_GET['samount'];
    $employee_id = $_GET['employee_id'];

    

	$check = ischeck($conn,$appointment_id,$service_id);

//	if($check==1)
	{
		$sqlSave = "INSERT INTO invoiceservices SET appointment_id = '$appointment_id' , service_id = '$service_id' , sprice = '$sprice' , sgst = '$sgst' , sgstAmount = '$sgstAmount' , sdiscount = '$sdiscount' , sdiscountAmount = '$sdiscountAmount' , samount = '$samount' , employee_id = '$employee_id'  ";
		$STH = $conn->query($sqlSave);
		echo "1";
	}
/*	else
	{
		echo "0";
	}*/
}

if(isset($_GET['updateServicePrice']))
{
	$invcesrvcid = $_GET['invcesrvcid'];
	$samount = $_GET['samount'];
	$sdiscountAmount = $_GET['sdiscountAmount'];

	$sqlSave = "UPDATE invoiceservices SET sdiscountAmount = '$sdiscountAmount' , samount = '$samount' WHERE invcesrvcid = '$invcesrvcid'";
	$STH = $conn->query($sqlSave);
}


if (isset($_GET['displayServiceList'])) 
{
	$appointment_id = $_GET['appointment_id'];
	$sql = "SELECT * FROM `invoiceservices` WHERE appointment_id='".$appointment_id."'";
	// echo $sql; 
	$STH = $conn->query($sql);
	$STH->setFetchMode(PDO::FETCH_ASSOC);
	$totalAmount=0;
	$sro=0;
	
	while ($row = $STH->fetch()) 
	{

		$emploee_names='';
		$employee_id = explode(",", $row['employee_id']);;
		for($i=0;$i<count($employee_id);$i++)
		{
			if($i==0)
			{
				$emploee_names = getemployee_name($conn, $employee_id[$i]) ;	
			}
			else
			{
				$emploee_names = $emploee_names.', '.getemployee_name($conn, $employee_id[$i]) ;
			}
		}
		echo "<tr>
			<td><input hidden class='form-control' id='invcesrvcid' value='".$row['invcesrvcid']."'>".getservice_name($conn, $row['service_id']) ."</td>
			<td>".$emploee_names."</td>
			<td>".$row['sprice']."</td>
			<td>".$row['sgst']."</td>
			<td>".$row['sgstAmount']."</td>
			<td>".$row['sdiscount']."</td>
			<td><input class='form-control' type='number' value='".$row['sdiscountAmount']."'></td>
			<td>".$row['samount']."</td>
			<td>
			<button type='button' class='btn-warning' value='".$row['invcesrvcid']."|".$sro."' onclick='updateService(this.value)'>U</button>
			<button type='button' class='btn-danger' value='".$row['invcesrvcid']."' onclick='removeServices(this.value)'>R</button>
			</td>
		</tr>";
		$sro++;
		$totalAmount = $totalAmount + $row['samount'];
	}
	echo "<tr hidden>
			<td><input class='form-control' id='totalservicetable' name='totalservicetable' value='".$totalAmount."'></td>
		</tr>";

}

if (isset($_GET['removeServices'])) 
{

    $invcesrvcid = $_GET['invcesrvcid'];
	$sqlSave = "DELETE FROM invoiceservices WHERE invcesrvcid = '$invcesrvcid'";
	$STH = $conn->query($sqlSave);
	if($STH)
	{
		echo "1";
	}
	else
	{
		echo "0";
	}
}

//-------------------Product Part apis----------------------------------

if(isset($_GET['getProductPrice']))
{
	$product_id =$_GET['product_id'];
	
	$sql_gel_all="SELECT * FROM `product_master` WHERE `product_id`='$product_id'";
	//echo $sql_gel_all;
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	//echo "<option value=''>Select</option>";
	$rowAlls = $STHAlls->fetch();

	$pro_stock = getstockold($conn, $product_id);

	if($rowAlls)
	{
		$myArray = array("pprice" => $rowAlls['MRP'] ,"pgst" => $rowAlls['GST'],"pdiscount" => $rowAlls['discount'] , "pro_stock" => $pro_stock);
		$myJSON = json_encode($myArray);
		echo $myJSON;
	}
	else
	{
		$myArray = array("pprice" => "0" ,"pgst" => "0","pdiscount" => "0" ,"pro_stock" => $pro_stock);
		$myJSON = json_encode($myArray);
		echo $myJSON;
	}
}

function ischeckProduct($conn,$appointment_id,$product_id)
{
	$sql_gel_all = "SELECT * FROM invoiceproducts WHERE appointment_id ='$appointment_id' AND product_id ='$product_id'";
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	$rowAlls = $STHAlls->fetch();
	if($rowAlls != null)
	{
		return 0;
	}
	else
	{
		return 1;
	}
}

if (isset($_GET['addProductInvoice'])) {

    $appointment_id = $_GET['appointment_id'];
    $product_id = $_GET['product_id'];
    $pprice = $_GET['pprice'];
    $qty = $_GET['qty'];
    $pgst = $_GET['pgst'];
    $pgstAmount = $_GET['pgstAmount'];
    $pdiscount = $_GET['pdiscount'];
    $pdiscountAmount = $_GET['pdiscountAmount'];
    $pamount = $_GET['pamount'];
    $employee_id = $_GET['employee_id'];
    

	$check = ischeckProduct($conn,$appointment_id,$product_id);

	if($check==1)
	{
		$sqlSave = "INSERT INTO invoiceproducts SET appointment_id = '$appointment_id' , product_id = '$product_id' , pprice = '$pprice' , qty = '$qty' , pgst = '$pgst' , pgstAmount = '$pgstAmount' , pdiscount = '$pdiscount' , pdiscountAmount = '$pdiscountAmount' , pamount = '$pamount', employee_id = '$employee_id'";
		$STH = $conn->query($sqlSave);
		echo "1";
	}
	else
	{
		echo "0";
	}
}

if(isset($_GET['updateProductPrice']))
{
	$invcprodid = $_GET['invcprodid'];
	$pamount = $_GET['pamount'];
	$pdiscountAmount = $_GET['pdiscountAmount'];

	$sqlSave = "UPDATE invoiceproducts SET pdiscountAmount = '$pdiscountAmount' , pamount = '$pamount' WHERE invcprodid = '$invcprodid'";
	$STH = $conn->query($sqlSave);
}


if (isset($_GET['displayProductList'])) 
{
	$appointment_id = $_GET['appointment_id'];
	$sql = "SELECT * FROM `invoiceproducts` WHERE appointment_id='".$appointment_id."'";
	// echo $sql; 
	$STH = $conn->query($sql);
	$STH->setFetchMode(PDO::FETCH_ASSOC);
	$totalAmount=0;
	$sro = 0;
	while ($row = $STH->fetch()) 
	{
		$emploee_names='';
		$employee_id = explode(",", $row['employee_id']);;
		for($i=0;$i<count($employee_id);$i++)
		{
			if($i==0)
			{
				$emploee_names = getemployee_name($conn, $employee_id[$i]) ;	
			}
			else
			{
				$emploee_names = $emploee_names.', '.getemployee_name($conn, $employee_id[$i]) ;
			}
		}
		echo "<tr>
			<td><input hidden class='form-control' id='invcprodid' value='".$row['invcprodid']."'>".getProductName($conn, $row['product_id']) ."</td>
			<td>".$emploee_names."</td>
			<td>".$row['pprice']."</td>
			<td>".$row['qty']."</td>
			<td>".$row['pgst']."</td>
			<td>".$row['pgstAmount']."</td>
			<td>".$row['pdiscount']."</td>
			<td><input class='form-control' type='number' value='".$row['pdiscountAmount']."'></td>
			<td>".$row['pamount']."</td>
			<td>
				<button type='button' class='btn-warning' value='".$row['invcprodid']."|".$sro."'' onclick='updateProducts(this.value)'>U</button>
				<button type='button' class='btn-danger' value='".$row['invcprodid']."' onclick='removeProducts(this.value)'>R</button>
			</td>
		</tr>";
		$sro ++;
		$totalAmount = $totalAmount + $row['pamount'];
	}
	echo "<tr hidden>
			<td><input class='form-control' id='totalproductstable' name='totalproductstable' value='".$totalAmount."'></td>
		</tr>";

}

if (isset($_GET['removeProducts'])) 
{

    $invcprodid = $_GET['invcprodid'];
	$sqlSave = "DELETE FROM invoiceproducts WHERE invcprodid = '$invcprodid'";
	$STH = $conn->query($sqlSave);
	if($STH)
	{
		echo "1";
	}
	else
	{
		echo "0";
	}
}












?>