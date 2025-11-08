<?php
/**
 * Test All WhatsApp APIs - Complete Testing Interface
 * Tests all 5 message types in one page
 */

include("../db/db.php");
include("whatsapp_functions.php");

// Handle form submission
$testResult = null;
if (isset($_POST['send_test'])) {
    $messageType = $_POST['message_type'];
    $testMobile = $_POST['mobile'];
    $testName = $_POST['customer_name'];
    
    switch($messageType) {
        case 'loyaltycardpromo':
            $result = sendWhatsAppMessage($testMobile, $testName, 'loyaltycardpromo');
            $testResult = array(
                'type' => 'Loyalty Card Promo',
                'result' => $result
            );
            break;
            
        case 'appointmentreminder':
            $testDate = $_POST['appointment_date'];
            $testTime = $_POST['appointment_time'];
            $result = sendWhatsAppMessage($testMobile, $testName, 'appointmentreminder', $testDate, $testTime);
            $testResult = array(
                'type' => 'Appointment Reminder',
                'result' => $result,
                'date' => $testDate,
                'time' => $testTime
            );
            break;
            
        case 'birthdaywish':
            $result = sendWhatsAppMessage($testMobile, $testName, 'birthdaywish');
            $testResult = array(
                'type' => 'Birthday Wish',
                'result' => $result
            );
            break;
            
        case 'birthdayoffer':
            $result = sendWhatsAppMessage($testMobile, $testName, 'birthdayoffer');
            $testResult = array(
                'type' => 'Birthday Offer',
                'result' => $result
            );
            break;
            
        case 'invoice':
            $invoiceId = $_POST['invoice_id'];
            $result = sendWhatsAppInvoiceDirectLink($testMobile, $invoiceId, $testName);
            $testResult = array(
                'type' => 'Invoice Link',
                'result' => $result,
                'invoice_id' => $invoiceId
            );
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test All WhatsApp APIs</title>
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .test-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .api-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .api-card:hover {
            transform: translateY(-5px);
        }
        .api-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }
        .api-icon {
            font-size: 40px;
            margin-right: 15px;
            color: #667eea;
        }
        .api-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        .result-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .success {
            border-left: 5px solid #28a745;
            background: #d4edda;
        }
        .error {
            border-left: 5px solid #dc3545;
            background: #f8d7da;
        }
        .info {
            border-left: 5px solid #17a2b8;
            background: #d1ecf1;
        }
        .form-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .btn-test {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        .btn-test:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .api-endpoint {
            background: #fff;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 12px;
            word-break: break-all;
            margin: 10px 0;
        }
        .conditional-fields {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: white;
            border-radius: 8px;
        }
        .header-banner {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .header-banner h1 {
            color: #667eea;
            margin: 0;
            font-size: 36px;
        }
        .header-banner p {
            color: #666;
            margin: 10px 0 0 0;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <!-- Header -->
        <div class="header-banner">
            <h1><i class="fab fa-whatsapp"></i> WhatsApp API Testing Center</h1>
            <p>Test all 5 WhatsApp message types in one place</p>
        </div>

        <!-- Test Result Display -->
        <?php if ($testResult): ?>
            <div class="api-card">
                <div class="result-box <?php echo $testResult['result']['success'] ? 'success' : 'error'; ?>">
                    <h4>
                        <i class="fas <?php echo $testResult['result']['success'] ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <?php echo $testResult['result']['success'] ? 'Success!' : 'Failed!'; ?>
                    </h4>
                    <p><strong>Message Type:</strong> <?php echo $testResult['type']; ?></p>
                    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($testMobile); ?></p>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($testName); ?></p>
                    
                    <?php if (isset($testResult['date'])): ?>
                        <p><strong>Date:</strong> <?php echo htmlspecialchars($testResult['date']); ?></p>
                        <p><strong>Time:</strong> <?php echo htmlspecialchars($testResult['time']); ?></p>
                    <?php endif; ?>
                    
                    <?php if (isset($testResult['invoice_id'])): ?>
                        <p><strong>Invoice ID:</strong> <?php echo htmlspecialchars($testResult['invoice_id']); ?></p>
                        <?php if (isset($testResult['result']['invoice_url'])): ?>
                            <p><strong>Invoice URL:</strong> <a href="<?php echo htmlspecialchars($testResult['result']['invoice_url']); ?>" target="_blank"><?php echo htmlspecialchars($testResult['result']['invoice_url']); ?></a></p>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <p><strong>HTTP Code:</strong> <?php echo $testResult['result']['http_code']; ?></p>
                    
                    <div class="api-endpoint">
                        <strong>API URL:</strong><br>
                        <?php echo htmlspecialchars($testResult['result']['url']); ?>
                    </div>
                    
                    <?php if (!empty($testResult['result']['response'])): ?>
                        <p><strong>API Response:</strong></p>
                        <pre style="background: #fff; padding: 10px; border-radius: 5px; max-height: 200px; overflow: auto;"><?php echo htmlspecialchars($testResult['result']['response']); ?></pre>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Main Test Form -->
        <div class="api-card">
            <div class="api-header">
                <div class="api-icon">🧪</div>
                <h2 class="api-title">WhatsApp API Tester</h2>
            </div>

            <form method="POST" action="" id="testForm">
                <div class="form-section">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-user"></i> Customer Name:</label>
                                <input type="text" name="customer_name" class="form-control" 
                                       placeholder="Enter customer name" 
                                       value="Test Customer" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-mobile-alt"></i> Mobile Number:</label>
                                <input type="text" name="mobile" class="form-control" 
                                       placeholder="Enter 10-digit mobile (without +91)" 
                                       pattern="[0-9]{10}" 
                                       value="7020181674" required>
                                <small class="form-text text-muted">Enter 10 digits only. Country code +91 will be added automatically.</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Select Message Type:</label>
                        <select name="message_type" id="messageType" class="form-control" required>
                            <option value="">-- Select Message Type --</option>
                            <option value="loyaltycardpromo">1. Loyalty Card Promo</option>
                            <option value="appointmentreminder">2. Appointment Reminder</option>
                            <option value="birthdaywish">3. Birthday Wish</option>
                            <option value="birthdayoffer">4. Birthday Offer</option>
                            <option value="invoice">5. Invoice Link</option>
                        </select>
                    </div>

                    <!-- Conditional Fields for Appointment Reminder -->
                    <div id="appointmentFields" class="conditional-fields">
                        <h5><i class="fas fa-calendar-alt"></i> Appointment Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Appointment Date:</label>
                                    <input type="date" name="appointment_date" class="form-control" 
                                           value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Appointment Time:</label>
                                    <input type="time" name="appointment_time" class="form-control" 
                                           value="10:00">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Conditional Fields for Invoice -->
                    <div id="invoiceFields" class="conditional-fields">
                        <h5><i class="fas fa-file-invoice"></i> Invoice Details</h5>
                        <div class="form-group">
                            <label>Invoice ID:</label>
                            <input type="number" name="invoice_id" class="form-control" 
                                   placeholder="Enter invoice ID" value="1">
                            <small class="form-text text-muted">Enter the invoice ID from your database</small>
                        </div>
                    </div>

                    <button type="submit" name="send_test" class="btn-test btn-block">
                        <i class="fab fa-whatsapp"></i> Send Test Message
                    </button>
                </div>
            </form>
        </div>

        <!-- API Information Cards -->
        <div class="row">
            <!-- API 1: Loyalty Card -->
            <div class="col-md-6">
                <div class="api-card">
                    <div class="api-header">
                        <div class="api-icon">💳</div>
                        <div>
                            <h3 class="api-title">1. Loyalty Card Promo</h3>
                        </div>
                    </div>
                    <p><strong>Endpoint:</strong></p>
                    <div class="api-endpoint">https://webhook.whatapi.in/webhook/68e0e5d51b9845c02d335132</div>
                    <p><strong>Format:</strong> ?number=91{mobile}&message=loyaltycardpromo,{name}</p>
                </div>
            </div>

            <!-- API 2: Appointment Reminder -->
            <div class="col-md-6">
                <div class="api-card">
                    <div class="api-header">
                        <div class="api-icon">📅</div>
                        <div>
                            <h3 class="api-title">2. Appointment Reminder</h3>
                        </div>
                    </div>
                    <p><strong>Endpoint:</strong></p>
                    <div class="api-endpoint">https://webhook.whatapi.in/webhook/68e0e02c1b9845c02d334abb</div>
                    <p><strong>Format:</strong> ?number=91{mobile}&message=appointmentreminder,{name},{date},{time}</p>
                </div>
            </div>

            <!-- API 3: Birthday Wish -->
            <div class="col-md-6">
                <div class="api-card">
                    <div class="api-header">
                        <div class="api-icon">🎂</div>
                        <div>
                            <h3 class="api-title">3. Birthday Wish</h3>
                        </div>
                    </div>
                    <p><strong>Endpoint:</strong></p>
                    <div class="api-endpoint">https://webhook.whatapi.in/webhook/68e0e5d51b9845c02d335132</div>
                    <p><strong>Format:</strong> ?number=91{mobile}&message=birthdaywish,{name}</p>
                </div>
            </div>

            <!-- API 4: Birthday Offer -->
            <div class="col-md-6">
                <div class="api-card">
                    <div class="api-header">
                        <div class="api-icon">🎁</div>
                        <div>
                            <h3 class="api-title">4. Birthday Offer</h3>
                        </div>
                    </div>
                    <p><strong>Endpoint:</strong></p>
                    <div class="api-endpoint">https://webhook.whatapi.in/webhook/68e0e5d51b9845c02d335132</div>
                    <p><strong>Format:</strong> ?number=91{mobile}&message=birthdayoffer,{name}</p>
                </div>
            </div>

            <!-- API 5: Invoice Link -->
            <div class="col-md-12">
                <div class="api-card">
                    <div class="api-header">
                        <div class="api-icon">📄</div>
                        <div>
                            <h3 class="api-title">5. Invoice Link</h3>
                        </div>
                    </div>
                    <p><strong>Endpoint:</strong></p>
                    <div class="api-endpoint">https://webhook.whatapi.in/webhook/68f0820a1b9845c02d3afbd7</div>
                    <p><strong>Format:</strong> ?number=91{mobile}&message=ram,{name},{invoice_url}</p>
                    <p><strong>Note:</strong> Invoice URL is generated with secure token to mask invoice ID</p>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-4">
            <a href="dashboard.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show/hide conditional fields based on message type
        document.getElementById('messageType').addEventListener('change', function() {
            var appointmentFields = document.getElementById('appointmentFields');
            var invoiceFields = document.getElementById('invoiceFields');
            
            // Hide all conditional fields first
            appointmentFields.style.display = 'none';
            invoiceFields.style.display = 'none';
            
            // Show relevant fields
            if(this.value === 'appointmentreminder') {
                appointmentFields.style.display = 'block';
            } else if(this.value === 'invoice') {
                invoiceFields.style.display = 'block';
            }
        });
    </script>
</body>
</html>
