<?php


$servername = "127.0.0.1";
$username = "root"; // XAMPP default username
$password = ""; // XAMPP default password (empty)
$dbname = "c3salon";

try {
    $conn = new PDO("mysql:host=$servername;port=3306;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    $conn = null; // Set to null on failure
}

function getWalletBalance($conn,$cust_id)
{
    $balance = 0;
    $sqlGetCust = "SELECT * FROM wallets WHERE cust_id = '".$cust_id."' ORDER BY walletid DESC limit 1";
    $result = $conn->query($sqlGetCust);
    $rowCustInfo = $result->fetch(PDO::FETCH_ASSOC);
    if($rowCustInfo)
    {
        $balance = $rowCustInfo['balance'];
    }
    return $balance;
}


function getmembership_name($conn, $membership_id) {
    $sql_gel_all = "SELECT * FROM `membership_master` WHERE membership_id = '$membership_id'";
   // echo $sql_gel_all;
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['membership_name'];
}


function getProductName($conn, $product_id) {
    $sql_gel_all = "SELECT * FROM `product_master` WHERE product_id = '$product_id'";
   // echo $sql_gel_all;
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['product_name'];
}


function getservice_name($conn, $service_id) 
{
    $ids = explode(", ", $service_id);
    $names = [];
    foreach ($ids as $id) {
        $sql = "SELECT service_name FROM service_master WHERE service_id = '$id'";
        $result = $conn->query($sql);
        if ($result->rowCount() > 0) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $names[] = $row['service_name'];
        }
    }
    return implode(", ", $names);
}

function getemployee_ids($conn, $employee_id) 
{
    $ids = explode(", ", $employee_id);
    $names = [];
    foreach ($ids as $id) {
        $sql = "SELECT * FROM employee_master WHERE employee_id = '$employee_id'";
        //echo $sql;
        $result = $conn->query($sql);
        if ($result->rowCount() > 0) {
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $names[] = $row['employee_name'];
        }
    }
    return implode(", ", $names);
}


function getcustomer_name($conn, $id) {
    $sql_gel_all = "SELECT * FROM `customer_master` WHERE id = '$id'";
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['full_name'];
}

function getcustomer_number($conn, $id) {
    $sql_gel_all = "SELECT * FROM `customer_master` WHERE id = '$id'";
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['mobile_number'];
}

function getemployee_name($conn, $employee_id) 
{
    $sql_gel_all = "SELECT * FROM `employee_master` WHERE employee_id = '$employee_id'";
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['employee_name'];
}


function getbenefit($conn, $membership_id) {
    $sql_gel_all = "SELECT * FROM `membership_master` WHERE membership_id = '$membership_id'";
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['benefit'];
}
function getduration($conn, $membership_id) {
    $sql_gel_all = "SELECT * FROM `membership_master` WHERE membership_id = '$membership_id'";
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();

    if ($row === false) {
        return null; 
    }

    return $row['duration'];
}

function displayDate($dateis)
{
$date=date_create($dateis);
return date_format($date,"d-m-Y");
}

function getstockold($conn, $product_id) 

{
  $sql_gel_all="SELECT totalqty FROM `stcokinfo` WHERE product_id='$product_id' ORDER BY `stcokid` DESC limit 1";
  //echo $sql_gel_all;
  $STHAlls = $conn->query($sql_gel_all);
  $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
  $rowAlls = $STHAlls->fetch();
  if($rowAlls)
  {
    return $rowAlls['totalqty'];
  }
  else
  {
    return '0';
  }
  
}

function getInOutStatus($status)
{
  $statname = "";
  switch ($status) {
    case '1':
      $statname = "Purchased";
      break;
    
    case '0':
      $statname = "Sell";
      break;
  }
  return $statname;
}

//get purchase or sale price
function getPriceinout($conn, $poid, $invocieid, $product_id) 
{
    $price_return='0';

    if($poid!='0')
      {
        $sql_gel_alls="SELECT * FROM `purchase_orders_descriptions` WHERE poid='$poid' AND product_id='$product_id'";
          //echo $sql_gel_all;
        $STHAllss = $conn->query($sql_gel_alls);
        $STHAllss->setFetchMode(PDO::FETCH_ASSOC);
        $rowAllss = $STHAllss->fetch();

        return $rowAllss['amt'];
      }
      else if ($invocieid!='0') 
      {
        $sql_gel_all="SELECT * FROM `invoiceproducts` WHERE invoiceid='$invocieid' AND product_id='$product_id'";
        //echo $sql_gel_all;
        $STHAlls = $conn->query($sql_gel_all);
        $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
        $rowAlls = $STHAlls->fetch();
        return $rowAlls['pamount'];
        
      }
      else
      {
        return '';
      }
  
  
  
}

?>
