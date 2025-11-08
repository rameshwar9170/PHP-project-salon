<?php 
include("../db/db.php");
include("header.php");

if (isset($_POST["submit_delete"])) {
    $appointment_id = $_POST['appointment_id'];
    $sql = "DELETE FROM appointment_master WHERE appointment_id = :appointment_id"; // Use Prepared Statement
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':appointment_id', $appointment_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo '<script>alert(" deleted successfully."); window.location.href = "appointment_master.php";</script>';
    } else {
        echo '<script>alert("Error deleting ");</script>';
    }
}

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $appointment_date = $_POST['appointment_date'];
    $service_id = implode(", ", $_POST['service_id']);
    $employee_id = implode(", ", $_POST['employee_id']); 
    $time_slot = $_POST['time_slot'];
    $note = $_POST['note'];

    $sqlSave = "INSERT INTO appointment_master (id, appointment_date, service_id, employee_id, time_slot, note) VALUES ('$id', '$appointment_date', '$service_id','$employee_id', '$time_slot', '$note')";
    //echo $sqlSave;
    $STH = $conn->query($sqlSave);
 
       $msg="Dear, ".getcustomer_name($conn, $id)."%0aThank you for booking your appointment with C3 Salon ! Here are your appointment details:%0aDate: ".$appointment_date."%0aTime: ".$time_slot."%0aServices: ".getservice_name($conn, $service_id)."%0aLocation: At Salon";

    if ($STH) {
        echo '<script type="text/javascript">
        window.location.href = "https://wa.me/91'.getcustomer_number($conn, $id).'/?text='.$msg.'";
        </script>';
    } else {
        echo '<script type="text/javascript">alert("Could not add Appointment.");</script>';
    }
}

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="content-wrapper">
    <!-- Appointment Form -->
    <section class="content" style="padding-top:30px;">
        <div class="card">
            <div class="card-header">
                <h5>Invoice List</h5>
            </div>
           
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                   
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Invoice ID</th>
                                        <th>Customer Name</th>
                                        <th>Invoice Date</th>
                                        <th>Payment type</th>
                                        <th>Total Bill</th>
                                        <th>Wallet Amount</th>
                                        <th>Paid Amount</th>
                                       
                                        <th>Invoice</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = "SELECT * FROM invoice order by invoiceid desc";
                                    $result = $conn->query($query);

                                    $totalWallet = 0;
                                    $totalPaid = 0;

                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) 
                                    {

                                        $newDate = date("d-m-Y", strtotime($row['adddate']));

                                        $totalCost = $row['totalPaybleAmount']+ $row['totalProductsPrice'];
                                        
                                        echo "<tr>
                                                <td>{$row['invoiceid']}</td>
                                                <td>" . getcustomer_name($conn, $row['custid']) . "</td>
                                                <td>{$newDate}</td>
                                                <td>{$row['paymentType']}</td>
                                                

                                                <td>".number_format($totalCost,2)."</td>
                                                <td>".number_format($row['walletAmount'],2)."</td>
                                                <td>".number_format($row['payableAmount'],2)."</td>
                                                <td>
                                                    <a href='invoice_details.php?orderid={$row['invoiceid']}' 
                                                       class='btn btn-info mt-2'>View Invoice</a>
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


<?php include("footer.php"); ?>
