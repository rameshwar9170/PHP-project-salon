<?php
require_once 'WhatsAppService.php';

echo "<h1>Employee WhatsApp Birthday System Test</h1>";

// Test 1: Database Connection
echo "<h2>Test 1: Database Connection to Salon Database</h2>";
try {
    $pdo = getDBConnection();
    if ($pdo) {
        echo "✅ Database connection successful to: " . DB_NAME . "<br>";
        
        // Check if employee_master table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'employee_master'");
        if ($stmt->rowCount() > 0) {
            echo "✅ employee_master table exists<br>";
            
            // Check employee count
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM employee_master WHERE date_of_birth IS NOT NULL");
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "✅ Found {$result['count']} employees with birthday information<br>";
        } else {
            echo "❌ employee_master table missing<br>";
        }
        
        // Check if birthday_logs table exists
        $stmt = $pdo->query("SHOW TABLES LIKE 'birthday_logs'");
        if ($stmt->rowCount() > 0) {
            echo "✅ birthday_logs table exists<br>";
        } else {
            echo "❌ birthday_logs table missing<br>";
        }
    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Test 2: Employee Data Retrieval
echo "<h2>Test 2: Employee Data Retrieval</h2>";
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT employee_id, employee_name, contact, date_of_birth, designation 
        FROM employee_master 
        WHERE date_of_birth IS NOT NULL 
        AND contact IS NOT NULL 
        AND contact != '' 
        LIMIT 5
    ");
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($employees)) {
        echo "✅ Employee data retrieval successful<br>";
        echo "<strong>Sample employees:</strong><br>";
        foreach ($employees as $emp) {
            echo "- {$emp['employee_name']} | {$emp['contact']} | {$emp['date_of_birth']} | {$emp['designation']}<br>";
        }
    } else {
        echo "❌ No employees found with complete birthday and contact information<br>";
        echo "<em>Make sure employees have both date_of_birth and contact fields filled</em><br>";
    }
} catch (Exception $e) {
    echo "❌ Employee data error: " . $e->getMessage() . "<br>";
}

// Test 3: Today's Birthday Detection
echo "<h2>Test 3: Today's Birthday Detection</h2>";
try {
    $whatsappService = new WhatsAppService();
    $todaysBirthdays = $whatsappService->getTodaysBirthdays();
    
    echo "✅ Today's birthday detection works<br>";
    echo "Found " . count($todaysBirthdays) . " employees with birthdays today (" . date('M d') . ")<br>";
    
    if (!empty($todaysBirthdays)) {
        echo "<strong>Today's birthday employees:</strong><br>";
        foreach ($todaysBirthdays as $emp) {
            echo "- {$emp['employee_name']} | {$emp['contact']} | {$emp['designation']}<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Birthday detection error: " . $e->getMessage() . "<br>";
}

// Test 4: Message Formatting
echo "<h2>Test 4: Message Formatting</h2>";
try {
    $testEmployee = [
        'employee_name' => 'John Doe',
        'contact' => '919876543210'
    ];
    
    $message = str_replace('{name}', $testEmployee['employee_name'], BIRTHDAY_MESSAGE);
    
    if (strpos($message, 'John Doe') !== false && strpos($message, 'birthday') !== false) {
        echo "✅ Message formatting works correctly<br>";
        echo "Sample message: <em>" . htmlspecialchars($message) . "</em><br>";
    } else {
        echo "❌ Message formatting failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Message formatting error: " . $e->getMessage() . "<br>";
}

// Test 5: Configuration Check
echo "<h2>Test 5: Configuration Check</h2>";
echo "✅ WhatsApp API URL: " . WHATSAPP_API_URL . "<br>";
echo "✅ Database: " . DB_NAME . "<br>";
echo "✅ Check time: " . BIRTHDAY_CHECK_HOUR . ":" . sprintf('%02d', BIRTHDAY_CHECK_MINUTE) . "<br>";

// Test 6: Upcoming Birthdays
echo "<h2>Test 6: Upcoming Birthdays (Next 30 Days)</h2>";
try {
    $pdo = getDBConnection();
    $stmt = $pdo->query("
        SELECT 
            employee_name, 
            contact, 
            date_of_birth,
            CASE 
                WHEN DATE_FORMAT(date_of_birth, '%m-%d') >= DATE_FORMAT(CURDATE(), '%m-%d')
                THEN DATEDIFF(
                    STR_TO_DATE(CONCAT(YEAR(CURDATE()), '-', DATE_FORMAT(date_of_birth, '%m-%d')), '%Y-%m-%d'),
                    CURDATE()
                )
                ELSE DATEDIFF(
                    STR_TO_DATE(CONCAT(YEAR(CURDATE()) + 1, '-', DATE_FORMAT(date_of_birth, '%m-%d')), '%Y-%m-%d'),
                    CURDATE()
                )
            END as days_until_birthday
        FROM employee_master 
        WHERE date_of_birth IS NOT NULL 
        AND contact IS NOT NULL 
        AND contact != ''
        HAVING days_until_birthday <= 30
        ORDER BY days_until_birthday ASC
        LIMIT 10
    ");
    $upcomingBirthdays = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✅ Found " . count($upcomingBirthdays) . " employees with birthdays in next 30 days<br>";
    
    if (!empty($upcomingBirthdays)) {
        echo "<strong>Upcoming birthdays:</strong><br>";
        foreach ($upcomingBirthdays as $emp) {
            $daysText = $emp['days_until_birthday'] == 0 ? 'Today!' : $emp['days_until_birthday'] . ' days';
            echo "- {$emp['employee_name']} | {$daysText} | " . date('M d', strtotime($emp['date_of_birth'])) . "<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Upcoming birthdays error: " . $e->getMessage() . "<br>";
}

echo "<h2>Test Summary</h2>";
echo "<p>If all tests show ✅, your employee birthday system is ready!</p>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ul>";
echo "<li>Visit <a href='employee_birthday_dashboard.php'>Employee Birthday Dashboard</a> to see all employees</li>";
echo "<li>Run <a href='scheduler.php?force=true'>the scheduler manually</a> to test birthday checking</li>";
echo "<li>Set up the Windows Task Scheduler using setup_scheduler.bat</li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Test completed at: " . date('Y-m-d H:i:s') . "</small></p>";
?>
