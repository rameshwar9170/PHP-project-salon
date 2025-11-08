<?php
require_once 'config.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $person_type = $_POST['person_type'];
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $gender = $_POST['gender'] ?? 'Male';
    $tomorrow = date('Y-m-d', strtotime('+1 day'));
    
    try {
        $pdo = getDBConnection();
        
        if ($person_type === 'employee') {
            // Add to employee_master
            $stmt = $pdo->prepare("
                INSERT INTO employee_master (employee_name, contact, date_of_birth, designation, status) 
                VALUES (?, ?, ?, 'Test Employee', '0')
            ");
            $stmt->execute([$full_name, $mobile_number, $tomorrow]);
            
        } else {
            // Add to customer_master
            $stmt = $pdo->prepare("
                INSERT INTO customer_master (full_name, mobile_number, date_of_birth, gender, status, add_date) 
                VALUES (?, ?, ?, ?, '0', CURDATE())
            ");
            $stmt->execute([$full_name, $mobile_number, $tomorrow, $gender]);
        }
        
        $message = "✅ Test $person_type added successfully with tomorrow's birthday! They will receive offer message today.";
        $messageType = 'success';
        
    } catch (Exception $e) {
        $message = "❌ Error: " . $e->getMessage();
        $messageType = 'error';
    }
}

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$tomorrowFormatted = date('d M Y', strtotime('+1 day'));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Tomorrow Birthday - Test Offer Messages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .offer-card { background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); color: white; }
    </style>
</head>
<body class="bg-light p-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    🎁 Add Test Person for Tomorrow's Birthday
                </h1>
                <p class="text-center text-muted">
                    Add people with <strong>tomorrow's birthday (<?php echo $tomorrowFormatted; ?>)</strong> to test offer messages
                </p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header offer-card">
                        <h5>🎂 Add Person with Tomorrow's Birthday</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Person Type *</label>
                                <select name="person_type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="employee">👨‍💼 Employee</option>
                                    <option value="customer">👥 Customer</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="Test Offer User <?php echo date('His'); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="text" name="mobile_number" class="form-control" 
                                       value="91999<?php echo rand(1000000, 9999999); ?>" required>
                                <small class="text-muted">Include country code (e.g., 91 for India)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Birthday (Auto-set to Tomorrow)</label>
                                <input type="date" class="form-control" value="<?php echo $tomorrow; ?>" readonly>
                                <small class="text-success">✅ Set to tomorrow (<?php echo $tomorrowFormatted; ?>) for offer message testing</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-control">
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-warning w-100">
                                🎁 Add Test Person for Offer Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5>📋 Testing Steps</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <h6>Step 1: Add Person</h6>
                                <p class="small">Use form above to add person with tomorrow's birthday</p>
                            </div>
                            <div class="col-md-3">
                                <h6>Step 2: Test Offers</h6>
                                <p class="small">Go to <a href="test_offer_messages.php">Offer Messages Test</a></p>
                            </div>
                            <div class="col-md-3">
                                <h6>Step 3: Send Message</h6>
                                <p class="small">Click "Send ALL Offer Messages" button</p>
                            </div>
                            <div class="col-md-3">
                                <h6>Step 4: Check Result</h6>
                                <p class="small">Verify WhatsApp message received</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-3">
            <div class="col-12 text-center">
                <a href="test_offer_messages.php" class="btn btn-warning me-2">
                    🎁 Test Offer Messages
                </a>
                <a href="comprehensive_dashboard.php" class="btn btn-primary me-2">
                    🏠 Main Dashboard
                </a>
                <a href="add_customer_birthday.php" class="btn btn-success">
                    👤 Add Regular Customer
                </a>
            </div>
        </div>

        <!-- API Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5>🔄 How Offer Messages Work</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li><strong>Birthday Greeting:</strong> Sent on the actual birthday at 9:00 AM</li>
                            <li><strong>Birthday Offer:</strong> Sent 1 day BEFORE birthday at 9:00 AM</li>
                            <li><strong>Different APIs:</strong> Uses separate WhatsApp endpoints for greeting vs offer</li>
                            <li><strong>Message Types:</strong> 
                                <ul>
                                    <li><code>birthdaygreeting</code> - Regular wishes</li>
                                    <li><code>birthdayoffergreeting</code> - Special offers</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
