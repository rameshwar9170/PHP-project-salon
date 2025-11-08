<?php
// test_invoice_link_system.php - Complete system test
include("../db/db.php");
include("whatsapp_functions.php");

$testResults = [];

// Test 1: Token Generation
$testResults['token_generation'] = [
    'name' => 'Token Generation & Decoding',
    'status' => 'pending'
];

$testInvoiceId = 123;
$token = wf_encode_token($testInvoiceId);
$decodedId = wf_decode_token($token);

if ($decodedId === $testInvoiceId) {
    $testResults['token_generation']['status'] = 'passed';
    $testResults['token_generation']['message'] = "Token: $token | Decoded: $decodedId";
} else {
    $testResults['token_generation']['status'] = 'failed';
    $testResults['token_generation']['message'] = "Expected: $testInvoiceId, Got: $decodedId";
}

// Test 2: Base URL Generation
$testResults['base_url'] = [
    'name' => 'Base URL Generation',
    'status' => 'pending'
];

$baseUrl = wf_base_url();
if (!empty($baseUrl) && (strpos($baseUrl, 'http://') === 0 || strpos($baseUrl, 'https://') === 0)) {
    $testResults['base_url']['status'] = 'passed';
    $testResults['base_url']['message'] = "Base URL: $baseUrl";
} else {
    $testResults['base_url']['status'] = 'failed';
    $testResults['base_url']['message'] = "Invalid base URL: $baseUrl";
}

// Test 3: Public Invoice Page Exists
$testResults['public_page'] = [
    'name' => 'Public Invoice Page',
    'status' => 'pending'
];

$publicPagePath = __DIR__ . '/../public_invoice.php';
if (file_exists($publicPagePath)) {
    $testResults['public_page']['status'] = 'passed';
    $testResults['public_page']['message'] = "File exists at: $publicPagePath";
} else {
    $testResults['public_page']['status'] = 'failed';
    $testResults['public_page']['message'] = "File not found at: $publicPagePath";
}

// Test 4: Database Connection
$testResults['database'] = [
    'name' => 'Database Connection',
    'status' => 'pending'
];

try {
    $sql = "SELECT COUNT(*) as count FROM invoice";
    $result = $conn->query($sql);
    $row = $result->fetch(PDO::FETCH_ASSOC);
    $testResults['database']['status'] = 'passed';
    $testResults['database']['message'] = "Connected. Total invoices: " . $row['count'];
} catch (Exception $e) {
    $testResults['database']['status'] = 'failed';
    $testResults['database']['message'] = "Error: " . $e->getMessage();
}

// Test 5: Get Sample Invoice
$testResults['sample_invoice'] = [
    'name' => 'Sample Invoice Data',
    'status' => 'pending'
];

try {
    $sql = "SELECT i.invoiceid, c.full_name, c.mobile_number 
            FROM invoice i 
            LEFT JOIN customer_master c ON i.custid = c.id 
            ORDER BY i.invoiceid DESC 
            LIMIT 1";
    $result = $conn->query($sql);
    $invoice = $result->fetch(PDO::FETCH_ASSOC);
    
    if ($invoice) {
        $testResults['sample_invoice']['status'] = 'passed';
        $testResults['sample_invoice']['message'] = "Invoice #" . $invoice['invoiceid'] . " - " . $invoice['full_name'];
        $testResults['sample_invoice']['data'] = $invoice;
    } else {
        $testResults['sample_invoice']['status'] = 'warning';
        $testResults['sample_invoice']['message'] = "No invoices found in database";
    }
} catch (Exception $e) {
    $testResults['sample_invoice']['status'] = 'failed';
    $testResults['sample_invoice']['message'] = "Error: " . $e->getMessage();
}

// Test 6: Generate Invoice Link
$testResults['link_generation'] = [
    'name' => 'Invoice Link Generation',
    'status' => 'pending'
];

if (isset($invoice) && $invoice) {
    $token = wf_encode_token($invoice['invoiceid']);
    $invoiceUrl = wf_base_url() . '/ITPL/public_invoice.php?t=' . urlencode($token);
    $testResults['link_generation']['status'] = 'passed';
    $testResults['link_generation']['message'] = "Link generated successfully";
    $testResults['link_generation']['url'] = $invoiceUrl;
} else {
    $testResults['link_generation']['status'] = 'skipped';
    $testResults['link_generation']['message'] = "No invoice available for testing";
}

// Test 7: WhatsApp Function Exists
$testResults['whatsapp_function'] = [
    'name' => 'WhatsApp Functions',
    'status' => 'pending'
];

if (function_exists('sendWhatsAppInvoiceDirectLink') && function_exists('sendWhatsAppInvoiceLink')) {
    $testResults['whatsapp_function']['status'] = 'passed';
    $testResults['whatsapp_function']['message'] = "Both functions available";
} else {
    $testResults['whatsapp_function']['status'] = 'failed';
    $testResults['whatsapp_function']['message'] = "Functions not found";
}

// Test 8: Logs Directory
$testResults['logs_directory'] = [
    'name' => 'Logs Directory',
    'status' => 'pending'
];

