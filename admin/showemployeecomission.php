<?php
include("../db/db.php");
include("header.php");

function getServiceInfo($conn,$invcesrvcid)
{
    $sqlGetCust = "SELECT * FROM invoiceservices WHERE invcesrvcid = '".$invcesrvcid."'";
    $result = $conn->query($sqlGetCust);
    $rowCustInfo = $result->fetch(PDO::FETCH_ASSOC);
    return $rowCustInfo;
}

function getProductInfo($conn,$invcprodid)
{
    $sqlGetCust = "SELECT * FROM invoiceproducts WHERE invcprodid = '".$invcprodid."'";
    $result = $conn->query($sqlGetCust);
    $rowCustInfo = $result->fetch(PDO::FETCH_ASSOC);
    return $rowCustInfo;
}


function getEmployeepercentage($conn,$employee_id)
{
    $sql_gel_all = "SELECT * FROM `employee_master` WHERE employee_id = '$employee_id'";
   // echo $sql_gel_all;
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();
    return $row['comission_per'];
}

function getEmployeepercentageProduct($conn,$employee_id)
{
    $sql_gel_all = "SELECT * FROM `employee_master` WHERE employee_id = '$employee_id'";
   // echo $sql_gel_all;
    $STHAlls = $conn->query($sql_gel_all);
    $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STHAlls->fetch();
    return $row['comission_product'];
}

