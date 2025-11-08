<?php

include("../db/db.php");
include("header.php");


if (isset($_POST['submit'])) {
    //$product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $MRP = $_POST['MRP'];
    $HSN = $_POST['HSN'];
    $GST = $_POST['GST'];
    $discount = $_POST['discount'];
   
    $price = $_POST['price'];

    
    $sqlSave = "INSERT INTO product_master (product_name, MRP, HSN, GST, discount, price) 
                VALUES ('$product_name', '$MRP', '$HSN', '$GST', '$discount', '$price')";
    $STH = $conn->query($sqlSave);

    if ($STH) {
        echo '<script type="text/javascript">alert("Product added successfully.");</script>';
    } else {
        echo '<script type="text/javascript">alert("Could not add produtc.");</script>';
    }
}

if (isset($_POST["submit_delete"])) {
    $product_id = $_POST['product_id'];
    $sqlDelete = "DELETE FROM product_master WHERE product_id='$product_id'";
    if ($conn->query($sqlDelete) === TRUE) {
        echo '<script>alert("Service deleted successfully.");</script>';
    }
}


if (isset($_POST["submit_edit"])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $MRP = $_POST['MRP'];
    $HSN = $_POST['HSN'];
    $GST = $_POST['GST'];
    $discount = $_POST['discount'];
   $price = $_POST['price'];

    
    $sqlUpdate = "UPDATE product_master SET 
                  product_name = '$product_name', 
                  MRP = '$MRP', 
                  HSN = '$HSN', 
                  GST = '$GST', 
                  discount = '$discount', 
                  price = '$price'
                  WHERE product_id = '$product_id'";

    if ($conn->query($sqlUpdate) === TRUE) {
        echo '<script>alert("Service updated successfully.");</script>';
    } 
}

$product_id = isset($_GET['product_id']) ? $_GET['product_id'] : null;
$service_data = null;
if ($product_id) {
    $sqlEdit = "SELECT * FROM product_master WHERE product_id = '$product_id'";
    $resultEdit = $conn->query($sqlEdit);
    if ($resultEdit->rowCount() > 0) {
        $service_data = $resultEdit->fetch(PDO::FETCH_ASSOC);
    }
}
?>



<div class="content-wrapper">
    <div class="container-fluid" style="margin-top: 10px;">
        <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">Product Registration Form</h5>
            
        </div>
        <div class="card-body">
            <form method="post" action="">
               
                <div class="row">
                    <div class="col-sm-6">
                        
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group d-flex align-items-center">
                            <label class="col-form-label" for="product_name" style="margin-right: 10px; width: 150px;">Product Name</label>
                            <input type="text" class="form-control" name="product_name" id="product_name" value="<?php echo $service_data['product_name'] ?? ''; ?>" placeholder="Shampoo" required />
                        </div>
                    </div>
                </div>

               
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group d-flex align-items-center">
                            <label class="col-form-label" for="MRP" style="margin-right: 10px; width: 150px;">MRP</label>
                            <input type="text" class="form-control" name="MRP" id="MRP" value="<?php echo $service_data['MRP'] ?? ''; ?>" placeholder="MRP001" required />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group d-flex align-items-center">
                            <label class="col-form-label" for="HSN" style="margin-right: 10px; width: 150px;">HSN</label>
                            <input type="text" class="form-control" name="HSN" id="HSN" value="<?php echo $service_data['HSN'] ?? ''; ?>" placeholder="123456" required />
                        </div>
                    </div>
                </div>

               
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group d-flex align-items-center">
                            <label class="col-form-label" for="GST" style="margin-right: 10px; width: 150px;">GST</label>
                            <input type="text" class="form-control" name="GST" id="GST" value="<?php echo $service_data['GST'] ?? ''; ?>" placeholder="18%" required />
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group d-flex align-items-center">
                            <label class="col-form-label" for="discount" style="margin-right: 10px; width: 150px;">Discount</label>
                            <input type="text" class="form-control" name="discount" id="discount" value="<?php echo $service_data['discount'] ?? ''; ?>" placeholder="10%" required />
                        </div>
                    </div>
                </div>

              
                <div class="row">
                    
                    <div class="col-sm-6">
                        <div class="form-group d-flex align-items-center">
                            <label class="col-form-label" for="discount" style="margin-right: 10px; width: 150px;">Price</label>
                            <input type="number" class="form-control"  name="price" id="price" value="<?php echo $service_data['price'] ?? ''; ?>" placeholder="500" required />
                        </div>
                    </div>
                </div>

              
                <div class="row">
                    <div class="col-sm-9">
                        <?php if ($service_data): ?>
                            <input type="hidden" name="product_id" value="<?php echo $service_data['product_id']; ?>">
                            <button type="submit" name="submit_edit" class="btn btn-warning">Update Product</button>
                        <?php else: ?>
                        <button type="submit" name="submit" class="btn btn-primary" style="margin-top: 5px; float: left;">
                        Submit Product
                        </button>

                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Service Table View -->

<section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            
 <div class="card">
              <div class="card-header">
                <h3 class="card-title">Product Master Table</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                 <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Stock</th>
                <th>MRP</th>
                <th>HSN</th>
                <th>GST</th>
                <th>Discount</th>
                
                <th>Price</th>
                <th>Actions</th>
            </tr>
                  </thead>
         <tbody>
            <?php
            $sql = "SELECT * FROM product_master";
            $stmt = $conn->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>{$row['product_id']}</td>";
                echo "<td>{$row['product_name']}</td>";
                echo "<td>".getstockold($conn,$row['product_id'])."</td>";
                echo "<td>{$row['MRP']}</td>";
                echo "<td>{$row['HSN']}</td>";
                echo "<td>{$row['GST']}</td>";
                echo "<td>{$row['discount']}</td>";
              
                 echo "<td>{$row['price']}</td>";
                echo "<td>
                        <a href='?product_id={$row['product_id']}' class='btn btn-warning'>Edit</a>
                        <form method='POST' class='d-inline'>
                            <input type='hidden' name='product_id' value='{$row['product_id']}'>
                            <button type='submit' name='submit_delete' class='btn btn-danger'>Delete</button>
                        </form>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
                 
                </table>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
<?php include("footer.php"); ?>
