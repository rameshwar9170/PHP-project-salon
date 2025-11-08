
<?php
//this is also membership master and also subscription master
include("../db/db.php");
include("header.php");

if (isset($_POST["submit_delete"])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM subscriptions WHERE id = :id"; 
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<script>alert("Subscription deleted successfully."); window.location.href = "subscription_master.php";</script>';
    } else {
        echo '<script>alert("Error deleting subscription.");</script>';
    }
}
?>
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Subscriptions</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Subscription ID</th>
                                        <th>Customer Name</th>
                                        <th>Membership Name</th>
                                        <th>Benefit</th>
                                        <th>Duration</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Total Amount</th>
                                        <th>Amount Paid</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM subscriptions";
                                    $result = $conn->query($query);

                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                        echo "<tr>
                                                <td>{$row['id']}</td>
                                               <td>" . getcustomer_name($conn, $row['mobile_number']) . "</td>
                                                <td>{$row['membership_name']}</td>
                                                 <td>" . getbenefit($conn, $row['membership_id']) . "</td>
                                                <td>" . getduration($conn, $row['membership_id']) . "</td>
                                                <td>{$row['start_date']}</td>
                                                <td>{$row['end_date']}</td>
                                                <td>{$row['total_amount']}</td>
                                                <td>{$row['amount_paid']}</td>
                                                <td>{$row['balance_amount']}</td>
                                                <td>{$row['status']}</td>
                                                <td>
                                                    <form method='POST' action=''>
                                                        <input type='hidden' name='id' value='{$row['id']}'>
                                                        <button type='submit' name='submit_delete' class='btn btn-sm btn-danger'>Delete</button>
                                                    </form>
                                                </td>
                                            </tr>";
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Subscription ID</th>
                                        <th>Customer Name</th>
                                        <th>Membership Name</th>
                                        <th>Benefit</th>
                                        <th>Duration</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Total Amount</th>
                                        <th>Amount Paid</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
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
