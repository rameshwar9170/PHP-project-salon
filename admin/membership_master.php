<?php
include("../db/db.php");
include("header.php");

// Insert membership
if (isset($_POST['submit'])) {
    $membership_name = $_POST['membership_name'];
    $benefit = $_POST['benefit'];
    $duration = $_POST['duration'];
    $service_id = implode(", ", $_REQUEST['service_id']);
    $price = $_POST['price'];
    $mainPrice = $_POST['mainPrice'];

    

    $sqlSave = "INSERT INTO membership_master (membership_name, benefit, duration, service_id, price, mainPrice) 
                VALUES ('$membership_name', '$benefit', '$duration', '$service_id', '$price', '$mainPrice')";
    $STH = $conn->query($sqlSave);

    if ($STH) {
        echo '<script type="text/javascript">alert("Membership added successfully.");</script>';
    } else {
        echo '<script type="text/javascript">alert("Could not add membership.");</script>';
    }
}

// Delete membership
if (isset($_POST["submit_delete"])) {
    $membership_id = $_POST['membership_id'];
    $sqlDelete = "DELETE FROM membership_master WHERE membership_id='$membership_id'";
    if ($conn->query($sqlDelete) === TRUE) {
        echo '<script>alert("Membership deleted successfully.");</script>';
    } 
}

// Edit membership
if (isset($_POST["submit_edit"])) {
    $membership_id = $_POST['membership_id'];
    $membership_name = $_POST['membership_name'];
    $benefit = $_POST['benefit'];
    $duration = $_POST['duration'];
    $service_id = implode(", ", $_REQUEST['service_id']);
    $price = $_POST['price'];  // Add price
    $mainPrice = $_POST['mainPrice'];

    $sqlUpdate = "UPDATE membership_master SET 
                  membership_name = '$membership_name', 
                  benefit = '$benefit', 
                  duration = '$duration', 
                  service_id = '$service_id',
                  price = '$price',
                  mainPrice = '$mainPrice'
                  WHERE membership_id = '$membership_id'";

    if ($conn->query($sqlUpdate) == TRUE) {
        echo '<script>alert("Membership updated successfully.");</script>';
    } else {
        echo '<script>alert("Error updating membership.");</script>';
    }
}

// Fetch membership data for editing
$membership_id = isset($_GET['membership_id']) ? $_GET['membership_id'] : null;
$membership_data = null;
if ($membership_id) {
    $sqlEdit = "SELECT * FROM membership_master WHERE membership_id = '$membership_id'";
    $resultEdit = $conn->query($sqlEdit);
    if ($resultEdit->rowCount() > 0) {
        $membership_data = $resultEdit->fetch(PDO::FETCH_ASSOC);
    }
}

// Function to get service name by service_id
function getServiceName($conn, $service_id) {
    $sql = "SELECT service_name FROM service_master WHERE service_id = '$service_id'";
    $result = $conn->query($sql);
    if ($result->rowCount() > 0) {
        $row = $result->fetch(PDO::FETCH_ASSOC);
        return $row['service_name'];
    }
    return "Service Not Found";  // Return this if the service_id doesn't match
}
?>

<script src="css/select2.min.css"></script>
<script src="js/select2.min.js"></script>
<!-- Membership Registration Form -->
<div class="content-wrapper">
    <div class="container-fluid" style="margin-top: 10px;">
     <div class="d-flex justify-content-end" style="margin-bottom: 10px;">
    <a hidden href="membership_name.php" class="btn btn-primary">Add Membership Name</a>
