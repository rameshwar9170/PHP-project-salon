<?php
include("../db/db.php");
include("header.php");

if (isset($_POST["submit_delete"])) {
    $service_id = $_POST['service_id'];
    $sql_update_field = "DELETE FROM service_master WHERE service_id='$service_id'";
    $update = $conn->query($sql_update_field);

    echo '<script type="text/javascript">alert("Service deleted successfully.");</script>';
}

if (isset($_POST["UpdateCompanyData"])) {
    $service_id = $_POST['service_id'];
    $service_name = $_POST['service_name'];
    $price = $_POST['price'];
    $gst = $_POST['gst'];
    $discount = $_POST['discount'];
    $sql_save = "UPDATE service_master SET service_name='$service_name', price='$price', gst='$gst', discount='$discount' WHERE service_id = $service_id";
    $save = $conn->query($sql_save);

    echo '<script type="text/javascript">alert("Service updated successfully.");</script>';
}

if (isset($_POST["submit_edit"])) {
    $service_id = $_POST['service_id'];
    echo '<script type="text/javascript">alert("Edit Now Your Recored.");</script>';
}

if (isset($_POST['submit'])) {
    $service_name = $_POST['service_name'];
    $price = $_POST['price'];
    $gst = $_POST['gst'];
    $discount = $_POST['discount'];
    $add_date = date("Y-m-d H:i:s");
    $sql = "SELECT * FROM service_master WHERE service_name='$service_name'";
    $STH = $conn->query($sql);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $row = $STH->fetch();

    if ($row > 0) {
        echo '<script type="text/javascript">alert("Service already exists.");</script>';
    } else {
        $sqlSave = "INSERT INTO `service_master` SET service_name='$service_name', price='$price', gst='$gst', discount='$discount'";
        $STH = $conn->query($sqlSave);

        echo '<script type="text/javascript">alert("Service added successfully.");</script>';
    }

}
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="container-fluid" style="margin-top: 10px;">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Service Master</h5>
            </div>
            <!-- Form Section -->
            <section class="content" style="margin-top: 10px;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <form class="form-horizontal" action="#" method="POST" enctype="multipart/form-data" id="myForm">
                                    <?php
                                    if (isset($_POST["submit_edit"])) {
                                        $sql_gel_all = "SELECT * FROM `service_master` WHERE `service_id`=$service_id";
                                        $STHAll = $conn->query($sql_gel_all);
                                        $STHAll->setFetchMode(PDO::FETCH_ASSOC);
                                        $rowAll = $STHAll->fetch();
                                    }
                                    ?>
                                    <div class="row">
                                        <!-- Left Column -->
                                        <div class="col-md-6">
                                            <!-- Service ID -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">Service ID:</label>
                                                <div class="col-md-8 input-group">
                                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                                    <input type="text" readonly class="form-control" id="service_id" name="service_id" value='<?php
                                                    if (isset($_POST["submit_edit"])) {
                                                        echo $service_id;
                                                    } else {
                                                        $sql_Qry = "SELECT MAX(`service_id`) FROM `service_master`";
                                                        $STH = $conn->query($sql_Qry);
                                                        $STH->setFetchMode(PDO::FETCH_ASSOC);
                                                        $row = $STH->fetch();
                                                        echo $row['MAX(`service_id`)'] == "" ? 1 : $row['MAX(`service_id`)'] + 1;
                                                    }
                                                    ?>'>
                                                </div>
                                            </div>

                                            <!-- Price -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">Price:</label>
                                                <div class="col-md-8 input-group">
                                                    <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                                    <input type="number" step="0.01" required class="form-control" id="price" name="price" placeholder="Price" value='<?php if (isset($_POST["submit_edit"])) echo $rowAll['price']; ?>'>
                                                </div>
                                            </div>

                                            <!-- Discount -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">Discount (%):</label>
                                                <div class="col-md-8 input-group">
                                                    <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                                    <input type="number" step="0.01" required class="form-control" id="discount" name="discount" placeholder="Discount Percentage" value='<?php if (isset($_POST["submit_edit"])) echo $rowAll['discount']; ?>'>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-md-6">
                                            <!-- Service Name -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">Service Name:</label>
                                                <div class="col-md-8 input-group">
                                                    <span class="input-group-text"><i class="fas fa-concierge-bell"></i></span>
                                                    <input type="text" required class="form-control" id="service_name" name="service_name" placeholder="Service Name" value='<?php if (isset($_POST["submit_edit"])) echo $rowAll['service_name']; ?>'>
                                                </div>
                                            </div>

                                            <!-- GST -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">GST (%):</label>
                                                <div class="col-md-8 input-group">
                                                    <span class="input-group-text"><i class="fas fa-percentage"></i></span>
                                                    <input type="number" step="0.01" required class="form-control" id="gst" name="gst" placeholder="GST Percentage" value='<?php if (isset($_POST["submit_edit"])) echo $rowAll['gst']; ?>'>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group row mt-3">
                                        <div class="col-md-12 text-center">
                                            <?php
                                            if (isset($_POST["submit_edit"])) {
                                                echo "<button type='submit' name='UpdateCompanyData' class='btn btn-info'>Update</button>";
                                            } else {
                                                echo "<button type='submit' name='submit' class='btn btn-info'>Submit</button>";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Service Master Table -->
            <div class="card">
                <div class="card-header">
                    <h5>Service Master Table</h5>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Service ID</th>
                                <th>Service Name</th>
                                <th>Price</th>
                                <th>GST</th>
                                <th>Discount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM service_master ORDER BY service_id DESC";
                            $STH = $conn->query($sql);
                            $STH->setFetchMode(PDO::FETCH_ASSOC);
                            while ($row = $STH->fetch()) {
                                echo "<tr>
                                    <form action='#' method='POST'>
                                        <td><input type='hidden' name='service_id' value='{$row['service_id']}'>{$row['service_id']}</td>
                                        <td>{$row['service_name']}</td>
                                        <td>{$row['price']}</td>
                                        <td>{$row['gst']}</td>
                                        <td>{$row['discount']}</td>
                                        <td>
                                            <button type='submit' class='btn btn-primary' name='submit_edit'>Edit</button>
                                            <button type='submit' class='btn btn-danger' name='submit_delete'>Delete</button>
                                        </td>
                                    </form>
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


<?php
include("footer.php");
?>
