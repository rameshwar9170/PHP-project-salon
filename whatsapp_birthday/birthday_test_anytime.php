<?php
require_once 'ComprehensiveBirthdayService.php';

$birthdayService = new ComprehensiveBirthdayService();

// Handle form submissions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'check_birthdays':
                $stats = $birthdayService->getBirthdayStatistics();
                if ($stats['total_unique'] > 0) {
                    $message = "आज {$stats['total_unique']} लोकांचा birthday आहे! Messages पाठवायला तयार आहे.";
                    $messageType = 'success';
                } else {
                    $message = "आज कोणाचाही birthday नाही. Messages पाठवण्याची गरज नाही.";
                    $messageType = 'info';
                }
                break;
                
            case 'send_greeting_now':
                $stats = $birthdayService->getBirthdayStatistics();
                if ($stats['total_unique'] > 0) {
                    $results = $birthdayService->processAllTodaysBirthdays();
                    $successCount = 0;
                    foreach ($results as $result) {
                        if ($result['result']['success']) $successCount++;
                    }
                    $message = "Birthday Greeting Messages पाठवले! Total: {$stats['total_unique']}, Success: $successCount";
                    $messageType = 'success';
                } else {
                    $message = "आज कोणाचाही birthday नाही!";
                    $messageType = 'warning';
                }
                break;
                
            case 'send_offer_now':
                $tomorrowsPeople = $birthdayService->getAllTomorrowsBirthdays();
                if (count($tomorrowsPeople) > 0) {
                    $results = $birthdayService->processAllTomorrowsBirthdayOffers();
                    $successCount = 0;
                    foreach ($results as $result) {
                        if ($result['result']['success']) $successCount++;
                    }
                    $message = "Birthday Offer Messages पाठवले! (उद्याच्या birthdays साठी) Total: " . count($tomorrowsPeople) . ", Success: $successCount";
                    $messageType = 'success';
                } else {
                    $message = "उद्या कोणाचाही birthday नाही!";
                    $messageType = 'warning';
                }
                break;
                
            case 'send_both_with_delay':
                $stats = $birthdayService->getBirthdayStatistics();
                if ($stats['total_unique'] > 0) {
                    // Send greetings first
                    $greetingResults = $birthdayService->processAllTodaysBirthdays();
                    
                    // Wait 1 minute (60 seconds) like automatic system
                    sleep(60);
                    
                    // Send offers
                    $offerResults = $birthdayService->processAllTodaysBirthdayOffers();
                    
                    $message = "दोन्ही messages पाठवले! Greetings: " . count($greetingResults) . ", Offers: " . count($offerResults) . " (1 मिनिट अंतराने)";
                    $messageType = 'success';
                } else {
                    $message = "आज कोणाचाही birthday नाही!";
                    $messageType = 'warning';
                }
                break;
        }
    }
}

// Get today's birthday statistics
$stats = $birthdayService->getBirthdayStatistics();

// Get tomorrow's birthday statistics
$tomorrowsEmployees = $birthdayService->getTomorrowsEmployeeBirthdays();
$tomorrowsCustomers = $birthdayService->getTomorrowsCustomerBirthdays();
$tomorrowsAppointments = $birthdayService->getTomorrowsAppointmentBirthdays();
$allTomorrows = $birthdayService->getAllTomorrowsBirthdays();