?>
<script type="text/javascript">
    function printDiv(divId) {
     var printContents = document.getElementById(divId).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="container-fluid" style="margin-top: 10px;">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Employee Comission</h5>
            </div>
            <!-- Form Section -->
            <section class="content" style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal" action="#" method="POST" enctype="multipart/form-data" id="myForm">
                                   
                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-md-2">
                                            <!-- Price -->
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">From:</label>
                                                <div class="col-md-9 input-group">
                                                    <input required type="date"  required class="form-control" id="fromDate" name="fromDate" value='<?php if(isset($_POST["submit"])) { echo $_POST["fromDate"]; }  ?>'>
                                                </div>
                                            </div>


                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-md-2">
                                           
                                            <div class="form-group row">
                                                <label class="col-md-2 col-form-label">To:</label>
                                                <div class="col-md-9 input-group">
                                                    <input required type="date" required class="form-control" id="toDate" name="toDate" placeholder="expenses details" value='<?php if(isset($_POST["submit"])) { echo $_POST["toDate"]; }  ?>'>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-3">
                                           
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Name</label>
                                                <div class="col-md-9 input-group">
                                                     <select name="employee_id" class="form-control" id="employee_id">
                                                        
                                                        <?php
                                                        $sql = "SELECT * FROM employee_master";
                                                        $result = $conn->query($sql);
                                                        while ($row = $result->fetch()) {
                                                        echo "<option value='".$row['employee_id']."'>".ucwords($row['employee_name'])."</option>";
                                                        }
                                                        ?>
                                                        </select>
                                                </div>
                                            </div>

                                        </div>
                                        
                                        <div class="col-md-3">
                                           
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">type</label>
                                                <div class="col-md-9 input-group">
                                                     <select name="comi_type" class="form-control" id="comi_type" required>
                                                        
                                                      <option value="Service">Service</option>
                                                      <option value="Product">Product</option>
                                                        </select>
                                                </div>
                                            </div>

                                        </div>

                                         <!-- Right Column -->
                                        <div class="col-md-2">
                                            
                                            <div class="form-group row">
                                                
                                                <div class="col-md-8 input-group">
                                                   <button type='submit' name='submit' class='btn btn-info'>Submit</button>
                                                   &nbsp;&nbsp;&nbsp;&nbsp;
                                                   <button type='button' name='submit' class='btn btn-warning' onclick="printDiv('printableArea')">Print</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Expenses Master Table -->
            <div class="card" id="printableArea">
                <div class="card-header">
                    <h3 style="text-align: center;">Comission Tables</h3>
                    <?php
                    if(isset($_POST["submit"]))
                    {
                        $fromDate = $_POST["fromDate"];
                        $toDate = $_POST["toDate"];
                        $employee_id = $_POST["employee_id"];
                        $comi_type = $_POST["comi_type"];

                        echo "<h5 style='text-align: center;'>From : <b>".date("d-m-Y", strtotime($fromDate))."</b> To <b>".date("d-m-Y", strtotime($toDate))."</b></h5>";
                        if($_POST["employee_id"]!="")
                        {   
                            echo "<h5 style='text-align: center;'>Employee Name : <b>".ucwords(getemployee_name($conn, $employee_id))."</b></h5>";
                        }
                    }
                    ?>
                </div>
                <div class="card-body">
                    <table id="example4" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>SrNo.</th>
                                <th>Cust Name</th>
                                <th>Work/Product</th>
                                <th>Details</th>
                                <th>All Employee</th>
                                <th>Total Bill</th>
                                <th>Commision</th>
                                <th>For Employee</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalIncome = 0;
                            $totalComsn = 0;
                            if(isset($_POST["submit"]))
                            {
                                $srno = 0;
                                $sql = "SELECT * FROM employeecommision WHERE details='$comi_type' AND ( adddate BETWEEN '".$fromDate."' AND '".$toDate."') ";
                                if($_POST["employee_id"]!="")
                                {   
                                    $sql = $sql." AND employee_id='".$employee_id."' ";
                                }
                                $sql = $sql."  ORDER BY empcmsnid DESC";
                               //echo $sql;
                                $STH = $conn->query($sql);
                                $STH->setFetchMode(PDO::FETCH_ASSOC);
                                
                                while ($row = $STH->fetch())
                                {
                                    $srno ++;
                                    $names = "";
                                    $employeeNames = "";
                                    $commisionPercentage = 0;
                                    if($row['invcesrvcid']!="" && $row['invcprodid']!="")
                                    {
                                        if($row['invcesrvcid']!='0')
                                        {
                                            $commisionPercentage = floatval(getEmployeepercentage($conn,$employee_id));
                                            $serviceDetails = getServiceInfo($conn,$row['invcesrvcid']);
                                            $names = getservice_name($conn, $serviceDetails['service_id']);
                                            $employeeNamesList = explode(",", $serviceDetails['employee_id']);
                                            for($i=0;$i<count($employeeNamesList);$i++)
                                            {
                                                if($i==0)
                                                {
                                                    $employeeNames = ucwords(getemployee_name($conn, $employeeNamesList[$i]));
                                                }
                                                else
                                                {
                                                    $employeeNames = $employeeNames." , ".ucwords(getemployee_name($conn, $employeeNamesList[$i]));
                                                }
                                            }
                                        }
                                        else
                                        {
                                            $commisionPercentage = floatval(getEmployeepercentageProduct($conn,$employee_id));
                                            $productDetails = getProductInfo($conn,$row['invcprodid']);
                                            $names = getProductName($conn, $productDetails['product_id']);
                                            $employeeNames = "";
                                            $employeeNamesList = explode(",", $productDetails['employee_id']);
                                            for($i=0;$i<count($employeeNamesList);$i++)
                                            {
                                            if($i==0)
                                            {
                                                $employeeNames = ucwords(getemployee_name($conn, $employeeNamesList[$i]));
                                            }
                                            else
                                            {
                                                $employeeNames = $employeeNames." , ".ucwords(getemployee_name($conn, $employeeNamesList[$i]));
                                            }
                                            }
                                        }
                                    }

                                    $comsion = ($commisionPercentage * floatval($row['payable'])) / 100;

                                    echo "<tr>
                                            <td>".$srno."</td>
                                            <td>".getcustomer_name($conn, $row['custid'])."</td>
                                            <td>".$row['details']."</td>
                                            <td>".$names."</td>
                                            <td>".$employeeNames."</td>
                                            <td>".number_format($row['totalamt'],2)."</td>
                                            <td>".number_format($row['payable'],2)."</td>
                                            <td>".number_format($comsion,2)."</td>
                                            <td>".date("d-F-Y", strtotime($row['adddate']))."</td>
                                    </tr>";
                                    $totalIncome = $totalIncome + $row['payable'];
                                    $totalComsn = $totalComsn +  $comsion;
                                }
                            }
                            ?>
                            <tr>
                                <th colspan="6" style="text-align: right;"><h4>Total</h4></th>
                                <th><h4><b><?php echo number_format($totalIncome,2);?></b></h4></th>
                                <th><h4><b><?php echo number_format($totalComsn,2);?></b></h4></th>
                                <th></th>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
include("footer.php");
?>
