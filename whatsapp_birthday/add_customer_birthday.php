<?php
require_once 'config.php';

$message = '';
$messageType = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $mobile_number = $_POST['mobile_number'];
    $date_of_birth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $add_date = date('Y-m-d');
    
    try {
        $pdo = getDBConnection();
        
        // Check if mobile number already exists
        $stmt = $pdo->prepare("SELECT id FROM customer_master WHERE mobile_number = ?");
        $stmt->execute([$mobile_number]);
        
        if ($stmt->rowCount() > 0) {
            $message = "This mobile number is already registered!";
            $messageType = 'error';
        } else {
            // Insert new customer
            $stmt = $pdo->prepare("
                INSERT INTO customer_master (full_name, mobile_number, date_of_birth, gender, address, city, status, add_date) 
                VALUES (?, ?, ?, ?, ?, ?, '0', ?)
            ");
            $stmt->execute([$full_name, $mobile_number, $date_of_birth, $gender, $address, $city, $add_date]);
            
            $message = "Customer added successfully! They will receive birthday wishes on their birthday.";
            $messageType = 'success';
            
            // Clear form
            $full_name = $mobile_number = $date_of_birth = $gender = $address = $city = '';
        }
        
    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
        $messageType = 'error';
    }
}

// Get recent customers
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT id, full_name, mobile_number, date_of_birth, gender, add_date 
        FROM customer_master 
        WHERE status = '0' 
        ORDER BY add_date DESC 
        LIMIT 10
    ");
    $recentCustomers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $recentCustomers = [];
}

// Get today's birthday customers
try {
    $today = date('m-d');
    $stmt = $pdo->prepare("
        SELECT full_name, mobile_number, date_of_birth 
        FROM customer_master 
        WHERE DATE_FORMAT(date_of_birth, '%m-%d') = ? 
        AND mobile_number IS NOT NULL 
        AND mobile_number != ''
        AND status = '0'
    ");
    $stmt->execute([$today]);
    $todaysBirthdays = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $todaysBirthdays = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Customer for Birthday Wishes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .birthday-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .customer-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-user-plus text-primary"></i>
                    Add Customer for Birthday Wishes
                </h1>
                <p class="text-center text-muted">
                    Add customers who will receive automatic WhatsApp birthday wishes
                </p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Add Customer Form -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-user-plus"></i> Add New Customer</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" 
                                       value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="text" name="mobile_number" class="form-control" 
                                       placeholder="919876543210" 
                                       value="<?php echo isset($mobile_number) ? htmlspecialchars($mobile_number) : ''; ?>" required>
                                <small class="text-muted">Include country code (e.g., 91 for India)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Date of Birth *</label>
                                <input type="date" name="date_of_birth" class="form-control" 
                                       value="<?php echo isset($date_of_birth) ? htmlspecialchars($date_of_birth) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Gender *</label>
                                <select name="gender" class="form-control" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo (isset($gender) && $gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo (isset($gender) && $gender === 'Female') ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="2"><?php echo isset($address) ? htmlspecialchars($address) : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" 
                                       value="<?php echo isset($city) ? htmlspecialchars($city) : ''; ?>">
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-save"></i> Add Customer
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistics and Info -->
            <div class="col-md-6">
                <!-- Today's Birthdays -->
                <div class="card birthday-card mb-3">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-birthday-cake"></i> <?php echo count($todaysBirthdays); ?></h3>
                        <p class="mb-0">Customer Birthdays Today</p>
                        <?php if (!empty($todaysBirthdays)): ?>
                            <hr style="border-color: rgba(255,255,255,0.3);">
                            <?php foreach ($todaysBirthdays as $birthday): ?>
                                <small class="d-block">🎉 <?php echo htmlspecialchars($birthday['full_name']); ?></small>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="comprehensive_dashboard.php" class="btn btn-primary">
                                <i class="fas fa-tachometer-alt"></i> Birthday Dashboard
                            </a>
                            <a href="test_customer_data.php" class="btn btn-info">
                                <i class="fas fa-vial"></i> Test Customer Data
                            </a>
                            <a href="../admin/customer_master_table.php" class="btn btn-success">
                                <i class="fas fa-table"></i> View All Customers
                            </a>
                            <a href="comprehensive_scheduler.php?force=true" class="btn btn-warning" target="_blank">
                                <i class="fas fa-play"></i> Test Birthday Messages
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Customers -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Recent Customers</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentCustomers)): ?>
                            <p class="text-muted">No customers added yet.</p>
                        <?php else: ?>
                            <?php foreach ($recentCustomers as $customer): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                <div>
                                    <strong><?php echo htmlspecialchars($customer['full_name']); ?></strong><br>
                                    <small class="text-muted">
                                        📞 <?php echo htmlspecialchars($customer['mobile_number']); ?><br>
                                        🎂 <?php echo date('M d, Y', strtotime($customer['date_of_birth'])); ?>
                                    </small>
                                </div>
                                <small class="text-muted">
                                    <?php echo date('M d', strtotime($customer['add_date'])); ?>
                                </small>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-info-circle"></i> How Birthday Wishes Work</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h6><i class="fas fa-clock text-primary"></i> Automatic Schedule</h6>
                                <p class="small">Birthday messages are sent automatically at <strong>9:00 AM daily</strong> to all customers whose birthday is today.</p>
                            </div>
                            <div class="col-md-4">
                                <h6><i class="fas fa-mobile-alt text-success"></i> WhatsApp Messages</h6>
                                <p class="small">Messages are sent via WhatsApp API to the mobile numbers you provide. Make sure numbers include country code.</p>
                            </div>
                            <div class="col-md-4">
                                <h6><i class="fas fa-shield-alt text-warning"></i> No Duplicates</h6>
                                <p class="small">The system prevents duplicate messages - each person gets only one birthday message per day.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
