<?php
/**
 * Test Appointment Reminder WhatsApp Message
 * API Format: ?number=91{mobile}&message=appointmentreminder,{name},{date},{time}
 */

include("../db/db.php");
include("whatsapp_functions.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Appointment Reminder</title>
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <style>
        .test-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        .result-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
        }
        .success { border-left: 4px solid #28a745; }
        .error { border-left: 4px solid #dc3545; }
        .info { border-left: 4px solid #17a2b8; }
    </style>
</head>
<body>
    <div class="test-container">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h3 class="card-title">
                    <i class="fas fa-calendar-check"></i> Test Appointment Reminder WhatsApp
                </h3>
            </div>
            <div class="card-body">
                
                <?php
                if (isset($_POST['send_test'])) {
                    $testMobile = $_POST['mobile'];
                    $testName = $_POST['customer_name'];
                    $testDate = $_POST['appointment_date'];
                    $testTime = $_POST['appointment_time'];
                    
                    echo '<div class="result-box info">';
                    echo '<h5><i class="fas fa-info-circle"></i> Sending Appointment Reminder...</h5>';
                    echo '<p><strong>Mobile:</strong> ' . htmlspecialchars($testMobile) . '</p>';
                    echo '<p><strong>Name:</strong> ' . htmlspecialchars($testName) . '</p>';
                    echo '<p><strong>Date:</strong> ' . htmlspecialchars($testDate) . '</p>';
                    echo '<p><strong>Time:</strong> ' . htmlspecialchars($testTime) . '</p>';
                    echo '</div>';
                    
                    // Send the message
                    $result = sendAppointmentReminder($testMobile, $testName, $testDate, $testTime);
                    
                    if ($result['success']) {
                        echo '<div class="result-box success">';
                        echo '<h5><i class="fas fa-check-circle"></i> Success!</h5>';
                        echo '<p>Appointment reminder sent successfully!</p>';
                        echo '<p><strong>API URL:</strong></p>';
                        echo '<code style="word-break: break-all;">' . htmlspecialchars($result['url']) . '</code>';
                        echo '<p class="mt-3"><strong>API Response:</strong></p>';
                        echo '<pre>' . htmlspecialchars($result['response']) . '</pre>';
                        echo '</div>';
                    } else {
                        echo '<div class="result-box error">';
                        echo '<h5><i class="fas fa-times-circle"></i> Failed!</h5>';
                        echo '<p>Failed to send appointment reminder.</p>';
                        echo '<p><strong>API Response:</strong></p>';
                        echo '<pre>' . htmlspecialchars($result['response']) . '</pre>';
                        echo '</div>';
                    }
                }
                ?>

                <!-- Test Form -->
                <form method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Customer Name:</label>
                        <input type="text" name="customer_name" class="form-control" 
                               placeholder="Enter customer name" 
                               value="Test Customer" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Mobile Number:</label>
                        <input type="text" name="mobile" class="form-control" 
                               placeholder="Enter 10-digit mobile (without +91)" 
                               pattern="[0-9]{10}" 
                               value="8421586414" required>
                        <small class="form-text text-muted">Enter 10 digits only. Country code +91 will be added automatically.</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar"></i> Appointment Date:</label>
                        <input type="date" name="appointment_date" class="form-control" 
                               value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                        <small class="form-text text-muted">Select the appointment date</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Appointment Time:</label>
                        <input type="time" name="appointment_time" class="form-control" 
                               value="10:00" required>
                        <small class="form-text text-muted">Select the appointment time</small>
                    </div>

                    <button type="submit" name="send_test" class="btn btn-info btn-lg">
                        <i class="fab fa-whatsapp"></i> Send Appointment Reminder
                    </button>
                </form>

                <hr>

                <!-- API Information -->
                <div class="result-box info">
                    <h5><i class="fas fa-info-circle"></i> API Information</h5>
                    <p><strong>API Endpoint:</strong></p>
                    <code>https://webhook.whatapi.in/webhook/68e0e02c1b9845c02d334abb</code>
                    
                    <p class="mt-3"><strong>Message Format:</strong></p>
                    <code>?number=91{mobile}&message=appointmentreminder,{name},{date},{time}</code>
                    
                    <p class="mt-3"><strong>Example URL:</strong></p>
                    <code style="word-break: break-all;">
                        https://webhook.whatapi.in/webhook/68e0e02c1b9845c02d334abb?number=918421586414&message=appointmentreminder,John%20Doe,15-10-2024,10:00%20AM
                    </code>
                </div>

                <div class="mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                    <a href="test_loyalty_card.php" class="btn btn-primary">
                        <i class="fas fa-credit-card"></i> Test Loyalty Card
                    </a>
                </div>
            </div>
        </div>

        <!-- Today's Appointments (for easy testing) -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-alt"></i> Today's Appointments (Quick Test)
                </h5>
            </div>
            <div class="card-body">
                <p>Click to send appointment reminder:</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Mobile</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT am.*, cm.full_name, cm.mobile_number 
                                     FROM appointment_master am
                                     JOIN customer_master cm ON am.id = cm.id
                                     WHERE am.invoiceid = '0'
                                     AND cm.mobile_number IS NOT NULL 
                                     AND cm.mobile_number != '' 
                                     ORDER BY am.appointment_date DESC 
                                     LIMIT 10";
                            $result = $conn->query($query);
                            
                            if ($result->rowCount() > 0) {
                                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                    $appointmentDate = date('d-m-Y', strtotime($row['appointment_date']));
                                    $appointmentTime = isset($row['appointment_time']) ? $row['appointment_time'] : '10:00 AM';
                                    
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['mobile_number']) . '</td>';
                                    echo '<td>' . htmlspecialchars($appointmentDate) . '</td>';
                                    echo '<td>' . htmlspecialchars($appointmentTime) . '</td>';
                                    echo '<td>';
                                    echo '<form method="POST" style="display:inline;">';
                                    echo '<input type="hidden" name="customer_name" value="' . htmlspecialchars($row['full_name']) . '">';
                                    echo '<input type="hidden" name="mobile" value="' . htmlspecialchars($row['mobile_number']) . '">';
                                    echo '<input type="hidden" name="appointment_date" value="' . htmlspecialchars($appointmentDate) . '">';
                                    echo '<input type="hidden" name="appointment_time" value="' . htmlspecialchars($appointmentTime) . '">';
                                    echo '<button type="submit" name="send_test" class="btn btn-sm btn-info">';
                                    echo '<i class="fab fa-whatsapp"></i> Send Reminder';
                                    echo '</button>';
                                    echo '</form>';
                                    echo '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="5" class="text-center">No appointments found</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>
</body>
</html>
