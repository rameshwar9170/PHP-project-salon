<?php
include("../db/db.php");
include("header.php");
include("whatsapp_functions.php");

$appointment_id='0';
$fromAptTable = '0';
if (isset($_GET['appointment_id']))
{
	$appointment_id = $_GET['appointment_id'];
    $fromAptTable = $_GET['appointment_id'];
}

if (isset($_POST["submitInvoice"]))
{
    $add_date = date("Y-m-d");
    $appointment_id = $_POST['appointment_id'];

    $custid = $_POST['custid'];
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $gender = $_POST['gender'];
    $date_of_birth = $_POST['date_of_birth'];
    $address = $_POST['address'];
    $city = $_POST['city'];

    $totalproductstable = $_POST['totalproductstable'];
    $totalServicePrice = $_POST['totalservicetable'];
    $walletamount = $_POST['walletamount'];
    $walletmsg = "";

    if($custid=='0' || $custid=='')
    {
    	$sqlSave = "INSERT INTO customer_master SET full_name = '$full_name' , mobile_number = '$mobile_number' , gender = '$gender' , date_of_birth = '$date_of_birth' , address = '$address' , city = '$city', add_date = '$add_date'";
	    $STH = $conn->query($sqlSave);
	    $custid = $conn->lastInsertId();
    }
    else
    {
        $sqlSave = "UPDATE customer_master SET full_name = '$full_name' , gender = '$gender' , date_of_birth = '$date_of_birth' , address = '$address' , city = '$city' WHERE id = '$custid'";
        $STH = $conn->query($sqlSave);
    }

    
    $totalPaybleAmount = $_POST['totalPaybleAmount'];
    $payableAmount = $_POST['payableAmount'];
    $paymentType = $_POST['paymentType'];
    $FinalPaybleAmount = $_POST['FinalPaybleAmount'];

    $adddate = $_POST['appointment_date'];

    $totalProductsPrice = $_POST['totalProductsPrice'];

    $time_slot = $_POST['time_slot'];

   	//$service_id = implode(", ", $_POST['serviceTaken']);

    $fromAptTable = $_POST['fromAptTable'];
    
	if($fromAptTable=='0')
	{
	    $sqlSave = "INSERT INTO appointment_master (appointment_id,id, appointment_date, time_slot, note, add_date, enquiry_by) VALUES ('$appointment_id','$custid', '$adddate', '$time_slot', '','$add_date', 'Admin')";
	    //echo $sqlSave;
	    $STH = $conn->query($sqlSave);
    } 

    $sqlSave = "INSERT INTO invoice SET appointment_id = '$appointment_id' , custid = '$custid' , totalPaybleAmount = '$totalPaybleAmount' , payableAmount = '$payableAmount' , FinalPaybleAmount = '$FinalPaybleAmount' , paymentType = '$paymentType' , adddate = '$adddate', totalServicePrice = '$totalServicePrice', totalProductsPrice = '$totalProductsPrice'";
    $STH = $conn->query($sqlSave);

    $invoiceid = $conn->lastInsertId();

    $sqlSave = "UPDATE appointment_master SET invoiceid = '$invoiceid' WHERE appointment_id = '$appointment_id'";
    $STH = $conn->query($sqlSave);

    $sqlSave = "UPDATE invoiceservices SET invoiceid = '$invoiceid' WHERE appointment_id = '$appointment_id'";
    $STH = $conn->query($sqlSave);

    $sqlSave = "UPDATE invoiceproducts SET invoiceid = '$invoiceid' WHERE appointment_id = '$appointment_id'";
    $STH = $conn->query($sqlSave);


    $sql_gel_all="SELECT * FROM `invoiceservices` WHERE `invoiceid`='".$invoiceid."'";
	$STHAlls = $conn->query($sql_gel_all);
	$STHAlls->setFetchMode(PDO::FETCH_ASSOC);
	while($rowAlls = $STHAlls->fetch())
	{
		$payable = 0;
	 	$employee_idList = explode(",", $rowAlls['employee_id']);
	 	$totalAmount = $rowAlls['samount'];
	 	$coutofemp = count($employee_idList);
        $payable= floatval($totalAmount / $coutofemp);
        for($i=0;$i<count($employee_idList);$i++)
        {
			$sqlSave = "INSERT employeecommision SET custid = '$custid' , invoiceid = '$invoiceid', employee_id = '".$employee_idList[$i]."', invcesrvcid = '".$rowAlls['invcesrvcid']."', invcprodid = '0', totalamt = '".$rowAlls['samount']."', payable = '$payable', adddate = '$adddate',details='Service'";
	   		$STH = $conn->query($sqlSave);
	   	}
	}

    $sql_gel_all="SELECT * FROM `invoiceproducts` WHERE `invoiceid`='".$invoiceid."'";
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    while($rowAlls = $STHAlls->fetch())
    {
        $product_id = $rowAlls['product_id'];
        $qty = $rowAlls['qty'];
        $oldqty = getstockold($conn, $product_id);
        $totalqty = $oldqty - $qty;
        // Insert stock using prepared statement
        $sql_save="INSERT INTO stcokinfo SET product_id = '".$rowAlls['product_id']."',poid = '0',invocieid = '".$invoiceid."',inoutentry = '0',details = 'Invoiece Generated',oldqty = '".$oldqty."',newqty = '".$qty."',totalqty = '".$totalqty."',adddate = '".$add_date."'";
        $save = $conn->query($sql_save);

        $payable = 0;
        $employee_idList = explode(",", $rowAlls['employee_id']);
        $totalAmount = $rowAlls['pamount'];
        $coutofemp = count($employee_idList);
        $payable= floatval($totalAmount / $coutofemp);
        for($i=0;$i<count($employee_idList);$i++)
        {
            $sqlSave = "INSERT employeecommision SET custid = '$custid' , invoiceid = '$invoiceid', employee_id = '".$employee_idList[$i]."', invcprodid = '".$rowAlls['invcprodid']."', invcesrvcid = '0', totalamt = '".$rowAlls['pamount']."', payable = '$payable', adddate = '$adddate',details='Product'";
            $STH = $conn->query($sqlSave);
        }
    }


    $msg="Dear, ".$full_name."%0aThank you for taking service at C3 Salon ! Here are your invoice details:%0aDate: ".$adddate."%0aTime: ".$time_slot."%0a ";

	if($walletamount!='0')
	{
		$details = "Invoice ID : ".$invoiceid;
		if($walletamount > $totalServicePrice)
	    {
	        $remainingAmount =  $walletamount - $totalServicePrice;
	        $sqlSave = "INSERT INTO wallets (cust_id, details, debitcredit, date, amount , balance) 
	                    VALUES ('$custid', '$details', '0', '".date("Y-m-d")."', '$totalServicePrice', '$remainingAmount')";
	        $STH = $conn->query($sqlSave);
            $msg = $msg." Your Wallet Balance Is : Rs.".$remainingAmount." /-";

            $sqlSave = "UPDATE invoice SET walletAmount = '$totalServicePrice' WHERE invoiceid = '$invoiceid'";
            $STH = $conn->query($sqlSave);
	    }
	    else
	    {
            $sqlSave = "UPDATE invoice SET walletAmount = '$walletamount' WHERE invoiceid = '$invoiceid'";
            $STH = $conn->query($sqlSave);

	    	$sqlSave = "INSERT INTO wallets (cust_id, details, debitcredit, date, amount , balance) 
	                    VALUES ('$custid', '$details', '0', '".date("Y-m-d")."', '$walletamount', '0')";
	        $STH = $conn->query($sqlSave);
	    }
	}
	

    $msg = $msg." Location: C3 Unisex Salon, 1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,behind Mahendra jewllers building,opposite mascot shop,Kolhapur,Maharashtra-416008";

    // No WhatsApp sending on submit per requirement. Sending will be done via button click on the next page.
    
    // Redirect to invoice details page instead of WhatsApp web
    echo '<script type="text/javascript">
        alert("Invoice created successfully! Invoice ID: '.$invoiceid.'");
        window.location.href = "invoice_details.php?orderid='.$invoiceid.'";
        </script>';
}