$tomorrowStats = [
    'employees' => count($tomorrowsEmployees),
    'customers' => count($tomorrowsCustomers),
    'appointment_customers' => count($tomorrowsAppointments),
    'total_unique' => count($allTomorrows),
    'details' => [
        'all_unique' => $allTomorrows
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthday Messages - कोणत्याही वेळी Test करा</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .birthday-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .test-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .info-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-4">
                    <i class="fas fa-birthday-cake text-primary"></i>
                    Birthday Messages Test
                </h1>
                <p class="text-center text-muted">
                    <strong>कोणत्याही वेळी test करा</strong> - फक्त आजच्या birthday असलेल्यांनाच message जाईल
                </p>
            </div>
        </div>

        <?php if ($message): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : ($messageType === 'warning' ? 'warning' : 'info'); ?> alert-dismissible fade show">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Current Status -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card birthday-card">
                    <div class="card-body text-center">
                        <h3><?php echo $stats['total_unique']; ?></h3>
                        <h5>आजचे Birthdays</h5>
                        <p class="mb-3"><?php echo date('d M Y'); ?></p>
                        <span class="badge bg-light text-dark">
                            Greeting Messages
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card test-card">
                    <div class="card-body text-center">
                        <h3><?php echo $tomorrowStats['total_unique']; ?></h3>
                        <h5>उद्याचे Birthdays</h5>
                        <p class="mb-3"><?php echo date('d M Y', strtotime('+1 day')); ?></p>
                        <span class="badge bg-light text-dark">
                            Offer Messages
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card info-card">
                    <div class="card-body text-center">
                        <h3><?php echo date('H:i'); ?></h3>
                        <h5>सध्याचा वेळ</h5>
                        <p class="mb-3">कोणत्याही वेळी test करा</p>
                        <span class="badge bg-light text-dark">
                            Live Status
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: white;">
                    <div class="card-body text-center">
                        <h3>9:00 AM</h3>
                        <h5>Automatic Time</h5>
                        <p class="mb-3">दररोज automatic</p>
                        <span class="badge bg-light text-dark">
                            Both Messages
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-play"></i> Test Actions - कोणत्याही वेळी करा</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <?php if ($stats['total_unique'] > 0): ?>
                                <form method="POST">
                                    <input type="hidden" name="action" value="send_greeting_now">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-smile"></i><br>
                                        Greeting Message<br>
                                        <small>आजच्या birthdays साठी</small>
                                    </button>
                                </form>
                                <?php else: ?>
                                <button class="btn btn-secondary w-100" disabled>
                                    <i class="fas fa-smile"></i><br>
                                    Greeting Message<br>
                                    <small>आज कोणाचाही birthday नाही</small>
                                </button>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <?php if ($tomorrowStats['total_unique'] > 0): ?>
                                <form method="POST">
                                    <input type="hidden" name="action" value="send_offer_now">
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="fas fa-gift"></i><br>
                                        Offer Message<br>
                                        <small>उद्याच्या birthdays साठी</small>
                                    </button>
                                </form>
                                <?php else: ?>
                                <button class="btn btn-secondary w-100" disabled>
                                    <i class="fas fa-gift"></i><br>
                                    Offer Message<br>
                                    <small>उद्या कोणाचाही birthday नाही</small>
                                </button>
                                <?php endif; ?>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <a href="birthday_greeting_scheduler.php?force=greeting" class="btn btn-info w-100" target="_blank">
                                    <i class="fas fa-external-link-alt"></i><br>
                                    Test Greeting<br>
                                    <small>आजच्या birthdays</small>
                                </a>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <a href="birthday_offer_scheduler.php?force=offer" class="btn btn-danger w-100" target="_blank">
                                    <i class="fas fa-external-link-alt"></i><br>
                                    Test Offer<br>
                                    <small>उद्याच्या birthdays</small>
                                </a>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="../admin/employee_master.php" class="btn btn-primary me-2">
                                <i class="fas fa-users"></i> Employee Master
                            </a>
                            <a href="../admin/customer_master.php" class="btn btn-success">
                                <i class="fas fa-user-friends"></i> Customer Master
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's and Tomorrow's Birthdays -->
        <div class="row">
            <?php if ($stats['total_unique'] > 0): ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5><i class="fas fa-birthday-cake"></i> आजचे Birthdays (<?php echo $stats['total_unique']; ?>)</h5>
                        <small>Greeting Messages साठी</small>
                    </div>
                    <div class="card-body">
                        <?php foreach ($stats['details']['all_unique'] as $person): ?>
                        <div class="card border-success mb-2">
                            <div class="card-body p-2">
                                <h6 class="card-title mb-1">
                                    <?php 
                                    $icon = $person['type'] === 'employee' ? '👨‍💼' : ($person['type'] === 'customer' ? '👤' : '📅');
                                    echo $icon . ' ' . htmlspecialchars($person['name']); 
                                    ?>
                                </h6>
                                <small class="text-muted">
                                    📞 <?php echo htmlspecialchars($person['phone']); ?> | 
                                    🏷️ <?php echo ucfirst($person['type']); ?>
                                </small>
                                <span class="badge bg-success float-end">Greeting Ready</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($tomorrowStats['total_unique'] > 0): ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5><i class="fas fa-gift"></i> उद्याचे Birthdays (<?php echo $tomorrowStats['total_unique']; ?>)</h5>
                        <small>Offer Messages साठी</small>
                    </div>
                    <div class="card-body">
                        <?php foreach ($tomorrowStats['details']['all_unique'] as $person): ?>
                        <div class="card border-warning mb-2">
                            <div class="card-body p-2">
                                <h6 class="card-title mb-1">
                                    <?php 
                                    $icon = $person['type'] === 'employee' ? '👨‍💼' : ($person['type'] === 'customer' ? '👤' : '📅');
                                    echo $icon . ' ' . htmlspecialchars($person['name']); 
                                    ?>
                                </h6>
                                <small class="text-muted">
                                    📞 <?php echo htmlspecialchars($person['phone']); ?> | 
                                    🏷️ <?php echo ucfirst($person['type']); ?>
                                </small>
                                <span class="badge bg-warning float-end">Offer Ready</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($stats['total_unique'] == 0 && $tomorrowStats['total_unique'] == 0): ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-birthday-cake fa-3x text-muted mb-3"></i>
                        <h5>आज आणि उद्या कोणाचाही Birthday नाही</h5>
                        <p class="text-muted">Messages पाठवण्यासाठी birthday असलेले लोक हवेत</p>
                        <a href="../admin/employee_master.php" class="btn btn-primary me-2">
                            <i class="fas fa-users"></i> Employee Master
                        </a>
                        <a href="../admin/customer_master.php" class="btn btn-success">
                            <i class="fas fa-user-friends"></i> Customer Master
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Instructions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-info-circle"></i> कसे काम करते</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>🤖 Automatic System:</h6>
                                <ul>
                                    <li><strong>9:00 AM</strong> - Offer message (उद्याच्या birthdays साठी)</li>
                                    <li><strong>9:00 AM</strong> - Greeting message (आजच्या birthdays साठी)</li>
                                    <li>Offer message <strong>1 दिवस आधी</strong> जातो</li>
                                    <li>Greeting message <strong>birthday च्या दिवशी</strong> जातो</li>
                                    <li>दररोज automatic check</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>🧪 Manual Testing:</h6>
                                <ul>
                                    <li>कोणत्याही वेळी test करता येते</li>
                                    <li>आजचे birthdays = Greeting messages</li>
                                    <li>उद्याचे birthdays = Offer messages</li>
                                    <li>Real-time status check</li>
                                    <li>Separate schedulers for each message type</li>
                                </ul>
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
