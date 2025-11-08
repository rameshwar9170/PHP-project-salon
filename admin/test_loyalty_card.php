<?php
/**
 * Test Loyalty Card WhatsApp Message
 * Use this file to test if the loyalty card WhatsApp API is working
 */

include("../db/db.php");
include("whatsapp_functions.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Loyalty Card WhatsApp</title>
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
            <div class="card-header bg-primary text-white">
                <h3 class="card-title">
                    <i class="fab fa-whatsapp"></i> Test Loyalty Card WhatsApp Message
                </h3>
            </div>
            <div class="card-body">
                
                <?php
                if (isset($_POST['send_test'])) {
                    $testMobile = $_POST['mobile'];
                    $testName = $_POST['customer_name'];
                    $messageType = $_POST['message_type'];
                    
                    echo '<div class="result-box info">';
                    echo '<h5><i class="fas fa-info-circle"></i> Sending Test Message...</h5>';
                    echo '<p><strong>Mobile:</strong> ' . htmlspecialchars($testMobile) . '</p>';
                    echo '<p><strong>Name:</strong> ' . htmlspecialchars($testName) . '</p>';
                    echo '<p><strong>Message Type:</strong> ' . htmlspecialchars($messageType) . '</p>';
                    echo '</div>';
                    
                    // Send the message
                    $result = sendWhatsAppMessage($testMobile, $testName, $messageType);
                    
                    if ($result['success']) {
                        echo '<div class="result-box success">';
                        echo '<h5><i class="fas fa-check-circle"></i> Success!</h5>';
                        echo '<p>WhatsApp message sent successfully!</p>';
                        echo '<p><strong>API Response:</strong></p>';
                        echo '<pre>' . htmlspecialchars($result['response']) . '</pre>';
                        echo '</div>';
                    } else {
                        echo '<div class="result-box error">';
                        echo '<h5><i class="fas fa-times-circle"></i> Failed!</h5>';
                        echo '<p>Failed to send WhatsApp message.</p>';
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
                        <small class="form-text text-muted">This name will appear in the WhatsApp message</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Mobile Number:</label>
                        <input type="text" name="mobile" class="form-control" 
                               placeholder="Enter 10-digit mobile (without +91)" 
                               pattern="[0-9]{10}" 
                               value="7020181674" required>
                        <small class="form-text text-muted">Enter 10 digits only (e.g., 9876543210). Country code +91 will be added automatically.</small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Message Type:</label>
                        <select name="message_type" class="form-control" required>
                            <option value="loyaltycardpromo">Loyalty Card Promo</option>
                            <option value="appointmentreminder">Appointment Reminder</option>
                            <option value="specialoffer">Special Offer</option>
                            <option value="birthdaywish">Birthday Wishes</option>
                            <option value="thankyou">Thank You</option>
                        </select>
                        <small class="form-text text-muted">Select the message template to send</small>
                    </div>

                    <button type="submit" name="send_test" class="btn btn-primary btn-lg">
                        <i class="fab fa-whatsapp"></i> Send Test Message
                    </button>
                </form>

                <hr>

                <!-- API Information -->
                <div class="result-box info">
                    <h5><i class="fas fa-info-circle"></i> API Information</h5>
                    <p><strong>API Endpoint:</strong></p>
                    <code>https://webhook.whatapi.in/webhook/68e0e5d51b9845c02d335132</code>
                    
                    <p class="mt-3"><strong>Message Format:</strong></p>
                    <code>?number=91{mobile}&message={messageType},{customerName}</code>
                    
                    <p class="mt-3"><strong>Example URL:</strong></p>
                    <code style="word-break: break-all;">
                        https://webhook.whatapi.in/webhook/68e0e5d51b9845c02d335132?number=919876543210&message=loyaltycardpromo,John%20Doe
                    </code>
                </div>

                <!-- Test from Dashboard -->
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-lightbulb"></i> Quick Tips:</h6>
                    <ul class="mb-0">
                        <li>You can also test from the main <a href="dashboard.php">Dashboard</a> using the "Send Reminder" button</li>
                        <li>Check the "Today's Appointments" section for customers to send messages to</li>
                        <li>Use the "Quick Message" feature to send bulk messages</li>
                    </ul>
                </div>

                <div class="mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Customers (for easy testing) -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users"></i> Recent Customers (Quick Test)
                </h5>
            </div>
            <div class="card-body">
                <p>Click to auto-fill the form with customer details:</p>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Mobile</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT id, full_name, mobile_number 
                                     FROM customer_master 
                                     WHERE status = '0' 
                                     AND mobile_number IS NOT NULL 
                                     AND mobile_number != '' 
                                     ORDER BY id DESC 
                                     LIMIT 10";
                            $result = $conn->query($query);
                            
                            if ($result->rowCount() > 0) {
                                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($row['full_name']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['mobile_number']) . '</td>';
                                    echo '<td>';
                                    echo '<form method="POST" style="display:inline;">';
                                    echo '<input type="hidden" name="customer_name" value="' . htmlspecialchars($row['full_name']) . '">';
                                    echo '<input type="hidden" name="mobile" value="' . htmlspecialchars($row['mobile_number']) . '">';
                                    echo '<input type="hidden" name="message_type" value="loyaltycardpromo">';
                                    echo '<button type="submit" name="send_test" class="btn btn-sm btn-success">';
                                    echo '<i class="fab fa-whatsapp"></i> Send Loyalty Card';
                                    echo '</button>';
                                    echo '</form>';
                                    echo '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="3" class="text-center">No customers found</td></tr>';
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
