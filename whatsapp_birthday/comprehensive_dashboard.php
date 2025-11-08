<?php
require_once 'ComprehensiveBirthdayService.php';

$birthdayService = new ComprehensiveBirthdayService();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'send_all_now':
                // Send birthday messages to all users immediately
                $results = $birthdayService->processAllTodaysBirthdays();
                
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
                    $message = "Messages sent to ALL users! Total: $totalPeople, Success: $successCount, Failed: $failureCount";
                    $messageType = $successCount > 0 ? 'success' : 'warning';
                } else {
                    $message = "No users with birthdays today found across all databases.";
                    $messageType = 'info';
                }
                break;
                
            case 'test_individual':
                // Send test message to individual person
                $personType = $_POST['person_type'];
                $personId = $_POST['person_id'];
                $personName = $_POST['person_name'];
                $personPhone = $_POST['person_phone'];
                
                $result = $birthdayService->sendMessage($personPhone, $personName);
                
                if ($result['success']) {
                    $message = "Test message sent successfully to $personName ($personPhone)!";
                    $messageType = 'success';
                } else {
                    $message = "Failed to send test message to $personName: " . $result['error'];
                    $messageType = 'error';
                }
                break;
        }
    }
}

// Get birthday statistics
$stats = $birthdayService->getBirthdayStatistics();