</div>


        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Membership Registration Form</h3>
            </div>
            <div class="card-body">
                <form method="post" action="">
                    <div class="form-group row mb-3">
                        <label for="membership_name" class="col-sm-3 col-form-label">Membership Name</label>
                        <div class="col-sm-9">
                         <input type="text" class="form-control" name="membership_name" id="membership_name" value="<?php echo $membership_data['membership_name'] ?? ''; ?>"  required /> 
         
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="benefit" class="col-sm-3 col-form-label">Benefit</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="benefit" id="benefit" value="<?php echo $membership_data['benefit'] ?? ''; ?>"  required />
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="duration" class="col-sm-3 col-form-label">Duration In Days</label>
                        <div class="col-sm-9">
                            <select class="form-control" name="duration" id="duration" required>
                                <option>Select Duration</option>
                                <option value="30" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '30' ? 'selected' : ''; ?>>30 Days</option>
                                <option value="60" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '60' ? 'selected' : ''; ?>>60 Days</option>
                                <option value="90" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '90' ? 'selected' : ''; ?>>90 Days</option>
                                <option value="183" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '183' ? 'selected' : ''; ?>>183 Days</option>
                                <option value="365" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '365' ? 'selected' : ''; ?>>365 Days</option>
                                <option value="730" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '730' ? 'selected' : ''; ?>>730 Days</option>
                                <option value="1095" <?php echo isset($membership_data['duration']) && $membership_data['duration'] == '1095' ? 'selected' : ''; ?>>1095 Days</option>
                            </select>
                        </div>
                    </div>


                    <div class="form-group row mb-3">
                        <label for="services" class="col-sm-3 col-form-label">Services</label>
                        <div class="col-sm-9">
                            <select name="service_id[]" multiple required class="form-control select2" id="service_id" >
                                <option value="">Select Multiple Services</option>
                                <?php
                                $sql = "SELECT * FROM service_master";
                                $result = $conn->query($sql);
                                while ($row = $result->fetch()) {
                                    echo "<option selected value='" . $row['service_id'] . "'>" . $row['service_name'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="price" class="col-sm-3 col-form-label">Price Of Membership</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="mainPrice" id="mainPrice" value="<?php echo $membership_data['mainPrice'] ?? ''; ?>" placeholder="Enter Price" required />
                        </div>
                    </div>

                    <div class="form-group row mb-3">
                        <label for="price" class="col-sm-3 col-form-label">Amount in Wallet</label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control" name="price" id="price" value="<?php echo $membership_data['price'] ?? ''; ?>" placeholder="Enter Wallet Price" required />
                        </div>
                    </div>

                    <div class="form-group row justify-content-end">
                        <div class="col-sm-9">
                            <?php if ($membership_data): ?>
                                <input type="hidden" name="membership_id" value="<?php echo $membership_data['membership_id']; ?>">
                                <button type="submit" name="submit_edit" class="btn btn-warning">Update Membership</button>
                            <?php else: ?>
                                <button type="submit" name="submit" class="btn btn-primary">Submit Membership</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Membership Master Table -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Membership Master Table</h3>
                        </div>
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Membership ID</th>
                                        <th>Membership Name</th>
                                        <th>Benefit</th>
                                        <th>Duration</th>
                                        <th>Services</th>
                                        
                                        <th>Price</th>
                                        <th>Wallet Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM membership_master";
                                    $result = $conn->query($query);
                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<tr>
                                                <td>{$row['membership_id']}</td>
                                                <td>{$row['membership_name']}</td>
                                                <td>{$row['benefit']}</td>
                                                <td>{$row['duration']} Days</td>
                                                <td>" . getservice_name($conn, $row['service_id']) . "</td>
                                                
                                                <td>{$row['mainPrice']}</td>
                                                <td>{$row['price']}</td>
                                                <td>
                                                    <form method='POST' action=''>
                                                        <input type='hidden' name='membership_id' value='{$row['membership_id']}'>
                                                        <a href='?membership_id={$row['membership_id']}' class='btn btn-sm btn-primary'>Edit</a>
                                                        <button type='submit' name='submit_delete' class='btn btn-sm btn-danger'>Delete</button>
                                                    </form>
                                                </td>
                                            </tr>";
                                    }
                                    ?>
                                </tbody>
                                
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include("footer.php"); ?>
