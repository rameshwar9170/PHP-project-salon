<?php
require_once 'ComprehensiveBirthdayService.php';

$birthdayService = new ComprehensiveBirthdayService();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'send_greetings_now':
                $results = $birthdayService->processAllTodaysBirthdays();
                
                $totalPeople = count($results);
                $successCount = 0;
                
                foreach ($results as $result) {
                    if ($result['result']['success']) {
                        $successCount++;
                    }
                }
                
                if ($totalPeople > 0) {
                    $message = "Birthday GREETINGS sent! Total: $totalPeople, Success: $successCount";
                    $messageType = 'success';
                } else {
                    $message = "No users with birthdays today found.";
                    $messageType = 'info';
                }
                break;
                
            case 'send_offers_now':
                $results = $birthdayService->processAllTodaysBirthdayOffers();
                
                $totalPeople = count($results);
                $successCount = 0;
                
                foreach ($results as $result) {
                    if ($result['result']['success']) {
                        $successCount++;
                    }
                }
                
                if ($totalPeople > 0) {
                    $message = "Birthday OFFERS sent! Total: $totalPeople, Success: $successCount";
                    $messageType = 'success';
                } else {
                    $message = "No users with birthdays today found.";
                    $messageType = 'info';
                }
                break;
                
            case 'send_both_now':
                // Send greetings first
                $greetingResults = $birthdayService->processAllTodaysBirthdays();
                sleep(2); // Wait 2 seconds
                $offerResults = $birthdayService->processAllTodaysBirthdayOffers();
                
                $totalGreetings = count($greetingResults);
                $totalOffers = count($offerResults);
                
                $message = "BOTH messages sent! Greetings: $totalGreetings, Offers: $totalOffers";
                $messageType = 'success';
                break;
        }
    }
}

