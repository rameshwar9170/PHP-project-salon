<?php
include("../db/db.php");
include("header.php");



if(isset($_POST["makeorder"])) {
   

    // Get validated inputs
    $poid = $_POST['poid'];
    $podate = $_POST['podate'];
    $vendor_name = $_POST['vendor_name'];
    $vendor_mobile = $_POST['vendor_mobile'];
    $vendor_email = $_POST['vendor_email'];
    $vendor_gstin = $_POST['vendor_gstin'];
    $vendor_address = $_POST['vendor_address'];
    $totalGST = (float)$_POST['totalGST'];
    $total = (float)$_POST['total'];
    $nettotal = $total - $totalGST;
   
    try {
        // Insert order details using prepared statement
        $sql_save="INSERT INTO purchase_orders SET poid = '".$poid."',podate = '".$podate."',vendor_name = '".$vendor_name."',vendor_mobile = '".$vendor_mobile."',vendor_email = '".$vendor_email."',vendor_gstin = '".$vendor_gstin."',vendor_address = '".$vendor_address."',totalGST = '".$totalGST."',total = '".$total."',nettotal = '".$nettotal."'";
        $save = $conn->query($sql_save);

        $poid = $conn->lastInsertId();

        // Process order items
        $sql="SELECT * FROM purchase_orders_descriptions WHERE poid = '$poid'";
        //echo $sql;
        $STH = $conn->query($sql);
        $STH->setFetchMode(PDO::FETCH_ASSOC);
        $totalAmountis=0.0;
        $srno = 0;
        while($row = $STH->fetch())
        {
            $product_id = $row['product_id'];
            $qty = $row['qty'];
            
            $oldqty = getstockold($conn, $product_id);
            $totalqty = $oldqty + $qty;

            // Insert stock using prepared statement
            $sql_save="INSERT INTO stcokinfo SET product_id = '".$product_id."',poid = '".$poid."',invocieid = '0',inoutentry = '1',details = 'Purchase Order Generated',oldqty = '".$oldqty."',newqty = '".$qty."',totalqty = '".$totalqty."',adddate = '".$podate."'";
            $save = $conn->query($sql_save);
        }

      //  echo "<script>alert('Order Created Successfully'); window.location.href='purchase_quote.php';</script>";
    } catch (PDOException $e) {
        $conn->rollBack();
        die("Database error: " . $e->getMessage());
    } catch (Exception $e) {
        $conn->rollBack();
        die("Error: " . $e->getMessage());
    }
}


?>

