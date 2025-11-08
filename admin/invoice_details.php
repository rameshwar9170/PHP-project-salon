<?php
include("../db/db.php");
include("header.php");
include("whatsapp_functions.php");


$orderid=$_GET['orderid'];


  $sql="select * from invoice where invoiceid=".$orderid;
  //echo $sql;
  $STH = $conn->query($sql);
  $STH->setFetchMode(PDO::FETCH_ASSOC);
  $rowUser = $STH->fetch();

$cust_id = $rowUser['custid'];
$appointment_id = $rowUser['appointment_id'];

$sqlcust = "SELECT * FROM customer_master WHERE id =$cust_id";
$STH = $conn->query($sqlcust);
$STH->setFetchMode(PDO::FETCH_ASSOC);
$rowcust= $STH->fetch();

// Handle WhatsApp Bill Send Request
if (isset($_GET['send_whatsapp']) && $_GET['send_whatsapp'] == '1') {
    // 1) Send as document (no link shown to user)
    $docResult = sendPDFBillWithFile($rowcust['mobile_number'], $rowcust['full_name'], $orderid);
    // 2) Send masked link as a standalone message so it's auto-clickable
    $linkResult = sendWhatsAppInvoiceDirectLink($rowcust['mobile_number'], $orderid);
    $ok = ($docResult && isset($docResult['success']) && $docResult['success']) || ($linkResult && isset($linkResult['success']) && $linkResult['success']);
    if ($ok) {
        echo '<script>alert("WhatsApp bill sent successfully!");</script>';
    } else {
        echo '<script>alert("Failed to send WhatsApp bill. Please try again.");</script>';
    }
}

?>



<script type="text/javascript">
  function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;

     document.body.innerHTML = printContents;

     window.print();

     document.body.innerHTML = originalContents;
}
</script>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Main content -->
 
      <section class="content" id="printArea">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
          
            <!-- Main content -->
            <div class="invoice p-3 mb-3">
           
              <!-- info row -->
              <div class="row invoice-info">
                <div class="col-sm-7 invoice-col">
                  <img src="../c3salon_logo.png" class="" height="200px" width="450px">
                </div>
                <div class="col-sm-5 invoice-col" ><br>
                  <b>C3 Unisex Salon</b><br>
                  1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,<br>
                  behind Mahendra jewllers building,
                  Kolhapur, Maharashtra 416008<br>
                  <b>Contact No.: +91 7798001238, +91 7796973115</b><br>
  
                </div>
              </div>
            <br>
              <div class="row invoice-info">
                <div class="col-sm-7 invoice-col">
                 <b>Billing Details,</b>
                  <address>
                    <?php echo $rowcust['full_name'];?><bR>
                  
                     <?php echo $rowcust['mobile_number'];?><br>
                        <?php echo $rowcust['address'];?><br>
                            </address>
                  </div>
                          <!-- /.col -->
                 
              </div>
              <!-- /.row -->


              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table id="example2" class="table table-bordered">
                 <tr>
                    <th>Service Name</th>
                    <th>Price</th>
                    <th>GST %</th>
                    <th>GST Amount</th>
                    <th>Discount %</th>
                    <th>Discount Amount</th>
                    <th>Total Amount</th>
                    
                </tr>
                  <?php 
                  $sql = "SELECT * FROM `invoiceservices` WHERE appointment_id='".$appointment_id."'";
                        // echo $sql; 
                        $STH = $conn->query($sql);
                        $STH->setFetchMode(PDO::FETCH_ASSOC);
                        $totalAmount_productservice=0;

                    while ($row = $STH->fetch()) 
                    {
                      echo "<tr>
                        <td><input hidden class='form-control' id='invcesrvcid' value='".$row['invcesrvcid']."'>".getservice_name($conn, $row['service_id']) ."</td>
                        <td>".$row['sprice']."</td>
                        <td>".$row['sgst']."</td>
                        <td>".$row['sgstAmount']."</td>
                        <td>".$row['sdiscount']."</td>
                        <td>".$row['sdiscountAmount']."</td>
                        <td>".$row['samount']."</td>
                        
                      </tr>";
                      $totalAmount_productservice = $totalAmount_productservice + $row['samount'];
                    }
                  ?>
                  </table>
                
                </div>
                <!-- /.col -->

              </div>
              <!-- /.row -->
              <hr>
              <br>
                <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table id="example2" class="table table-bordered">
                 <tr>
                   
                      <th>Product</th>
                      <th>Price</th>
                      <th>Qty</th>
                      <th>GST %</th>
                      <th>GST Amount</th>
                      <th>Discount %</th>
                      <th>Discount Amount</th>
                      <th>Total Amount</th>
                     
                </tr>
                  <?php 
                  $sql = "SELECT * FROM `invoiceproducts` WHERE appointment_id='".$appointment_id."'";
                  // echo $sql; 
                  $STH = $conn->query($sql);
                  $STH->setFetchMode(PDO::FETCH_ASSOC);
                  $totalAmount_product=0;
                    while ($row = $STH->fetch()) 
                    {
                      echo "<tr>
                        <td><input hidden class='form-control' id='invcprodid' value='".$row['invcprodid']."'>".getProductName($conn, $row['product_id']) ."</td>
                        <td>".$row['pprice']."</td>
                        <td>".$row['qty']."</td>
                        <td>".$row['pgst']."</td>
                        <td>".$row['pgstAmount']."</td>
                        <td>".$row['pdiscount']."</td>
                        <td>".$row['pdiscountAmount']."</td>
                        <td>".$row['pamount']."</td>
                        
                      </tr>";
                      $totalAmount_product = $totalAmount_product + $row['pamount'];
                    }
                  ?>
                  </table>
                
                </div>
                <!-- /.col -->

              </div>
              <!-- /.row -->

              <h5> Bill Amount : Rs. <?php echo $totalAmount_productservice + $totalAmount_product; ?> || </h5>
              <!-- this row will not appear when printing -->
              <br>
              <h5> Paid Amount : Rs. <b><?php echo $rowUser['payableAmount']; ?><b></h5>
             
            </div>
              
            <!-- /.invoice -->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
     <div class="row no-print">
                <div class="col-12">
                <button type="button" onclick="printDiv('printArea')" class="btn btn-primary float-right" style="margin-right: 5px;">
                    <i class="fas fa-download"></i> Generate PDF
                  </button>
                  <a href="invoice_details.php?orderid=<?php echo $orderid;?>&send_whatsapp=1" class="btn btn-success float-right" style="margin-right: 5px;">
                    <i class="fab fa-whatsapp"></i> Send WhatsApp Bill
                  </a>
                  <a href="generate_invoice_pdf.php?orderid=<?php echo $orderid;?>" target="_blank" class="btn btn-info float-right" style="margin-right: 5px;">
                    <i class="fas fa-file-pdf"></i> View PDF
                  </a>
                </div>
              </div>
  </div>

 <?php
include("footer.php");

?>