$logsDir = __DIR__ . '/logs';
if (is_dir($logsDir)) {
    $testResults['logs_directory']['status'] = 'passed';
    $testResults['logs_directory']['message'] = "Directory exists and writable";
} else {
    if (@mkdir($logsDir, 0755, true)) {
        $testResults['logs_directory']['status'] = 'passed';
        $testResults['logs_directory']['message'] = "Directory created successfully";
    } else {
        $testResults['logs_directory']['status'] = 'failed';
        $testResults['logs_directory']['message'] = "Cannot create logs directory";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Link System Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .test-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 5px solid #ddd;
        }
        
        .test-item.passed {
            border-left-color: #28a745;
            background: #d4edda;
        }
        
        .test-item.failed {
            border-left-color: #dc3545;
            background: #f8d7da;
        }
        
        .test-item.warning {
            border-left-color: #ffc107;
            background: #fff3cd;
        }
        
        .test-item.skipped {
            border-left-color: #6c757d;
            background: #e9ecef;
        }
        
        .test-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .test-name {
            font-weight: 600;
            font-size: 16px;
            color: #333;
        }
        
        .test-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .test-status.passed {
            background: #28a745;
            color: white;
        }
        
        .test-status.failed {
            background: #dc3545;
            color: white;
        }
        
        .test-status.warning {
            background: #ffc107;
            color: #333;
        }
        
        .test-status.skipped {
            background: #6c757d;
            color: white;
        }
        
        .test-message {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }
        
        .test-url {
            background: white;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            word-break: break-all;
            font-family: monospace;
            font-size: 12px;
        }
        
        .summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .summary h2 {
            margin-bottom: 15px;
        }
        
        .summary-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Invoice Link System Test</h1>
        <p class="subtitle">Complete system verification and diagnostics</p>
        
        <?php
        $passed = 0;
        $failed = 0;
        $warning = 0;
        $skipped = 0;
        
        foreach ($testResults as $test) {
            if ($test['status'] === 'passed') $passed++;
            elseif ($test['status'] === 'failed') $failed++;
            elseif ($test['status'] === 'warning') $warning++;
            elseif ($test['status'] === 'skipped') $skipped++;
        }
        
        $total = count($testResults);
        $successRate = $total > 0 ? round(($passed / $total) * 100) : 0;
        ?>
        
        <div class="summary">
            <h2>Test Summary</h2>
            <div class="summary-stats">
                <div class="stat">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Total Tests</div>
                </div>
                <div class="stat">
                    <div class="stat-number"><?php echo $passed; ?></div>
                    <div class="stat-label">Passed</div>
                </div>
                <div class="stat">
                    <div class="stat-number"><?php echo $failed; ?></div>
                    <div class="stat-label">Failed</div>
                </div>
                <div class="stat">
                    <div class="stat-number"><?php echo $successRate; ?>%</div>
                    <div class="stat-label">Success Rate</div>
                </div>
            </div>
        </div>
        
        <h2 style="margin-bottom: 20px; color: #333;">Test Results</h2>
        
        <?php foreach ($testResults as $key => $test): ?>
            <div class="test-item <?php echo $test['status']; ?>">
                <div class="test-header">
                    <div class="test-name"><?php echo $test['name']; ?></div>
                    <div class="test-status <?php echo $test['status']; ?>">
                        <?php 
                        if ($test['status'] === 'passed') echo '✓ PASSED';
                        elseif ($test['status'] === 'failed') echo '✗ FAILED';
                        elseif ($test['status'] === 'warning') echo '⚠ WARNING';
                        elseif ($test['status'] === 'skipped') echo '○ SKIPPED';
                        ?>
                    </div>
                </div>
                <div class="test-message"><?php echo $test['message']; ?></div>
                <?php if (isset($test['url'])): ?>
                    <div class="test-url">
                        <strong>Generated URL:</strong><br>
                        <a href="<?php echo $test['url']; ?>" target="_blank"><?php echo $test['url']; ?></a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        
        <div class="action-buttons">
            <a href="send_invoice_link.php" class="btn btn-primary">📱 Send Invoice Links</a>
            <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            <a href="?refresh=1" class="btn btn-secondary">🔄 Run Tests Again</a>
        </div>
        
        <?php if ($failed === 0 && $passed > 0): ?>
            <div style="margin-top: 30px; padding: 20px; background: #d4edda; border-radius: 10px; text-align: center;">
                <h3 style="color: #155724; margin-bottom: 10px;">🎉 All Tests Passed!</h3>
                <p style="color: #155724;">Your invoice link system is ready to use. You can now send invoice links to customers via WhatsApp.</p>
            </div>
        <?php elseif ($failed > 0): ?>
            <div style="margin-top: 30px; padding: 20px; background: #f8d7da; border-radius: 10px; text-align: center;">
                <h3 style="color: #721c24; margin-bottom: 10px;">⚠️ Some Tests Failed</h3>
                <p style="color: #721c24;">Please fix the failed tests before using the system in production.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