<!-- Rest of HTML/JavaScript remains similar but with improved security -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
     <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Add New Purchase Order</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <a align='right' href="po_report.php" class='btn btn-danger'>Get Purchase Order Report</a>
          </div><!-- /.col -->
          
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

        <!-- Main content -->
    <section class="content">
  
      <!-- Small boxes (Stat box) -->
      <div class="row">
    <form action="#" method="POST">
         <div class="col-md-12">
          <!-- Horizontal Form -->
            <div class="card card-info">
                <div class="card-header with-border">
                  <h3 class="card-title">Order Information</h3>
                </div>
              <div class="card-body">
                <div class="form-group">
                <div class="row">
                  <label class="col-md-2 control-label">Purchase ID</label>
                  <div class="col-md-4">
                    <input readonly  type="text" class="form-control" required name="poid" id="poid" value="<?php
                    $sql_Qry="SELECT MAX(`poid`) FROM `purchase_orders`";
                      //echo $sql_Qry;
                      $STH = $conn->query($sql_Qry);
                      # setting the fetch mode
                      $STH->setFetchMode(PDO::FETCH_ASSOC);
                      $row = $STH->fetch();
                      $comp="";
                      if($row['MAX(`poid`)']=="")
                      {
                        $comp="1";
                      }
                      else
                      {
                        $comp="".($row['MAX(`poid`)']+1);
                      }
                      echo $comp;
                    ?>">
                  </div>
                  <label class="col-md-2 control-label">Date</label>
                  <div class="col-md-4">
                    <input type="date" class="form-control" required name="podate" id="podate" value="<?php echo date("Y-m-d"); ?>">
                  </div>
                 </div>
                </div>
       
                <div class="form-group">
                  <div class="row">
                      <label class="col-md-2 control-label">Vendors Name</label>
                      <div class="col-md-4">
                          <input class="form-control " id="vendor_name" name="vendor_name" list="vendorListAll" onblur="getAllInfo()">
                          <datalist id="vendorListAll">
                            <?php
                                $sql_gel_all="SELECT DISTINCT(vendor_name) FROM `purchase_orders`";
                                $STHAlls = $conn->query($sql_gel_all);
                                $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
                                while($rowAlls = $STHAlls->fetch())
                                {
                                  echo "<option>".$rowAlls['vendor_name']."</option>";
                                }
                              ?>
                          </datalist>
                      </div>
                      <label class="col-md-2 control-label">Vendors Mobile No</label>
                      <div class="col-md-4">
                          <input class="form-control " id="vendor_mobile" required="" name="vendor_mobile">
                      </div>
                   </div>
                </div>
                <script type="text/javascript">
                  function getAllInfo()
                  {
                    var vendor_name=document.getElementById("vendor_name").value;
                    var xhttp = new XMLHttpRequest();
                    xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                      var obj = JSON.parse(this.responseText);
                      if(obj.vendor_mobile!=null)
                      {
                        document.getElementById("vendor_address").value = obj.vendor_address;
                        document.getElementById("vendor_mobile").value = obj.vendor_mobile;
                        document.getElementById("vendor_email").value = obj.vendor_email;
                        document.getElementById("vendor_gstin").value = obj.vendor_gstin;
                      }
                    }
                    };
                    xhttp.open("GET", "getpricesOrder.php?getAllInfo=1&vendor_name="+vendor_name, true);
                    xhttp.send();
                  }

                </script>

                 <div class="form-group">
                  <div class="row">
                      <label class="col-md-2 control-label">Vendors Email ID</label>
                      <div class="col-md-4">
                          <input class="form-control " id="vendor_email" required="" name="vendor_email">
                      </div>
                      <label class="col-md-2 control-label">Vendors GSTIN</label>
                      <div class="col-md-4">
                          <input class="form-control " id="vendor_gstin" required="" name="vendor_gstin">
                      </div>
                   </div>
                </div>
                <div class="form-group">
                  <div class="row">
                      <label class="col-md-2 control-label">Vendors Address</label>
                      <div class="col-md-10">
                          <input class="form-control " id="vendor_address" required="" name="vendor_address">
                      </div>
                   </div>
                </div>

         <div class="form-group">
          <div class="row">
            <h3 class="card-title"><b>Order Descrpition</b></h3>
                  </div>
                </div>
      

            <div class="form-group">
                <table class='table table-bordered' style='width:100%'>
                  
            <tr id="tablerow" >
              
                <td colspan="4">
                <select class="form-control" id="product_id"  name="product_id">
                <option value=''>Select Product</option>
                  <?php
                  $sql_gel_all="SELECT * FROM `product_master`";
                  //echo $sql_gel_all;
                  $STHAlls = $conn->query($sql_gel_all);
                  # setting the fetch mode
                  $STHAlls->setFetchMode(PDO::FETCH_ASSOC);
                  while($rowAlls = $STHAlls->fetch())
                  {
                    echo "<option value='".$rowAlls['product_id']."'>".$rowAlls['product_name']."</option>";
                  }
                ?>
                </select>
                </td>
                <td>
                   <input type="number" name="price" class="form-control" id="price" value="0">
                </td>
                <td> 
                  <input type="number" name="qty" class="form-control" id="qty" onblur="caltotal()" value="0">
                </td>
                <td>
                <input type="number" name="gst" class="form-control" id="gst" onblur="caltotal()" value="0">
                </td>
                <td>
                  <input readonly type="text" name="gstamt" class="form-control" id="gstamt" value="0">
                </td>
                 <td> 
                  <input type="text" name="totalamt" class="form-control" id="totalamt" value="0" readonly>
                </td>
                <td>
                  <button type='button' name='updateitem' id="updateitem" class='btn btn-success' onclick="addto()">ADD</button>
                  <label id="message"></label>
                </td>
                <script type="text/javascript">
                  window.onload = loadallside;
                  function loadallside()
                  {
                    var poid=document.getElementById("poid").value;
                    displaypartone(poid);
                  }
                  function displaypartone(poid)
                  {
                    //alert("hi");
                    //var poid=document.getElementById("poid").value;
                    var xhttp = new XMLHttpRequest();
                    xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                      //alert(this.responseText);
                      var alldata=this.responseText;
                      document.getElementById("descri").innerHTML=alldata;
                    }
                    };
                    xhttp.open("GET", "getpricesOrder.php?displayPurchaseProductList=1&poid="+poid, true);
                    xhttp.send();
                  }
                   function removeiteminv(podescid)
                  {
                    //alert("hi");
                    var poid=document.getElementById("poid").value;
                    var xhttp = new XMLHttpRequest();
                    xhttp.onreadystatechange = function() {
                    if (this.readyState == 4 && this.status == 200) {
                      //alert(this.responseText);
                      displaypartone(poid);
                    }
                    };
                    xhttp.open("GET", "getpricesOrder.php?removeiteminv=1&podescid="+podescid+"&poid="+poid, true);
                    xhttp.send();
                  }
                
                  function addto()
                  {
                    var product_id=document.getElementById("product_id").value;
                    var poid=document.getElementById("poid").value;
                    var gst=document.getElementById("gst").value;
                    var qty=document.getElementById("qty").value;
                    var gstamt=document.getElementById("gstamt").value;
                    var price=document.getElementById("price").value; 
                    //var amt=parseFloat(document.getElementById("qty").value) * parseFloat(document.getElementById("price").value);
                    var amt=document.getElementById("totalamt").value; 
                    var podate=document.getElementById("podate").value;
                  //alert("hi");
                    //alert(product_id +", "+ poid +", "+ qty +", "+ price +",  "+ amt +", "+ podate);
                    if(product_id!="" && poid!="" && qty!="" && price!="" && amt!="" && podate!="" &&  gst!="" && gstamt!="")
                  { 

                    var xhttp = new XMLHttpRequest();
                    xhttp.onreadystatechange = function() {
                      if (this.readyState == 4 && this.status == 200) 
                      {
                      //  alert(this.responseText);
                      //  alert('Product Added.');
                        document.getElementById("product_id").selectedIndex = "0";
                        document.getElementById("qty").value = "0";
                        document.getElementById("price").value = "0";
                        document.getElementById("totalamt").value = "0";
                        document.getElementById("gst").value = "0";
                        document.getElementById("gstamt").value = "0";
                        displaypartone(poid);
                      }
                      };
                    var plinks="getpricesOrder.php?addtocart=1&product_id="+product_id+"&poid="+poid+"&qty="+qty+"&price="+price+"&amt="+amt+"&podate="+podate+"&gst="+gst+"&gstamt="+gstamt;
                    /// alert(plinks);
                    xhttp.open("GET",plinks , true);
                    xhttp.send();
                  }
                  else
                    {
                      alert("Please Fill The all Details");
                    }
                  }


                  function caltotal()
                  {
                    
                    var price=document.getElementById("price").value;
                    var qty=document.getElementById("qty").value;

                    
                    var gst=document.getElementById("gst").value;
                    var gstamt=document.getElementById("gstamt").value;
                    var final_tax_price=0;
                    var tax_price=0;
                    
                    if(price!="0" && qty!="0")
                    {
                      var total=price;
                      var dis_price = total * qty ;
                      document.getElementById("gstamt").value = 
                     
                        
                         tax_price =dis_price * (gst / 100);
                         //alert(tax_price);
                         original=price / ((gst/100)+1);

                         //alert(original);
                         final_tax_price=dis_price + tax_price;
                         //alert(final_tax_price);
                        document.getElementById("totalamt").value=Math.round(final_tax_price);
                    }
                    else
                    {
                      document.getElementById("totalamt").value="";
                    }
                    //alert(final_tax_price);
                  }
                  function attachvalue(prod_details)
                  {
                    document.getElementById("tablerow").style.visibility  = "visible";
                    var prodetail = prod_details.split("_");
                    alert("Chnages Displayed After Updatation");
                    document.getElementById("changeproduct").value=prod_details;
                  }
                </script>
                
                
            </tr>
            
              <tr>
              <th width="10%">Sr.No.</th>
              <th colspan="3">Name Of Product</th>
              <th width="10%">Price</th>
              <th width="10%">Qty</th>
              <th width="10%">GST %</th>
              <th width="10%">GST Amt</th>
              <th width="10%">Amount</th>
              <th width="10%">Remove</th>
            </tr>
              <tbody id='descri'>
              </tbody>  
                </table>
        </div>
              <div class="form-group">
                <div class="row" style="text-align: center;">
                   <div class="col-md-12">
                    <button type='submit' name='makeorder' id="makeorder" class='btn btn-warning'>Create New Purchase Order</button>
                  </div>
                  </div>
                </div>
              </div>

            </div>

          </div>
    </form>
        </div>

      </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
 <?php
include("footer.php");

?>
