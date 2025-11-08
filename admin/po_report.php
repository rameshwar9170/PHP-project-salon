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
                <h5>Purchase Order Report</h5>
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
                    <h3 style="text-align: center;">Purchse Order report table</h3>
                    <?php
                    if(isset($_POST["submit"]))
                    {
                        $fromDate = $_POST["fromDate"];
                        $toDate = $_POST["toDate"];
                        //$employee_id = $_POST["employee_id"];

                        echo "<h5 style='text-align: center;'>From : <b>".date("d-m-Y", strtotime($fromDate))."</b> To <b>".date("d-m-Y", strtotime($toDate))."</b></h5>";
                        
                    }
                    ?>
                </div>
                <div class="card-body">
                    <table id="example4" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>SrNo.</th>
                                <th>Date</th>
                                <th>Vendor Name</th>
                                <th>Address</th>
                                <th>Mobile</th>
                                <th>Total</th>
                                <th hidden>View</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $totalexp = 0;
                            
                            if(isset($_POST["submit"]))
                            {
                                $srno = 0;
                                $sql = "SELECT * FROM purchase_orders WHERE ( podate BETWEEN '".$fromDate."' AND '".$toDate."') ";
                            
                               //echo $sql;
                                $STH = $conn->query($sql);
                                $STH->setFetchMode(PDO::FETCH_ASSOC);
                               
                                while ($row = $STH->fetch())
                                {
                                    $srno ++;

                                    echo "<tr>
                                            <td>".$srno."</td>
                                            <td>".date("d-F-Y", strtotime($row['podate']))."</td>
                                            <td>".$row['vendor_name']."</td>     
                                            <td>".$row['vendor_address']."</td>   
                                            <td>".$row['vendor_mobile']."</td>     
                                            <td>".$row['total']."</td>   
                                            <td hidden><a href='purchase_details.php?po_id='".$row['poid']."' class='btn btn-sm btn-primary'>View</a></td>     
                                                 
                                            
                                    </tr>";
                                    $totalexp = $totalexp + $row['total'];
                                    
                                }
                            }
                            ?>
                            <tr>
                                <th colspan="5" style="text-align: right;"><h4>Total</h4></th>
                                <th><h4><b><?php echo number_format($totalexp,2);?></b></h4></th>
                                <th hidden></th>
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
