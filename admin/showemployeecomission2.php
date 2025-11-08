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
                                        <div class="col-md-3">
                                            <!-- Price -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">From:</label>
                                                <div class="col-md-6 input-group">
                                                    <input required type="date"  required class="form-control" id="fromDate" name="fromDate" value='<?php if(isset($_POST["submit"])) { echo $_POST["fromDate"]; }  ?>'>
                                                </div>
                                            </div>


                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-md-3">
                                           
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">To:</label>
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
                                                        <option value="">All Employee</option>
                                                        <?php
                                                        $sql = "SELECT * FROM employee_master";
                                                        $result = $conn->query($sql);
                                                        while ($row = $result->fetch()) {
                                                        echo "<option value='".$row['employee_id']."'>".$row['employee_name']."</option>";
                                                        }
                                                        ?>
                                                        </select>
                                                </div>
                                            </div>

                                        </div>

                                         <!-- Right Column -->
                                        <div class="col-md-3">
                                            
                                            <div class="form-group row">
                                                
                                                <div class="col-md-8 input-group">
                                                   <button type='submit' name='submit' class='btn btn-info'>Submit</button>
                                                   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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

                        echo "<h5 style='text-align: center;'>From : <b>".date("d-m-Y", strtotime($fromDate))."</b> To <b>".date("d-m-Y", strtotime($toDate))."</b></h5>";
                        if($_POST["employee_id"]!="")
                        {   
                            echo "<h5 style='text-align: center;'>Employee Name : <b>".getemployee_name($conn, $employee_id)."</b></h5>";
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
                                <th>Work</th>
                                <th>All Employee</th>
                                <th>Total</th>
                                <th>Commision</th>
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
                                $sql = "SELECT * FROM employeecommision WHERE ( adddate BETWEEN '".$fromDate."' AND '".$toDate."') ";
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
                                    $serviceDetails = getServiceInfo($conn,$row['invcesrvcid']);
                                    $employeeNames = "";
                                    $employeeNamesList = explode(",", $serviceDetails['employee_id']);
                                    for($i=0;$i<count($employeeNamesList);$i++)
                                    {
                                        if($i==0)
                                        {
                                            $employeeNames = getemployee_name($conn, $employeeNamesList[$i]);
                                        }
                                        else
                                        {
                                            $employeeNames = $employeeNames." , ".getemployee_name($conn, $employeeNamesList[$i]);
                                        }
                                    }
                                    echo "<tr>
                                            <td>".$srno."</td>
                                            <td>".getcustomer_name($conn, $row['custid'])."</td>
                                            <td>".getservice_name($conn, $serviceDetails['service_id'])."</td>
                                            <td>".$employeeNames."</td>
                                            <td>".$row['totalamt']."</td>
                                            <td>".$row['payable']."</td>
                                            <td>".date("d-F-Y", strtotime($row['adddate']))."</td>
                                    </tr>";
                                    $totalIncome = $totalIncome + $row['payable'];
                                    $totalComsn = $totalComsn +  $row['totalamt'];
                                }
                            }
                            ?>
                            <tr>
                                <th colspan="4" style="text-align: right;"><h4>Total</h4></th>
                                <th><h4>Rs.<b><?php echo $totalIncome;?></b></h4></th>
                                <th><h4>Rs.<b><?php echo $totalComsn;?></b></h4></th>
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
