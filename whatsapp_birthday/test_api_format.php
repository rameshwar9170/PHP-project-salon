<?php
require_once 'WhatsAppService.php';

echo "<h1>WhatsApp API Format Test</h1>";

// Test the new API format
$whatsappService = new WhatsAppService();

// Sample employee data
$testEmployees = [
    [
        'employee_name' => 'rameshwar chate',
        'contact' => '919175514916'
    ],
    [
        'employee_name' => 'Demo Employee',
        'contact' => '917020181674'
    ],
    [
        'employee_name' => 'Akshay Sharma',
        'contact' => '919876543210'
    ]
];

echo "<h2>API URL Format Examples</h2>";
echo "<p><strong>Base URL:</strong> " . WHATSAPP_API_BASE_URL . "</p>";
echo "<p><strong>Message Format:</strong> " . BIRTHDAY_MESSAGE . ",{employee_name}</p>";

echo "<h3>Generated URLs for Test Employees:</h3>";

foreach ($testEmployees as $employee) {
    $message = BIRTHDAY_MESSAGE . "," . $employee['employee_name'];
    $url = WHATSAPP_API_BASE_URL . "?number=" . urlencode($employee['contact']) . "&message=" . urlencode($message);
    
    echo "<div class='card mb-3' style='border: 1px solid #ddd; padding: 15px; margin: 10px 0;'>";
    echo "<h5>Employee: " . htmlspecialchars($employee['employee_name']) . "</h5>";
    echo "<p><strong>Phone:</strong> " . htmlspecialchars($employee['contact']) . "</p>";
    echo "<p><strong>Generated URL:</strong></p>";
    echo "<code style='background: #f8f9fa; padding: 10px; display: block; word-break: break-all;'>" . htmlspecialchars($url) . "</code>";
    echo "</div>";
}

echo "<h2>Live Test</h2>";
echo "<p>Click the button below to send a test message using the new API format:</p>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_send'])) {
    $testEmployee = [
        'employee_name' => $_POST['test_name'],
        'contact' => $_POST['test_number']
    ];
    
    $result = $whatsappService->sendBirthdayMessage($testEmployee);
    
    if ($result['success']) {
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ <strong>SUCCESS!</strong> Message sent successfully<br>";
        echo "<strong>API URL used:</strong><br>";
        echo "<code>" . htmlspecialchars($result['api_url']) . "</code>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border: 1px solid #f5c6cb; border-radius: 5px; margin: 10px 0;'>";
        echo "❌ <strong>FAILED!</strong> " . htmlspecialchars($result['error']);
        echo "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>API Format Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>🧪 Test New API Format</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Employee Name</label>
                        <input type="text" name="test_name" class="form-control" value="rameshwar chate" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="test_number" class="form-control" value="919175514916" required>
                    </div>
                    
                    <button type="submit" name="test_send" class="btn btn-success">
                        📱 Send Test Message
                    </button>
                </form>
            </div>
        </div>
        
        <div class="mt-3 text-center">
            <a href="flexible_scheduler.php" class="btn btn-primary">
                🔄 Back to Scheduler
            </a>
            <a href="employee_birthday_dashboard.php" class="btn btn-info">
                👥 Employee Dashboard
            </a>
        </div>
    </div>
</body>
</html>
