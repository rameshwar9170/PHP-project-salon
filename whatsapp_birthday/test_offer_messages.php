<?php
require_once 'ComprehensiveBirthdayService.php';

echo "<h1>🎁 Birthday Offer Messages Test</h1>";

$birthdayService = new ComprehensiveBirthdayService();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'send_offer_test':
                $testName = $_POST['test_name'];
                $testPhone = $_POST['test_phone'];
                
                $result = $birthdayService->sendBirthdayOfferMessage($testPhone, $testName);
                
                if ($result['success']) {
                    $message = "✅ Offer message sent successfully to $testName!";
                    $messageType = 'success';
                } else {
                    $message = "❌ Failed to send offer message: " . $result['error'];
                    $messageType = 'error';
                }
                break;
                
            case 'send_all_offers':
                $results = $birthdayService->processAllTomorrowsBirthdayOffers();
                
                $totalPeople = count($results);
                $successCount = 0;
                $failureCount = 0;
                
                foreach ($results as $result) {
                    if ($result['result']['success']) {
                        $successCount++;
                    } else {
                        $failureCount++;
                    }
                }
                
                if ($totalPeople > 0) {
                    $message = "🎁 Offer messages sent! Total: $totalPeople, Success: $successCount, Failed: $failureCount";
                    $messageType = $successCount > 0 ? 'success' : 'warning';
                } else {
                    $message = "ℹ️ No users have birthdays tomorrow.";
                    $messageType = 'info';
                }
                break;
        }
    }
}

// Get tomorrow's birthday statistics
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$tomorrowFormatted = date('m-d', strtotime('+1 day'));

echo "<div style='background: #e3f2fd; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>";
echo "<h3>📅 Offer Message System Info</h3>";
echo "<p><strong>How it works:</strong> Birthday offer messages are sent <strong>1 day BEFORE</strong> the actual birthday.</p>";
echo "<p><strong>Tomorrow's Date:</strong> " . date('d M Y', strtotime('+1 day')) . " (Format: $tomorrowFormatted)</p>";
echo "<p><strong>API Endpoints:</strong></p>";
echo "<ul>";
echo "<li><strong>Birthday Greeting:</strong> " . WHATSAPP_API_BASE_URL . "</li>";
echo "<li><strong>Birthday Offer:</strong> " . WHATSAPP_OFFER_API_BASE_URL . "</li>";
echo "</ul>";
echo "</div>";

if ($message): ?>
<div class="alert alert-<?php echo $messageType === 'success' ? 'success' : ($messageType === 'error' ? 'danger' : ($messageType === 'warning' ? 'warning' : 'info')); ?>" style="padding: 10px; margin: 10px 0; border-radius: 5px;">
    <?php echo $message; ?>
</div>
<?php endif;