// Get recent logs
$pdo = getDBConnection();
try {
    $stmt = $pdo->query("
        SELECT * FROM comprehensive_birthday_logs 
        ORDER BY sent_date DESC, created_at DESC 
        LIMIT 10
    ");
    $recentLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $recentLogs = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprehensive Birthday Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .employee-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .customer-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        .appointment-card {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            color: white;
        }
        .birthday-person {
            border-left: 4px solid #28a745;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            transition: transform 0.2s;
        }
        .birthday-person:hover {
            transform: translateY(-2px);
        }
        .today-birthday {
            border-left-color: #dc3545;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 100%);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-birthday-cake text-primary"></i>
                    Comprehensive Birthday Manager
                </h1>
                <p class="text-center text-muted">
                    Automatic birthday wishes for <strong>ALL users</strong> - Employees, Customers & Appointment Customers at 9:00 AM daily
                </p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : ($messageType === 'error' ? 'danger' : ($messageType === 'warning' ? 'warning' : 'info')); ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card employee-card">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-users"></i> <?php echo $stats['employees']; ?></h3>
                        <p class="mb-0">Employees</p>
                        <small>Today's Birthdays</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card customer-card">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-user-friends"></i> <?php echo $stats['customers']; ?></h3>
                        <p class="mb-0">Customers</p>
                        <small>Today's Birthdays</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card appointment-card">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-calendar-check"></i> <?php echo $stats['appointment_customers']; ?></h3>
                        <p class="mb-0">Appointment Users</p>
                        <small>Today's Birthdays</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-birthday-cake"></i> <?php echo $stats['total_unique']; ?></h3>
                        <p class="mb-0">Total Unique</p>
                        <small>9:00 AM Daily Check</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Control Panel -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-control"></i> Control Panel</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="action" value="send_all_now">
                            <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                                <i class="fas fa-paper-plane"></i> Send to ALL Users Now
                            </button>
                        </form>
                        
                        <div class="d-grid gap-2">
                            <a href="comprehensive_scheduler.php?force=true" class="btn btn-warning" target="_blank">
                                <i class="fas fa-play"></i> Run Full Scheduler
                            </a>
                            <a href="../admin/employee_master.php" class="btn btn-info">
                                <i class="fas fa-users"></i> Manage Employees
                            </a>
                            <a href="../admin/customer_master.php" class="btn btn-success">
                                <i class="fas fa-user-plus"></i> Manage Customers
                            </a>
                            <a href="logs/" class="btn btn-secondary" target="_blank">
                                <i class="fas fa-file-alt"></i> View Logs
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentLogs)): ?>
                            <p class="text-muted">No birthday messages sent yet.</p>
                        <?php else: ?>
                            <?php foreach ($recentLogs as $log): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                                <div>
                                    <small class="fw-bold">ID: <?php echo $log['person_id']; ?></small><br>
                                    <small class="text-muted">
                                        <?php echo ucfirst($log['person_type']); ?> | 
                                        <?php echo date('M d', strtotime($log['sent_date'])); ?>
                                    </small>
                                </div>
                                <span class="badge bg-<?php echo $log['status'] === 'sent' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($log['status']); ?>
                                </span>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Today's Birthdays by Category -->
            <div class="col-md-8">
                <!-- Employees -->
                <?php if (!empty($stats['details']['employees'])): ?>
                <div class="card mb-3">
                    <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                        <h5><i class="fas fa-users"></i> Employee Birthdays Today (<?php echo count($stats['details']['employees']); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($stats['details']['employees'] as $employee): ?>
                            <div class="col-md-6 mb-3">
                                <div class="birthday-person today-birthday p-3 rounded">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">👨‍💼 <?php echo htmlspecialchars($employee['name']); ?></h6>
                                            <small class="text-muted">📞 <?php echo htmlspecialchars($employee['phone']); ?></small><br>
                                            <small class="text-muted">💼 <?php echo htmlspecialchars($employee['designation']); ?></small>
                                        </div>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="test_individual">
                                            <input type="hidden" name="person_type" value="employee">
                                            <input type="hidden" name="person_id" value="<?php echo $employee['id']; ?>">
                                            <input type="hidden" name="person_name" value="<?php echo $employee['name']; ?>">
                                            <input type="hidden" name="person_phone" value="<?php echo $employee['phone']; ?>">
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Customers -->
                <?php if (!empty($stats['details']['customers'])): ?>
                <div class="card mb-3">
                    <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                        <h5><i class="fas fa-user-friends"></i> Customer Birthdays Today (<?php echo count($stats['details']['customers']); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($stats['details']['customers'] as $customer): ?>
                            <div class="col-md-6 mb-3">
                                <div class="birthday-person today-birthday p-3 rounded">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">👤 <?php echo htmlspecialchars($customer['name']); ?></h6>
                                            <small class="text-muted">📞 <?php echo htmlspecialchars($customer['phone']); ?></small><br>
                                            <small class="text-muted">👥 <?php echo htmlspecialchars($customer['gender']); ?></small>
                                        </div>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="test_individual">
                                            <input type="hidden" name="person_type" value="customer">
                                            <input type="hidden" name="person_id" value="<?php echo $customer['id']; ?>">
                                            <input type="hidden" name="person_name" value="<?php echo $customer['name']; ?>">
                                            <input type="hidden" name="person_phone" value="<?php echo $customer['phone']; ?>">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Appointment Customers -->
                <?php if (!empty($stats['details']['appointment_customers'])): ?>
                <div class="card mb-3">
                    <div class="card-header" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: white;">
                        <h5><i class="fas fa-calendar-check"></i> Appointment Customer Birthdays Today (<?php echo count($stats['details']['appointment_customers']); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($stats['details']['appointment_customers'] as $customer): ?>
                            <div class="col-md-6 mb-3">
                                <div class="birthday-person today-birthday p-3 rounded">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">📅 <?php echo htmlspecialchars($customer['name']); ?></h6>
                                            <small class="text-muted">📞 <?php echo htmlspecialchars($customer['phone']); ?></small>
                                        </div>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="action" value="test_individual">
                                            <input type="hidden" name="person_type" value="appointment_customer">
                                            <input type="hidden" name="person_id" value="<?php echo $customer['id']; ?>">
                                            <input type="hidden" name="person_name" value="<?php echo $customer['name']; ?>">
                                            <input type="hidden" name="person_phone" value="<?php echo $customer['phone']; ?>">
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- No Birthdays Message -->
                <?php if ($stats['total_unique'] == 0): ?>
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-birthday-cake fa-3x text-muted mb-3"></i>
                        <h5>No Birthdays Today</h5>
                        <p class="text-muted">No employees, customers, or appointment users have birthdays today.</p>
                        <p class="text-muted">The system will automatically check again tomorrow at 9:00 AM.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
