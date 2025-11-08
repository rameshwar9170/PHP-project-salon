<?php
include("../db/db.php");
include("header.php");

if (isset($_POST["submit_delete"])) {
    $exp_id = $_POST['exp_id'];
    $sql_update_field = "DELETE FROM expenses_master WHERE exp_id='$exp_id'";
    $update = $conn->query($sql_update_field);

    echo '<script type="text/javascript">alert("Service deleted successfully.");</script>';
}


if (isset($_POST['submit'])) {

    $exp_date = $_POST['exp_date'];
    $expense_details = $_POST['expense_details'];
    $amount = $_POST['amount'];
    $sqlSave = "INSERT INTO `expenses_master` SET exp_date='$exp_date', expense_details='$expense_details', amount='$amount'";
    $STH = $conn->query($sqlSave);
    echo '<script type="text/javascript">alert("Expenses added successfully.");</script>';
}
?>
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="container-fluid" style="margin-top: 10px;">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5>Today Expenses Master</h5>
                <a align='right' href="expense_report.php" class='btn btn-warning'>Get Expense Report</a>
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
                                        <div class="col-md-4">
                                            <!-- Price -->
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">Select date:</label>
                                                <div class="col-md-6 input-group">
                                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                                    <input type="date"  required class="form-control" id="exp_date" name="exp_date" value=''>
                                                </div>
                                            </div>


                                        </div>

                                        <!-- Right Column -->
                                        <div class="col-md-5">
                                           
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label">Exp. details:</label>
                                                <div class="col-md-9 input-group">
                                                    
                                                    <input type="text" required class="form-control" id="expense_details" name="expense_details" placeholder="expenses details" value=''>
                                                </div>
                                            </div>

                                        </div>

                                         <!-- Right Column -->
                                        <div class="col-md-3">
                                            
                                            <div class="form-group row">
                                                <label class="col-md-4 col-form-label">Amount:</label>
                                                <div class="col-md-8 input-group">
                                                    <span class="input-group-text"><i class="fas fa-rupee-sign"></i></span>
                                                    <input type="number" required class="form-control" id="amount" name="amount" placeholder="" value=''>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="form-group row mt-3">
                                        <div class="col-md-12 text-left">
                                            <button type='submit' name='submit' class='btn btn-info'>Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Expenses Master Table -->
            <div class="card">
                <div class="card-header">
                    <h5>Today Expenses Table</h5>
                </div>
                <div class="card-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Expenses ID</th>
                                <th>Date</th>
                                <th>Expence for</th>
                                <th>amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $today=date("Y-m-d");
                            $sql = "SELECT * FROM expenses_master WHERE exp_date = '$today' ORDER BY exp_id DESC";
                            $STH = $conn->query($sql);
                            $STH->setFetchMode(PDO::FETCH_ASSOC);
                            while ($row = $STH->fetch()) {
                                echo "<tr>
                                    <form action='#' method='POST'>
                                        <td><input type='hidden' name='exp_id' value='{$row['exp_id']}'>{$row['exp_id']}</td>
                                        <td>{$row['exp_date']}</td>
                                        <td>{$row['expense_details']}</td>
                                        <td>{$row['amount']}</td>
                                        
                                        <td>
                                            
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
