<?php
include("../db/db.php");
include("header.php");


?>
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Stock Report</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="#">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input required type="date" class="form-control" id="fromDate" name="fromDate" onchange="setToMin()">
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    function setToMin()
                                    {
                                        document.getElementById("toDate").min = document.getElementById("fromDate").value;
                                    }
                                </script>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input required type="date" class="form-control" id="toDate" name="toDate">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>PO/Sell</label>
                                        <select type="date" class="form-control" id="inoutentry" name="inoutentry">
                                            <option value="">Select</option>
                                            <option value="1">Purchase</option>
                                            <option value="0">Sell</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Products</label>
                                        <select type="select"  class="form-control" id="product_id" name="product_id">
                                            <option value="">Select</option>
                                            <?php
                                                $sql_prod_varientList="SELECT * FROM `product_master`";
                                                $STHProdVarients = $conn->query($sql_prod_varientList);
                                                $STHProdVarients->setFetchMode(PDO::FETCH_ASSOC);
                                                while($rowProdVarients = $STHProdVarients->fetch())
                                                {
                                                    echo "<option value='".$rowProdVarients['product_id']."'>".$rowProdVarients['product_name']."</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group" style="padding-top: 20px;">
                                        <button type="submit" name="displayBtn" class="btn btn-block bg-gradient-primary"">Show</button>

                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group" style="padding-top: 20px;">
                                        <button type="button" name="displayBtn" class="btn btn-block bg-gradient-success" onclick="printDiv('printableArea')"">Print</button>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <script type="text/javascript">
                function printDiv(divId) 
                {    
                    var printContents = document.getElementById(divId).innerHTML;
                    var originalContents = document.body.innerHTML;
                    document.body.innerHTML = printContents;
                    window.print();
                    document.body.innerHTML = originalContents;
                }
            </script>
            <div class="row" id="printableArea">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header" style="text-align: center;">
                            <h5>Stock Report</h5>
                            </div>
                            <?php
                            $totalAmount=0;
                            $totalpaid=0;
                            if (isset($_POST['displayBtn'])) 
                            {
                             $fromDate = $_POST['fromDate'];   
                             $toDate = $_POST['toDate']; 
                             echo ' <div class="card-header" style="text-align: center;">
                                <h5><b>'.displayDate($fromDate).'</b> To <b>'.displayDate($toDate).'</b></h5>
                            </div>';
                            }
                            ?>
                       
                        <div class="card-body">
                            <table id="example3" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Product Name</th>
                                        <th>Stock In/Out</th>
                                        <th>Details</th>
                                        <th>Remaining Qty</th>
                                        <th>New Qty</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (isset($_POST['displayBtn'])) 
                                    {
                                        $sql = "SELECT * FROM stcokinfo WHERE ";
                                        if($_POST['inoutentry'] != '')
                                        {
                                            $sql = $sql." inoutentry='".$_POST['inoutentry']."' AND ";    
                                        }
                                        if($_POST['product_id'] != '')
                                        {
                                            $sql = $sql." product_id='".$_POST['product_id']."' AND ";    
                                        }
                                        $sql = $sql." (adddate BETWEEN '".$fromDate."' AND '".$toDate."')  ORDER BY `stcokid` DESC";
                                       // echo $sql;
                                        $STH = $conn->query($sql);
                                        $STH->setFetchMode(PDO::FETCH_ASSOC);
                                        
                                        while($row = $STH->fetch())
                                        {
                                        ?>
                                        <tr>
                                            <td><?php echo displayDate($row['adddate']); ?></td>
                                            <td><?php echo getProductName($conn,$row['product_id']); ?></td>
                                            <td><?php echo getInOutStatus($row['inoutentry']); ?></td>
                                            <td><?php echo $row['details']; ?></td>
                                            <td><?php echo $row['oldqty']; ?></td>
                                            <td><?php echo $row['newqty']; ?></td>
                                            <td><?php echo getPriceinout($conn,$row['poid'],$row['invocieid'],$row['product_id']); ?></td>
                                            <td><?php echo $row['totalqty']; ?></td>
                                        </tr>
                                        <?php 
                                        }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php
include("footer.php");
?>