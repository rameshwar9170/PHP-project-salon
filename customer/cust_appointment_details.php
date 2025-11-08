<?php
include("../db/db.php");
include("header.php");


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $appointment_id = $_POST['appointment_id'];
    $id = $_POST['id'];
    $appointment_date = $_POST['appointment_date'];
    $service_id = implode(',', $_POST['service_id']);
     $time_slot = $_POST['time_slot']; // Save as comma-separated list
    $shipping_charges = $_POST['shipping_charges'];
    $terms = $_POST['terms'];

    // Insert the appointment details into the appointment_details_master table
    
        $query = "INSERT INTO appointment_details_master (appointment_id, id, appointment_date, service_id, time_slot, shipping_charges, terms)
                  VALUES (:appointment_id, :id, :appointment_date, :service_id, :time_slot, :shipping_charges, :terms)";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':appointment_id', $appointment_id);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':appointment_date', $appointment_date);
        $stmt->bindParam(':service_id', $service_id);
        $stmt->bindParam(':time_slot', $time_slot);
        $stmt->bindParam(':shipping_charges', $shipping_charges);
        $stmt->bindParam(':terms', $terms);
        $stmt->execute();

       if ($stmt) {
        echo '<script type="text/javascript">alert("Appointment details added successfully.");</script>';
    } else {
        echo '<script type="text/javascript">alert("Could not add Appointment details.");</script>';
    }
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
                                <div class="col-md-4">
                                    <input type="text" class="form-control" readonly name="appointment_id" id="appointment_details_id" value="<?php
                                    $sql = "SELECT MAX(appointment_id) AS max_id FROM appointment_details_master";
                                    $result = $conn->query($sql)->fetch(PDO::FETCH_ASSOC);
                                    echo isset($result['max_id']) ? $result['max_id'] + 1 : 1;
                                    ?>">
                                </div>
                                <label class="col-md-2 control-label">Customer</label>
                                <div class="col-md-4">
                                    <select class="form-control" name="id" id="id" onchange="fetchCustomerDetails()">
                                        <option value="">Select Customer</option>
                                        <?php
                                        $query = "SELECT id, full_name FROM customer_master";
                                        foreach ($conn->query($query) as $row) {
                                            echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div id="customer_details">
                                <div class="form-group row">
                                    <label class="col-md-2 control-label">Mobile</label>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" readonly id="mobile_number">
                                    </div>
                                    <label class="col-md-2 control-label">Gender</label>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" readonly id="gender">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 control-label">Date of Birth</label>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" readonly id="date_of_birth">
                                    </div>
                                    <label class="col-md-2 control-label">Appointment Date</label>
                                <div class="col-md-4">
                                    <input type="date" class="form-control" name="appointment_date" required>
                                </div>
                                </div>
                            </div>
                              <div class="form-group row">
                                
                                <label class="col-md-2 control-label">Services</label>
                                <div class="col-md-4">
                                     <select name="service_id[]" multiple required class="form-control select2" id="service_id" data-placeholder="Select services...">
                                        <?php
                                        $sql = "SELECT * FROM service_master";
                                        $result = $conn->query($sql);
                                        while ($row = $result->fetch()) {
                                            echo "<option value='" . $row['service_id'] . "'>" . $row['service_name'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <label class="col-md-2 control-label">Time Slot</label>
                                <div class="col-md-4">
                                   <select id="time_slot" name="time_slot" class="form-control" required>
                                        <option value="">Select Time Slot</option>
                                        <?php
                                        $start_time = 10; // Start at 10:00 AM
                                        $end_time = 21;   // End at 9:00 PM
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

                   

                    <!-- Order Description -->
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Order Description</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>MRP</th>
                                        <th>GST</th>
                                        <th>HSN</th>
                                        <th>Duration</th>
                                        <th>Discount</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody id="order_details">
                                    <tr>
                                        <td>
                                            <select class="form-control" id="product_id" onchange="fetchProductDetails()">
                                                <option value="">Select Product</option>
                                                <?php
                                                $products = "SELECT product_id, product_name FROM product_master";
                                                foreach ($conn->query($products) as $product) {
                                                    echo "<option value='{$product['product_id']}'>{$product['product_name']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </td>
                                        <td><input type="text" class="form-control" readonly id="MRP"></td>
                                        <td><input type="text" class="form-control" readonly id="GST"></td>
                                        <td><input type="text" class="form-control" readonly id="HSN"></td>
                                        <td><input type="text" class="form-control" readonly id="duration"></td>
                                        <td><input type="text" class="form-control" readonly id="discount"></td>
                                        <td><input type="text" class="form-control" id="price"></td>
                                        <td><input type="number" class="form-control" id="qty" onblur="calculateTotal()"></td>
                                        <td><input type="text" class="form-control" readonly id="total"></td>
                                        <td>
                  <button type="button" name="updateitem" id="updateitem" class="btn btn-success" onclick="addto()">ADD</button>

                </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="form-group" hidden>
                                <div class="row">
                  <div class="col-md-2" >
                    <label class="control-label">Shipping Charges</label>
                  </div>
                  <div class="col-md-2">
                    <input type="text" required name="shipping_charges" id="shipping_charges" required="" class="form-control" value="0">
                  </div>
                </div>
                <br>
                <div class="row">
                  <div class="col-md-2">
                    <label class="control-label">Terms & Conditions</label>
                  </div>
                  <div class="col-md-10">
                    <textarea class="form-control" id="summernote" name="terms" row='7'></textarea>
                  </div>
                </div>
              </div>
                            </div>
                        </div>
                    </div>

                   

                    <!-- Submit -->
                    <div class="form-group row">
                        <div class="col-md-12 text-left">
                            <button type="submit" class="btn btn-primary btn-lg active">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
function fetchCustomerDetails() {
    let customerId = document.getElementById("id").value;
    if (customerId) {
        $.ajax({
            url: "get_customer_details.php",
            type: "GET",
            data: { id: customerId },
            success: function (data) {
                let details = JSON.parse(data);
                $("#mobile_number").val(details.mobile_number);
                $("#gender").val(details.gender);
                $("#date_of_birth").val(details.date_of_birth);
            },
        });
    }
}

function fetchProductDetails() {
    let productId = document.getElementById("product_id").value;
    if (productId) {
        $.ajax({
            url: "get_product_details.php",
            type: "GET",
            data: { id: productId },
            success: function (data) {
                let details = JSON.parse(data);
                $("#MRP").val(details.MRP);
                $("#GST").val(details.GST);
                $("#HSN").val(details.HSN);
                $("#duration").val(details.duration);
                $("#discount").val(details.discount);
                $("#price").val(details.price);
            },
        });
    }
}

function calculateTotal() {
    let price = parseFloat(document.getElementById("price").value) || 0;
    let qty = parseInt(document.getElementById("qty").value) || 0;
    document.getElementById("total").value = price * qty;
}
function addto() {
    let productName = $("#product_id option:selected").text();
    let MRP = $("#MRP").val();
    let GST = $("#GST").val();
    let HSN = $("#HSN").val();
    let duration = $("#duration").val();
    let discount = $("#discount").val();
    let price = $("#price").val();
    let qty = $("#qty").val();
    let total = $("#total").val();

    // Ensure all necessary fields have data
    if (productName && MRP && GST && HSN && duration && discount && price && qty && total) {
        // Create a new row in the table with the provided data
        let newRow = `<tr>
                        <td>${productName}</td>
                        <td>${MRP}</td>
                        <td>${GST}</td>
                        <td>${HSN}</td>
                        <td>${duration}</td>
                        <td>${discount}</td>
                        <td>${price}</td>
                        <td>${qty}</td>
                        <td>${total}</td>
                      </tr>`;
        
        // Append the new row to the table
        $("#order_details").append(newRow);
        
        // Optionally, reset the input fields after adding the row
        $("#product_id").val('');
        $("#MRP").val('');
        $("#GST").val('');
        $("#HSN").val('');
        $("#duration").val('');
        $("#discount").val('');
        $("#price").val('');
        $("#qty").val('');
        $("#total").val('');
    } else {
        alert("Please fill in all the fields.");
    }
}

</script>
<?php
include("footer.php");
?>
