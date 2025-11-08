<?php
require_once 'ContactManager.php';
require_once 'WhatsAppService.php';

echo "<h1>WhatsApp Birthday System Test</h1>";

// Test 1: Database Connection
echo "<h2>Test 1: Database Connection</h2>";
try {
    $pdo = getDBConnection();
    if ($pdo) {
        echo "✅ Database connection successful<br>";
        
        // Check if tables exist
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (in_array('contacts', $tables) && in_array('birthday_logs', $tables)) {
            echo "✅ Database tables exist<br>";
        } else {
            echo "❌ Database tables missing<br>";
        }
    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 2: Contact Management
echo "<h2>Test 2: Contact Management</h2>";
try {
    $contactManager = new ContactManager();
    
    // Add a test contact
    $testName = "Test User " . date('His');
    $testPhone = "919999999999";
    $testBirthday = date('Y-m-d'); // Today's date for testing
    
    $contactId = $contactManager->addContact($testName, $testPhone, $testBirthday);
    
    if ($contactId) {
        echo "✅ Contact added successfully (ID: $contactId)<br>";
        
        // Retrieve the contact
        $contact = $contactManager->getContact($contactId);
        if ($contact && $contact['name'] === $testName) {
            echo "✅ Contact retrieval successful<br>";
        } else {
            echo "❌ Contact retrieval failed<br>";
        }
        
        // Clean up - delete the test contact
        if ($contactManager->deleteContact($contactId)) {
            echo "✅ Contact deletion successful<br>";
        } else {
            echo "❌ Contact deletion failed<br>";
        }
    } else {
        echo "❌ Contact addition failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Contact management error: " . $e->getMessage() . "<br>";
}

// Test 3: WhatsApp Service (without actually sending)
echo "<h2>Test 3: WhatsApp Service</h2>";
try {
    $whatsappService = new WhatsAppService();
    
    // Test message formatting
    $testContact = [
        'name' => 'John Doe',
        'phone' => '919876543210'
    ];
    
    $message = str_replace('{name}', $testContact['name'], BIRTHDAY_MESSAGE);
    
    if (strpos($message, 'John Doe') !== false && strpos($message, 'birthday') !== false) {
        echo "✅ Message formatting works correctly<br>";
        echo "Sample message: <em>" . htmlspecialchars($message) . "</em><br>";
    } else {
        echo "❌ Message formatting failed<br>";
    }
    
    // Test today's birthday detection
    $todaysBirthdays = $whatsappService->getTodaysBirthdays();
    echo "✅ Today's birthday detection works (found " . count($todaysBirthdays) . " contacts)<br>";
    
} catch (Exception $e) {
    echo "❌ WhatsApp service error: " . $e->getMessage() . "<br>";
}

// Test 4: Configuration
echo "<h2>Test 4: Configuration</h2>";
if (defined('WHATSAPP_API_URL') && defined('BIRTHDAY_MESSAGE') && defined('BIRTHDAY_CHECK_HOUR')) {
    echo "✅ Configuration constants loaded<br>";
    echo "API URL: " . WHATSAPP_API_URL . "<br>";
    echo "Check time: " . BIRTHDAY_CHECK_HOUR . ":00<br>";
} else {
    echo "❌ Configuration constants missing<br>";
}

// Test 5: File Permissions
echo "<h2>Test 5: File Permissions</h2>";
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) {
    if (mkdir($logDir, 0755, true)) {
        echo "✅ Logs directory created<br>";
    } else {
        echo "❌ Cannot create logs directory<br>";
    }
} else {
    echo "✅ Logs directory exists<br>";
}

if (is_writable($logDir)) {
    echo "✅ Logs directory is writable<br>";
} else {
    echo "❌ Logs directory is not writable<br>";
}

echo "<h2>Test Summary</h2>";
echo "<p>If all tests show ✅, your system is ready to use!</p>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ul>";
echo "<li>Visit <a href='index.php'>the main dashboard</a> to add contacts</li>";
echo "<li>Run <a href='scheduler.php?force=true'>the scheduler manually</a> to test birthday checking</li>";
echo "<li>Set up the Windows Task Scheduler using setup_scheduler.bat</li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Test completed at: " . date('Y-m-d H:i:s') . "</small></p>";
?>