// Get tomorrow's birthdays
try {
    $tomorrowEmployees = $birthdayService->getTomorrowsEmployeeBirthdays();
    $tomorrowCustomers = $birthdayService->getTomorrowsCustomerBirthdays();
    $tomorrowAppointments = $birthdayService->getTomorrowsAppointmentBirthdays();
    $allTomorrowsBirthdays = $birthdayService->getAllTomorrowsBirthdays();
} catch (Exception $e) {
    echo "<div style='background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px;'>";
    echo "❌ Error getting tomorrow's birthdays: " . $e->getMessage();
    echo "</div>";
    $tomorrowEmployees = $tomorrowCustomers = $tomorrowAppointments = $allTomorrowsBirthdays = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Birthday Offer Messages Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .offer-card { background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); color: white; }
        .employee-card { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
        .customer-card { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; }
        .appointment-card { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white; }
        .person-card { border-left: 4px solid #ff6b6b; background: #fff3e0; padding: 10px; margin: 5px 0; border-radius: 5px; }
    </style>
</head>
<body class="bg-light p-4">

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card employee-card">
            <div class="card-body text-center">
                <h3><?php echo count($tomorrowEmployees); ?></h3>
                <p class="mb-0">Employees</p>
                <small>Tomorrow's Birthdays</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card customer-card">
            <div class="card-body text-center">
                <h3><?php echo count($tomorrowCustomers); ?></h3>
                <p class="mb-0">Customers</p>
                <small>Tomorrow's Birthdays</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card appointment-card">
            <div class="card-body text-center">
                <h3><?php echo count($tomorrowAppointments); ?></h3>
                <p class="mb-0">Appointment Users</p>
                <small>Tomorrow's Birthdays</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card offer-card">
            <div class="card-body text-center">
                <h3><?php echo count($allTomorrowsBirthdays); ?></h3>
                <p class="mb-0">Total Unique</p>
                <small>Offer Messages Ready</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Control Panel -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header" style="background: #ff6b6b; color: white;">
                <h5>🎁 Offer Message Controls</h5>
            </div>
            <div class="card-body">
                <!-- Send All Offers -->
                <form method="POST" class="mb-3">
                    <input type="hidden" name="action" value="send_all_offers">
                    <button type="submit" class="btn btn-warning btn-lg w-100">
                        🎁 Send ALL Offer Messages Now
                    </button>
                </form>
                
                <!-- Manual Test -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h6>🧪 Manual Test</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="send_offer_test">
                            <div class="mb-2">
                                <input type="text" name="test_name" class="form-control" placeholder="Person Name" value="Test User" required>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="test_phone" class="form-control" placeholder="Phone Number" value="917020181674" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                📱 Send Test Offer
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="mt-3">
                    <a href="comprehensive_dashboard.php" class="btn btn-primary w-100 mb-2">
                        🏠 Main Dashboard
                    </a>
                    <a href="add_customer_birthday.php" class="btn btn-info w-100 mb-2">
                        👤 Add Customer
                    </a>
                    <a href="logs/" class="btn btn-secondary w-100" target="_blank">
                        📋 View Logs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tomorrow's Birthdays -->
    <div class="col-md-8">
        <h4>🎂 People with Birthdays Tomorrow (Will get offer messages today)</h4>
        
        <?php if (empty($allTomorrowsBirthdays)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-gift fa-3x text-muted mb-3"></i>
                    <h5>No Birthdays Tomorrow</h5>
                    <p class="text-muted">No one has birthdays tomorrow, so no offer messages to send today.</p>
                    <p class="text-muted"><strong>Tip:</strong> Add people with tomorrow's birthday to test offer messages.</p>
                </div>
            </div>
        <?php else: ?>
            
            <!-- Employees -->
            <?php if (!empty($tomorrowEmployees)): ?>
            <div class="card mb-3">
                <div class="card-header employee-card">
                    <h6>👨‍💼 Employees (<?php echo count($tomorrowEmployees); ?>)</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($tomorrowEmployees as $employee): ?>
                    <div class="person-card">
                        <strong><?php echo htmlspecialchars($employee['name']); ?></strong><br>
                        <small>📞 <?php echo htmlspecialchars($employee['phone']); ?> | 🎂 <?php echo date('M d, Y', strtotime($employee['birthday'])); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Customers -->
            <?php if (!empty($tomorrowCustomers)): ?>
            <div class="card mb-3">
                <div class="card-header customer-card">
                    <h6>👥 Customers (<?php echo count($tomorrowCustomers); ?>)</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($tomorrowCustomers as $customer): ?>
                    <div class="person-card">
                        <strong><?php echo htmlspecialchars($customer['name']); ?></strong><br>
                        <small>📞 <?php echo htmlspecialchars($customer['phone']); ?> | 🎂 <?php echo date('M d, Y', strtotime($customer['birthday'])); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Appointment Customers -->
            <?php if (!empty($tomorrowAppointments)): ?>
            <div class="card mb-3">
                <div class="card-header appointment-card">
                    <h6>📅 Appointment Customers (<?php echo count($tomorrowAppointments); ?>)</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($tomorrowAppointments as $customer): ?>
                    <div class="person-card">
                        <strong><?php echo htmlspecialchars($customer['name']); ?></strong><br>
                        <small>📞 <?php echo htmlspecialchars($customer['phone']); ?> | 🎂 <?php echo date('M d, Y', strtotime($customer['birthday'])); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>
</div>

<!-- API Format Examples -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5>📡 API Format Examples</h5>
            </div>
            <div class="card-body">
                <h6>Birthday Greeting API (Today's birthdays):</h6>
                <code style="background: #f8f9fa; padding: 5px; display: block; margin-bottom: 10px;">
                    <?php echo WHATSAPP_API_BASE_URL; ?>?number=919175514916&message=birthdaygreeting,John Doe
                </code>
                
                <h6>Birthday Offer API (Tomorrow's birthdays):</h6>
                <code style="background: #fff3e0; padding: 5px; display: block; margin-bottom: 10px;">
                    <?php echo WHATSAPP_OFFER_API_BASE_URL; ?>?number=919175514916&message=birthdayoffergreeting,John Doe
                </code>
                
                <h6>Message Types:</h6>
                <ul>
                    <li><strong>birthdaygreeting</strong> - Regular birthday wishes (sent on birthday)</li>
                    <li><strong>birthdayoffergreeting</strong> - Birthday offers (sent 1 day before birthday)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Test Instructions -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5>🧪 How to Test Offer Messages</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6>1. Add Test Person</h6>
                        <p class="small">Add employee/customer with <strong>tomorrow's date</strong> as birthday</p>
                    </div>
                    <div class="col-md-4">
                        <h6>2. Send Offer Message</h6>
                        <p class="small">Use "Send ALL Offer Messages" or manual test form above</p>
                    </div>
                    <div class="col-md-4">
                        <h6>3. Check Results</h6>
                        <p class="small">Check WhatsApp and logs to verify message delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
