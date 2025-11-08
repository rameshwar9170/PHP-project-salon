<?php
include("../db/db.php");
include("header.php");



if (isset($_POST["submit_delete"])) {
    $id = $_POST['id'];

    $sql_save = "UPDATE customer_master SET status='1' WHERE id = '$id'";

    $save = $conn->query($sql_save);

    if ($save) {
        echo '<script>alert("Customer deleted successfully."); window.location.href = "customer_master_table.php";</script>';
    } else {
        echo '<script>alert("Error deleting Customer.");</script>';
    }
}


if (isset($_POST["submit_edit"])) {
    $id = $_POST['id'];
    echo '<script type="text/javascript">alert("Now you can edit.");</script>';
}
?>
<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Customer Master Table</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Customer ID</th>
                                        <th>Customer Name</th>
                                        <th>Mobile Number</th>
                                        <th>Date Of Birth</th>
                                        <th>Gender</th>
                                        <th>Anniversary Day</th>
                                        <th>Address</th>
                                        <th>Wallet Balance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM customer_master where status = '0'";
                                    $result = $conn->query($query);

                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) 
                                    {
                                        $balance = getWalletBalance($conn,$row['id']);
                                        echo "<tr>
                                                <td>{$row['id']}</td>
                                                <td>{$row['full_name']}</td>
                                                <td>{$row['mobile_number']}</td>
                                                <td>".date('d-m-Y', strtotime($row['date_of_birth']))."</td>
                                                <td>{$row['gender']}</td>";

                                                if ($row['anniversary_date']!='0000-00-00') 
                                                {
                                                    echo "<td>".date('d-m-Y', strtotime($row['anniversary_date']))."</td>";
                                                }
                                                else
                                                {
                                                    echo "<td></td>";
                                                }
                                                
                                               echo "<td>{$row['address']}</td>";
                                               echo "<td>{$balance}</td>";
                                                echo "<td>
                                                <form method='POST' action=''>
                                                <input type='hidden' name='id' value='{$row['id']}'>
                                                <button type='submit' name='submit_delete' class='btn btn-sm btn-danger'>Delete</button>
                                                </form>
                                                <a href='membershiptocustomer.php?cust_id={$row['id']}' 
                                                       class='btn btn-info mt-2'>Membership</a>
                                                <a href='edit_customer.php?cust_id={$row['id']}' 
                                                       class='btn btn-primary mt-2'>Edit</a>
                                                </td>
                                               </tr>";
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
<?php 
include("footer.php"); ?>