if (isset($_GET['appointment_id']))
{

$sql_get_aptmntDetails = "SELECT * FROM `appointment_master` WHERE appointment_id = '$appointment_id'";
$STHAptDetails = $conn->query($sql_get_aptmntDetails);
$STHAptDetails->setFetchMode(PDO::FETCH_ASSOC);
$rowAptDetails = $STHAptDetails->fetch();

$sql_cust_info = "SELECT * FROM `customer_master` WHERE id = '".$rowAptDetails['id']."'";
$STHCustInfo = $conn->query($sql_cust_info);
$STHCustInfo->setFetchMode(PDO::FETCH_ASSOC);
$rowCustInfo = $STHCustInfo->fetch();

}
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">Add Service Details</h1>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <form action="#" method="POST">
                <div class="col-md-12">
                    <!-- Customer Information -->
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Customer Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-md-2 control-label">Appointment ID</label>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" readonly name="appointment_id" id="appointment_id" value="<?php if(isset($_GET["appointment_id"])){ echo $appointment_id; } else { $sql_Qry = "SELECT MAX(appointment_id) AS max_id FROM appointment_master";
                                               $result = $conn->query($sql_Qry)->fetch(PDO::FETCH_ASSOC);
                                               echo isset($result['max_id']) ? $result['max_id'] + 1 : 1;
                                           } ?>">
                                    <input hidden type="text" name="fromAptTable" id="fromAptTable" value="<?php echo $fromAptTable;?>">
                                </div>

                                <label class="col-md-1 control-label">Mobile</label>
                                    <div class="col-md-2">
                                        <input type="text" onblur="checkmobile()" class="form-control" required id="mobile_number" name="mobile_number" list="customermobileList" value="<?php 
                                        if(isset($_GET["appointment_id"])) { echo $rowCustInfo['mobile_number'];}?>">
                                        <datalist id="customermobileList">
                                        <?php 
                                        $sql_gel_all="SELECT * FROM `customer_master`";
                                       // echo $sql_gel_all;
                                        $STHAlls = $conn->query($sql_gel_all);
                                        $STHAlls->setFetchMode(PDO::FETCH_ASSOC);

                                        while($rowCustNames = $STHAlls->fetch())
                                        {
                                            echo "<option>".$rowCustNames['mobile_number']."</option>";
                                        }
                                        ?>
                                    </datalist>
                                    </div>
                                <label class="col-md-2 control-label">Customer Name</label>
                                <div class="col-md-4">
                                    <input type="text" class="form-control" required name="full_name" id="full_name" value="<?php 
                                        if(isset($_GET["appointment_id"])) { echo $rowCustInfo['full_name'];}?>">
                                    <input hidden type="text" class="form-control"  name="custid" id="custid" value="<?php 
                                        if(isset($_GET["appointment_id"])) { echo $rowCustInfo['id'];}?>">
                                   
                                   
                                </div>
                            </div>
                            <script type="text/javascript">
                                function getCustInfo()
                                {
                                    var full_name=document.getElementById("full_name").value;
                                   // alert(full_name);
                                    var xhttp = new XMLHttpRequest();
                                    xhttp.onreadystatechange = function() {
                                    if (this.readyState == 4 && this.status == 200) {
                                       //alert(this.responseText);
                                        const obj = JSON.parse(this.responseText);
                                        document.getElementById("custid").value = obj.custid;  
                                        document.getElementById("mobile_number").value = obj.mobile_number;  
                                        document.getElementById("date_of_birth").value = obj.date_of_birth;  
                                        document.getElementById("gender").value = obj.gender;  
                                        document.getElementById("address").value = obj.address;  
                                        document.getElementById("city").value = obj.city;  
                                        document.getElementById("walletamount").value = obj.walletamount;  
                                        updateTotal();

                                    }
                                    };
                                 var plinks="getInvoiceDetails.php?getCustInfo=1&full_name="+full_name;
                                 
                                  xhttp.open("GET",plinks , true);
                                  xhttp.send();
                                }

                                function checkmobile()
                                {
                                    var mobile_number=document.getElementById("mobile_number").value;
                                    var custid=document.getElementById("custid").value;
                                   // alert(full_name);
                                    if (mobile_number!='0' || mobile_number!='') 
                                    {
                                        var xhttp = new XMLHttpRequest();
                                        xhttp.onreadystatechange = function() {
                                        if (this.readyState == 4 && this.status == 200) {
                                          // alert(this.responseText);
                                            const obj = JSON.parse(this.responseText);
                                           if (obj.custid=='0') 
                                           {
                                                alert("New Customer");
                                                //document.getElementById("mobile_number").value = ''; 
                                           }
                                           else
                                           {
                                         //   alert(this.responseText);
                                            document.getElementById("custid").value = obj.custid;  
                                            document.getElementById("full_name").value = obj.full_name;  
                                            document.getElementById("mobile_number").value = obj.mobile_number;  
                                            document.getElementById("date_of_birth").value = obj.date_of_birth;  
                                            document.getElementById("gender").value = obj.gender;  
                                            document.getElementById("address").value = obj.address;  
                                            document.getElementById("city").value = obj.city;
                                            document.getElementById("walletamount").value = obj.walletamount;    
                                            updateTotal();
                                           }
                                           
                                        }
                                        };
                                        var plinks="getInvoiceDetails.php?checkmobile=1&mobile_number="+mobile_number;
                                     
                                          xhttp.open("GET",plinks , true);
                                          xhttp.send();
                                    }

                                    
                                }
                            </script>
                            <div id="customer_details">
                                <div class="form-group row">
                                    
                                   <label class="col-md-2 control-label">Gender</label>
                                    <div class="col-md-2">
                                        
                                        <select class="form-control" id="gender" name="gender">
                                            <option value="<?php if(isset($_GET["appointment_id"])) {  echo $rowCustInfo['gender'];}?>"><?php if(isset($_GET["appointment_id"])) {  echo $rowCustInfo['gender'];} else { echo "Select";}?></option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                      <label class="col-md-1 control-label">DOB</label>
                                    <div class="col-md-2">
                                        <input type="date" class="form-control"  id="date_of_birth" name="date_of_birth" value="<?php if(isset($_GET["appointment_id"])) { echo $rowCustInfo['date_of_birth'];}?>">
                                    </div>
                                    
                                     <label class="col-md-1 control-label">City</label>
                                    <div class="col-md-2">
                                        <input type="text" class="form-control" name="city" id="city" value="<?php if(isset($_GET["appointment_id"])) {  echo $rowCustInfo['city'];}?>">
                                    </div>
                                </div>
                                <div class="form-group row" hidden>
                                  
                                    <label class="col-md-2 control-label">Address</label>
                                    <div class="col-md-7">
                                        <input type="text" class="form-control" name="address" id="address" value="<?php if(isset($_GET["appointment_id"])) {  echo $rowCustInfo['address'];}?>">
                                    </div>
                                   
                                </div>
                                
                                <div class="form-group row">
                                  
                                    <label class="col-md-2 control-label">Appointment Date</label>
                                    <div class="col-md-2">
                                        <input type="date" required class="form-control" name="appointment_date" value="<?php if(isset($_GET["appointment_id"])) {  echo $rowAptDetails['appointment_date'];} else { echo date("Y-m-d");}?>">
                                    </div>
                                    <label class="col-md-2 control-label">Appointment Slot</label>
                                    <div class="col-md-2">
                                       <select id="time_slot" name="time_slot" class="form-control" required>
                                        <option value="">Select Time Slot</option>
                                        <?php
                                        $start_time = 9; // Start at 10:00 AM
                                        $end_time = 23;   // End at 9:00 PM
                                        $time_format = 'h:i A'; // 12-hour format with AM/PM

                                        for ($hour = $start_time; $hour <= $end_time; $hour++) {
                                            $slot_time = date($time_format, strtotime("$hour:00"));
                                            echo "<option value='$slot_time'>$slot_time</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                   

                    <!-- Order Description -->
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Service Description</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <table class="table table-bordered" id="exapmpleDescription">
                                    <thead>
                                    <tr>
                                        <th width="20%">Service Name</th>
                                        <th width="20%">Employee</th>
                                        <th width="10%">Price</th>
                                        <th>GST %</th>
                                        <th>GST Amount</th>
                                        <th>Discount %</th>
                                        <th>Discount Amount</th>
                                        <th>Total Amount</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                    </thead>
                                    <tr>
                                        <td>
                                            <select class="form-control select2" id="service_id" name="service_id" onchange="fetchServicePrice()">
                                                <option value="">Service Names</option>
                                                <?php
                                                $products = "SELECT service_id, service_name FROM service_master";
                                                foreach ($conn->query($products) as $product) 
                                                {
                                                    echo "<option value='{$product['service_id']}'>{$product['service_name']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="employee_id[]" multiple class="form-control select2" id="employee_id">
                                        <?php
                                         $sql = "SELECT * FROM employee_master";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch()) {
                                            echo "<option value='".$row['employee_id']."'>".$row['employee_name']."</option>";
                                        }
                                        ?>
                                        </select></td>
                                        <td><input type="text" class="form-control" id="sprice" readonly></td>
                                        <td><input type="text" class="form-control" readonly id="sgst"></td>
                                        <td><input type="text" class="form-control" readonly id="sgstAmount"></td>
                                        <td><input type="text" class="form-control" readonly id="sdiscount"></td>
                                        <td><input type="text" class="form-control" readonly id="sdiscountAmount"></td>
                                        <td><input type="text" class="form-control" readonly id="samount"></td>
                                        <td><button type="button" name="updateitem" id="updateitem" class="btn btn-success" onclick="addServices()">ADD</button></td>
                                    </tr>
                                    <tbody id="order_details">
                                    </tbody>
                                    <tr>
                                        <td style="text-align: right;" colspan="7"><h4>Total Service Charge</h4></td>
                                        <td><input type="text" class="form-control" id="totalServicePrice" name="totalServicePrice" value="0" onblur="updateChangeTotal()"></td>
                                        <td></td>
                                    </tr>
                                </table>
                             </div>
                        </div>
                    </div>
                        <script type="text/javascript">

                            function updateService(srandinvcesrvcid)
                            {
                                //
                                const myArray = srandinvcesrvcid.split("|");

                                var srno = parseInt(myArray[1]);
                                var invcesrvcid = myArray[0];
                                srno = parseInt(srno) + 2;

                                var sprice = parseFloat(document.getElementById("exapmpleDescription").rows[srno].cells[2].innerHTML);
                                var sgst = parseFloat(document.getElementById("exapmpleDescription").rows[srno].cells[3].innerHTML);
                                var discountPer = parseFloat(document.getElementById("exapmpleDescription").rows[srno].cells[5].innerHTML);
                                var sdiscountAmount = parseFloat(document.getElementById("exapmpleDescription").rows[srno].cells[6].children[0].value);

                                var samount = (sprice + ((sprice * sgst)/100 ) ) - ((sprice * discountPer)/100 ) - sdiscountAmount ; 

                               // alert(samount);

                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                   // alert(this.responseText);
                                    displayServiceList();
                                }
                                };
                                var plinks="getInvoiceDetails.php?updateServicePrice=1&invcesrvcid="+invcesrvcid+"&sdiscountAmount="+sdiscountAmount+"&samount="+samount;
                                xhttp.open("GET",plinks , true);
                                xhttp.send();
                            }

                            function updateChangeTotal()
                            {
                                document.getElementById("totalServicePrice").value =document.getElementById("totalServicePrice").value;

                                document.getElementById("totalPaybleAmount").value =document.getElementById("totalServicePrice").value;

                                document.getElementById("totalProductsPrice").value =document.getElementById("totalproductstable").value; 

                                var prodAmt =  parseFloat(document.getElementById("totalproductstable").value);
                                var totalServicePrice =  parseFloat(document.getElementById("totalServicePrice").value);

                                var walletamount = parseFloat(document.getElementById("walletamount").value);
                                var remainingAmount = 0 ;

                                if(walletamount < totalServicePrice)
                                {
                                    remainingAmount = totalServicePrice - walletamount;
                                }
                                
                                document.getElementById("FinalPaybleAmount").value = remainingAmount + prodAmt;
                                document.getElementById("payableAmount").value = remainingAmount + prodAmt;
                                
                            }
                            function updateTotal()
                            {
                                document.getElementById("totalServicePrice").value =document.getElementById("totalservicetable").value;

                                document.getElementById("totalPaybleAmount").value =document.getElementById("totalservicetable").value;

                                document.getElementById("totalProductsPrice").value =document.getElementById("totalproductstable").value; 

                                var prodAmt =  parseFloat(document.getElementById("totalproductstable").value);
                                var totalServicePrice =  parseFloat(document.getElementById("totalServicePrice").value);

                                var walletamount = parseFloat(document.getElementById("walletamount").value);
                                var remainingAmount = 0 ;

                                if(walletamount < totalServicePrice)
                                {
                                    remainingAmount = totalServicePrice - walletamount;
                                }
                                
                                document.getElementById("FinalPaybleAmount").value = remainingAmount + prodAmt;
                                document.getElementById("payableAmount").value = remainingAmount + prodAmt;
                            }

                            function fetchServicePrice()
                            {
                                 var service_id=document.getElementById("service_id").value;
                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    //alert(this.responseText);
                                    const obj = JSON.parse(this.responseText);
                                    document.getElementById("sprice").value = obj.sprice;  
                                    document.getElementById("sgst").value =  obj.sgst;  
                                    document.getElementById("sgstAmount").value =  obj.sgstAmount;  
                                    document.getElementById("sdiscount").value =  obj.sdiscount;  
                                    document.getElementById("sdiscountAmount").value =  obj.sdiscountAmount;  
                                    document.getElementById("samount").value =  obj.samount;  
                                }
                                };
                             var plinks="getInvoiceDetails.php?getServicePrice=1&service_id="+service_id;
                             
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                            }

                            displayServiceList();

                            function displayServiceList()
                            {
                                var appointment_id=document.getElementById("appointment_id").value;
                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    //alert(this.responseText);
                                   document.getElementById("order_details").innerHTML = this.responseText;  
                                   updateTotal();
                                }
                                };
                             var plinks="getInvoiceDetails.php?displayServiceList=1&appointment_id="+appointment_id;
                             
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                            }

                            function removeServices(invcesrvcid)
                            {
                                //var appointment_id=document.getElementById("appointment_id").value;
                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                   // alert(this.responseText);
                                   displayServiceList(); 
                                }
                                };
                                var plinks="getInvoiceDetails.php?removeServices=1&invcesrvcid="+invcesrvcid;
                                xhttp.open("GET",plinks , true);
                                xhttp.send();
                            }

                            function clearAll()
                            {
                                document.getElementById("service_id").selectedIndex = 0;
                                document.getElementById("sprice").value = 0;
                                document.getElementById("sgst").value = 0;
                                document.getElementById("sgstAmount").value = 0;
                                document.getElementById("sdiscount").value = 0;
                                document.getElementById("sdiscountAmount").value = 0;
                                document.getElementById("samount").value = 0;
                            }

                            function addServices()
                            {
                               
                                var appointment_id=document.getElementById("appointment_id").value;
                                var service_id=document.getElementById("service_id").value;
                                var sprice=document.getElementById("sprice").value;
                                var sgst=document.getElementById("sgst").value;
                                var sgstAmount=document.getElementById("sgstAmount").value;
                                var sdiscount=document.getElementById("sdiscount").value;
                                var sdiscountAmount=document.getElementById("sdiscountAmount").value;
                                var samount=document.getElementById("samount").value;
                                //var employee_id=document.getElementById("");
                                var options = document.getElementById('employee_id').selectedOptions;
                                var employee_id = Array.from(options).map(({ value }) => value);
                                //alert(employee_id);

                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    //alert(this.responseText);
                                    if(this.responseText=='0')
                                    {
                                        alert("Already Added ");
                                    }
                                    displayServiceList();
                                    clearAll();
                                }
                                };
                              var plinks="getInvoiceDetails.php?addServicetoinvoice=1&appointment_id="+appointment_id+"&service_id="+service_id+"&sprice="+sprice+"&sgst="+sgst+"&sgstAmount="+sgstAmount+"&sdiscount="+sdiscount+"&sdiscountAmount="+sdiscountAmount+"&samount="+samount+"&employee_id="+employee_id;
                             // alert(plinks);
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                            }

                        </script>

                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Order Description</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <table class="table table-bordered" id="exampleProductDescri">
                                    <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th width="20%">Employee</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>GST %</th>
                                        <th>GST Amount</th>
                                        <th>Discount %</th>
                                        <th>Discount Amount</th>
                                        <th>Total Amount</th>
                                        <th width="5%">Action</th>
                                    </tr>
                                    </thead>
                                    
                                    <tr>
                                        <td>
                                            <select class="form-control" id="product_id" onchange="fetchProductPrice()">
                                                <option value="">Select Product</option>
                                                <?php
                                                $products = "SELECT product_id, product_name FROM product_master";
                                                foreach ($conn->query($products) as $product) {
                                                    echo "<option value='{$product['product_id']}'>{$product['product_name']}</option>";
                                                }
                                                ?>
                                            </select>
                                            <label style="color:blue;">Stock-<b id="pro_stock">0</b></label>
                                        </td>
                                         <td>
                                            <select name="employee_id_p[]" multiple class="form-control select2" id="employee_id_p">
                                        <?php
                                         $sql = "SELECT * FROM employee_master";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch()) {
                                            echo "<option value='".$row['employee_id']."'>".$row['employee_name']."</option>";
                                        }
                                        ?>
                                        </select></td>
                                        <td><input type="text" class="form-control" readonly id="pprice"></td>
                                        <td><input type="number" class="form-control" id="qty" onblur="calculateTotal()"></td>
                                        <td><input type="text" class="form-control" readonly id="pgst"></td>
                                        <td><input type="text" class="form-control" readonly id="pgstAmount"></td>
                                        <td><input type="text" class="form-control" readonly id="pdiscount"></td>
                                        <td><input type="text" class="form-control" readonly id="pdiscountAmount" ></td>
                                        <td><input type="text" class="form-control" readonly id="pamount"></td>

                                        <td><button type="button" name="updateitem" id="updateitem" class="btn btn-success" onclick="addProducts()">ADD</button></td>
                                    </tr>
                                    <tbody id="product_list">
                                    </tbody>

                                    <tr>
                                        <td style="text-align: right;" colspan="8"><h4>Total Product Charges</h4></td>
                                        <td><input type="text" class="form-control" readonly id="totalProductsPrice" name="totalProductsPrice" value="0"></td>
                                        <td></td>
                                    </tr>
                                </table>
                             </div>
                         <script type="text/javascript">
                            function updateProducts(srandinvcesrvcid)
                            {
                                //
                                const myArray = srandinvcesrvcid.split("|");

                                var srno = parseInt(myArray[1]);
                                var invcprodid = myArray[0];
                                srno = parseInt(srno) + 2;

                                var sprice = parseFloat(document.getElementById("exampleProductDescri").rows[srno].cells[2].innerHTML);
                                var qty = parseFloat(document.getElementById("exampleProductDescri").rows[srno].cells[3].innerHTML);
                                var sgst = parseFloat(document.getElementById("exampleProductDescri").rows[srno].cells[4].innerHTML);
                                var discountPer = parseFloat(document.getElementById("exampleProductDescri").rows[srno].cells[5].innerHTML);
                                var pdiscountAmount = parseFloat(document.getElementById("exampleProductDescri").rows[srno].cells[7].children[0].value);

                                var amtprice = sprice * qty;
                                var pamount = (amtprice + ((amtprice * sgst)/100 ) ) - ((amtprice * discountPer)/100 ) - pdiscountAmount ; 

                                //alert(pamount);

                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                   // alert(this.responseText);
                                    displayProductList();
                                }
                                };
                                var plinks="getInvoiceDetails.php?updateProductPrice=1&invcprodid="+invcprodid+"&pdiscountAmount="+pdiscountAmount+"&pamount="+pamount;
                                xhttp.open("GET",plinks , true);
                                xhttp.send();
                            }


                            function calculateTotal()
                            {
                                var pprice = document.getElementById("pprice").value;
                                var qty = document.getElementById("qty").value;
                                if(qty!='0' || qty!="")
                                {
                                    amount = pprice * qty;
                                    var pgst  = document.getElementById("pgst").value;
                                    var gstamt = amount * (pgst / 100);
                                    document.getElementById("pgstAmount").value = gstamt;
                                    var pdiscount  = document.getElementById("pdiscount").value;
                                    var pdiscountAmount = amount * (pdiscount / 100);
                                    document.getElementById("pdiscountAmount").value = pdiscountAmount;

                                    var pamount = amount + gstamt - pdiscountAmount;
                                    document.getElementById("pamount").value = pamount;
                                }
                            }

                         
                            function fetchProductPrice()
                            {
                                 var product_id=document.getElementById("product_id").value;
                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    //alert(this.responseText);
                                    const obj = JSON.parse(this.responseText);
                                    document.getElementById("pprice").value = obj.pprice;  
                                    document.getElementById("pgst").value = obj.pgst;  
                                    document.getElementById("pdiscount").value = obj.pdiscount; 
                                    document.getElementById("pro_stock").innerHTML=obj.pro_stock;
                                    
                                }
                                };
                             var plinks="getInvoiceDetails.php?getProductPrice=1&product_id="+product_id;
                             
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                            }

                            displayProductList();

                            function displayProductList()
                            {
                                var appointment_id=document.getElementById("appointment_id").value;
                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    //alert(this.responseText);
                                   document.getElementById("product_list").innerHTML = this.responseText;  
                                   updateTotal();
                                }
                                };
                             var plinks="getInvoiceDetails.php?displayProductList=1&appointment_id="+appointment_id;
                             
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                            }

                            function removeProducts(invcprodid)
                            {
                                //var appointment_id=document.getElementById("appointment_id").value;
                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                   // alert(this.responseText);
                                   displayProductList(); 
                                }
                                };
                                var plinks="getInvoiceDetails.php?removeProducts=1&invcprodid="+invcprodid;
                                xhttp.open("GET",plinks , true);
                                xhttp.send();
                            }

                            function clearAllProduct()
                            {
                                document.getElementById("product_id").selectedIndex = 0;
                                document.getElementById("pprice").value = 0;
                                document.getElementById("qty").value = 0;
                                document.getElementById("pgst").value = 0;
                                document.getElementById("pgstAmount").value = 0;
                                document.getElementById("pdiscount").value = 0;
                                document.getElementById("pdiscountAmount").value = 0;
                                document.getElementById("pamount").value = 0;
                            }

                            function addProducts()
                            {
                               
                                var appointment_id=document.getElementById("appointment_id").value;
                                var product_id=document.getElementById("product_id").value;
                                var pprice=document.getElementById("pprice").value;
                                var qty=document.getElementById("qty").value;
                                var pgst=document.getElementById("pgst").value;
                                var pgstAmount=document.getElementById("pgstAmount").value;
                                var pdiscount=document.getElementById("pdiscount").value;
                                var pdiscountAmount=document.getElementById("pdiscountAmount").value;
                                var pamount=document.getElementById("pamount").value;

                                 var options = document.getElementById('employee_id_p').selectedOptions;
                                 var employee_id = Array.from(options).map(({ value }) => value);
                                
                                

                                var xhttp = new XMLHttpRequest();
                                xhttp.onreadystatechange = function() {
                                if (this.readyState == 4 && this.status == 200) {
                                    //alert(this.responseText);
                                    if(this.responseText=='0')
                                    {
                                        alert("Already Added ");
                                    }
                                    displayProductList();
                                    clearAllProduct();
                                }
                                };
                              var plinks="getInvoiceDetails.php?addProductInvoice=1&appointment_id="+appointment_id+"&product_id="+product_id+"&pprice="+pprice+"&qty="+qty+"&pgst="+pgst+"&pgstAmount="+pgstAmount+"&pdiscount="+pdiscount+"&pdiscountAmount="+pdiscountAmount+"&pamount="+pamount+"&employee_id="+employee_id;
                             // alert(plinks);
                              xhttp.open("GET",plinks , true);
                              xhttp.send();
                            }

                        </script>
                        </div>
                    </div>
                    <div class="card card-danger">
                        <div class="card-header">
                            <h3 class="card-title">Payment Details</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-md-2 control-label">Service Amount </label>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" readonly name="totalPaybleAmount" id="totalPaybleAmount" value="0">
                                </div>
                        
                                <label class="col-md-2 control-label">Wallet Balance</label>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" readonly name="walletamount" id="walletamount" value="<?php if(isset($_GET["appointment_id"])) { echo getWalletBalance($conn,$rowAptDetails['id']);} else { echo "0";}?>">
                                </div>
                           
                                <label class="col-md-2 control-label">Final Amount </label>
                                <div class="col-md-2">
                                    <input type="text" class="form-control" readonly name="FinalPaybleAmount" id="FinalPaybleAmount" value="0">
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-md-2 control-label" hidden>Paid Amount</label>
                                <div class="col-md-2" hidden>
                                    <input type="text" class="form-control" name="payableAmount" id="payableAmount" value="0">
                                </div>
                           
                                <label class="col-md-2 control-label">Payment Type</label>
                                <div class="col-md-2">
                                    <select type="text" class="form-control" name="paymentType" id="paymentType">
                                        
                                        <option value="Cash">Cash</option>
                                        <option value="Online">Online</option>
                                    </select>
                                </div>
                            </div>
                            
                        </div>
                    </div>


                    <!-- Submit -->
                    <div class="form-group row">
                        <div class="col-md-12 text-left">
                            <button type="submit" class="btn btn-primary btn-lg active" id="submitInvoice" name="submitInvoice">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<?php
include("footer.php");
?>