// Get birthday statistics
$stats = $birthdayService->getBirthdayStatistics();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dual Message Birthday System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .greeting-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .offer-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stats-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .time-card {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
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
                    <i class="fas fa-gift text-danger"></i>
                    Dual Message Birthday System
                </h1>
                <p class="text-center text-muted">
                    <strong>9:00 AM</strong> - Birthday Greetings | <strong>9:01 AM</strong> - Birthday Offers
                    <br>Automatic messages for ALL users daily
                </p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : ($messageType === 'error' ? 'danger' : 'info'); ?> alert-dismissible fade show">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Control Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card greeting-card">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-smile"></i></h3>
                        <h5>Birthday Greetings</h5>
                        <p class="mb-3">9:00 AM Daily</p>
                        <form method="POST">
                            <input type="hidden" name="action" value="send_greetings_now">
                            <button type="submit" class="btn btn-light">
                                <i class="fas fa-paper-plane"></i> Send Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card offer-card">
                    <div class="card-body text-center">
                        <h3><i class="fas fa-gift"></i></h3>
                        <h5>Birthday Offers</h5>
                        <p class="mb-3">9:01 AM Daily</p>
                        <form method="POST">
                            <input type="hidden" name="action" value="send_offers_now">
                            <button type="submit" class="btn btn-light">
                                <i class="fas fa-tags"></i> Send Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body text-center">
                        <h3><?php echo $stats['total_unique']; ?></h3>
                        <h5>Today's Birthdays</h5>
                        <p class="mb-3">All Users</p>
                        <form method="POST">
                            <input type="hidden" name="action" value="send_both_now">
                            <button type="submit" class="btn btn-light">
                                <i class="fas fa-rocket"></i> Send Both
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card time-card">
                    <div class="card-body text-center">
                        <h3><?php echo date('H:i'); ?></h3>
                        <h5>Current Time</h5>
                        <p class="mb-3">Live Status</p>
                        <span class="badge bg-light text-dark">
                            <?php 
                            $currentHour = (int)date('H');
                            $currentMinute = (int)date('i');
                            if ($currentHour == 9 && $currentMinute == 0) {
                                echo "🎉 Greeting Time!";
                            } elseif ($currentHour == 9 && $currentMinute == 1) {
                                echo "🎁 Offer Time!";
                            } else {
                                echo "⏰ Waiting...";
                            }
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- API URLs Display -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-link"></i> API Configuration</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>🎉 Birthday Greeting API:</h6>
                                <code class="d-block bg-light p-2 rounded"><?php echo WHATSAPP_API_BASE_URL; ?>?number={phone}&message=birthdaygreeting,{name}</code>
                            </div>
                            <div class="col-md-6">
                                <h6>🎁 Birthday Offer API:</h6>
                                <code class="d-block bg-light p-2 rounded"><?php echo WHATSAPP_OFFER_API_BASE_URL; ?>?number={phone}&message=birthdayoffergreeting,{name}</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-primary"><?php echo $stats['employees']; ?></h4>
                        <p class="mb-0">👨‍💼 Employees</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-success"><?php echo $stats['customers']; ?></h4>
                        <p class="mb-0">👤 Customers</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-warning"><?php echo $stats['appointment_customers']; ?></h4>
                        <p class="mb-0">📅 Appointment Users</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h4 class="text-danger"><?php echo $stats['total_unique']; ?></h4>
                        <p class="mb-0">🎂 Total Unique</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Birthdays -->
        <?php if ($stats['total_unique'] > 0): ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5><i class="fas fa-birthday-cake"></i> Today's Birthdays (<?php echo $stats['total_unique']; ?>)</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <?php foreach ($stats['details']['all_unique'] as $person): ?>
                            <div class="col-md-6 mb-3">
                                <div class="birthday-person today-birthday p-3 rounded">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">
                                                <?php 
                                                $icon = $person['type'] === 'employee' ? '👨‍💼' : ($person['type'] === 'customer' ? '👤' : '📅');
                                                echo $icon . ' ' . htmlspecialchars($person['name']); 
                                                ?>
                                            </h6>
                                            <small class="text-muted">📞 <?php echo htmlspecialchars($person['phone']); ?></small><br>
                                            <small class="text-muted">🏷️ <?php echo ucfirst($person['type']); ?></small>
                                        </div>
                                        <div>
                                            <span class="badge bg-success">Ready</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-birthday-cake fa-3x text-muted mb-3"></i>
                        <h5>No Birthdays Today</h5>
                        <p class="text-muted">No users have birthdays today. The system will check again tomorrow.</p>
                        <p class="text-muted">
                            <strong>Next automatic check:</strong><br>
                            Tomorrow at 9:00 AM (Greetings) and 9:01 AM (Offers)
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-tools"></i> Quick Actions & Testing</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <a href="dual_message_scheduler.php?force=greeting" class="btn btn-primary w-100" target="_blank">
                                    <i class="fas fa-smile"></i> Test Greetings
                                </a>
                            </div>
                            <div class="col-md-2">
                                <a href="dual_message_scheduler.php?force=offer" class="btn btn-danger w-100" target="_blank">
                                    <i class="fas fa-gift"></i> Test Offers
                                </a>
                            </div>
                            <div class="col-md-2">
                                <a href="dual_message_scheduler.php?force=both" class="btn btn-success w-100" target="_blank">
                                    <i class="fas fa-rocket"></i> Test Both
                                </a>
                            </div>
                            <div class="col-md-2">
                                <a href="../admin/employee_master.php" class="btn btn-info w-100">
                                    <i class="fas fa-users"></i> Employees
                                </a>
                            </div>
                            <div class="col-md-2">
                                <a href="../admin/customer_master.php" class="btn btn-warning w-100">
                                    <i class="fas fa-user-friends"></i> Customers
                                </a>
                            </div>
                            <div class="col-md-2">
                                <a href="logs/" class="btn btn-secondary w-100" target="_blank">
                                    <i class="fas fa-file-alt"></i> View Logs
                                </a>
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
