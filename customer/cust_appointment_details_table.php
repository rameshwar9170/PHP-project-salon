<?php 
include("../db/db.php");
include("header.php");

$appointmentDetails = null;
$id = $_GET['id'] ?? ''; // Get the ID from the URL

if (!empty($id)) {
    // Fetch the appointment details from the database
    $query = "SELECT a.appointment_id, a.id, c.full_name AS customer_name, 
                     a.appointment_date, a.service_id, GROUP_CONCAT(s.service_name) AS services, 
                     a.time_slot, a.shipping_charges, a.terms
              FROM appointment_details_master a
              JOIN customer_master c ON a.id = c.id
              LEFT JOIN service_master s ON FIND_IN_SET(s.service_id, a.service_id)
              WHERE a.id = :id
              GROUP BY a.appointment_id";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $appointmentDetails = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0 text-dark">View Appointment Details</h1>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Display Appointment Details -->
                <?php if (!empty($id) && $appointmentDetails): ?>
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Appointment Details</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Appointment ID</th>
                                    <td><?= htmlspecialchars($appointmentDetails['appointment_id']); ?></td>
                                </tr>
                                <tr>
                                    <th>Customer Name</th>
                                    <td><?= htmlspecialchars($appointmentDetails['customer_name']); ?></td>
                                </tr>
                                <tr>
                                    <th>Appointment Date</th>
                                    <td><?= htmlspecialchars($appointmentDetails['appointment_date']); ?></td>
                                </tr>
                                <tr>
                                    <th>Services</th>
                                    <td><?= htmlspecialchars($appointmentDetails['services']); ?></td>
                                </tr>
                                <tr>
                                    <th>Time Slot</th>
                                    <td><?= htmlspecialchars($appointmentDetails['time_slot']); ?></td>
                                </tr>
                                <tr>
                                    <th>Shipping Charges</th>
                                    <td><?= htmlspecialchars($appointmentDetails['shipping_charges']); ?></td>
                                </tr>
                                <tr>
                                    <th>Terms & Conditions</th>
                                    <td><?= nl2br(htmlspecialchars($appointmentDetails['terms'])); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                <?php elseif (!empty($id)): ?>
                    <div class="alert alert-danger">
                        <strong>No record found!</strong> Please check the ID.
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <strong>No Appointment Selected!</strong> Please select an ID to view details.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php
include("footer.php");
?>
