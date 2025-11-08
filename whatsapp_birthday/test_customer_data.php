<?php
require_once 'ComprehensiveBirthdayService.php';

echo "<h1>Customer Data Test - WhatsApp Birthday System</h1>";

$birthdayService = new ComprehensiveBirthdayService();

// Test database connection
echo "<h2>1. Database Connection Test</h2>";
try {
    $pdo = getDBConnection();
    if ($pdo) {
        echo "✅ Database connected successfully<br>";
    } else {
        echo "❌ Database connection failed<br>";
        exit;
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
    exit;
}

// Check if customer_master table exists
echo "<h2>2. Customer Master Table Check</h2>";
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'customer_master'");
    if ($stmt->rowCount() > 0) {
        echo "✅ customer_master table exists<br>";
        
        // Check total customers
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM customer_master");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "📊 Total customers in database: " . $result['total'] . "<br>";
        
        // Check active customers
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM customer_master WHERE status = '0'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Active customers (status = 0): " . $result['total'] . "<br>";
        
        // Check customers with mobile numbers
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM customer_master WHERE mobile_number IS NOT NULL AND mobile_number != '' AND status = '0'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "📱 Customers with mobile numbers: " . $result['total'] . "<br>";
        
        // Check customers with birthdays
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM customer_master WHERE date_of_birth IS NOT NULL AND date_of_birth != '' AND date_of_birth != '0000-00-00' AND status = '0'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "🎂 Customers with birthdays: " . $result['total'] . "<br>";
        
    } else {
        echo "❌ customer_master table does not exist<br>";
    }
} catch (Exception $e) {
    echo "❌ Table check error: " . $e->getMessage() . "<br>";
}

// Show sample customer data
echo "<h2>3. Sample Customer Data</h2>";
try {
    $stmt = $pdo->query("SELECT id, full_name, mobile_number, date_of_birth, gender, status FROM customer_master LIMIT 10");
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($customers)) {
        echo "❌ No customers found in database<br>";
        echo "<p><strong>Solution:</strong> Add customers through <a href='../admin/customer_master.php'>Admin Panel > Customer Master</a></p>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>ID</th><th>Name</th><th>Mobile</th><th>Birthday</th><th>Gender</th><th>Status</th>";
        echo "</tr>";
        
        foreach ($customers as $customer) {
            $statusText = $customer['status'] == '0' ? 'Active' : 'Inactive';
            $statusColor = $customer['status'] == '0' ? 'green' : 'red';
            
            echo "<tr>";
            echo "<td>" . $customer['id'] . "</td>";
            echo "<td>" . htmlspecialchars($customer['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($customer['mobile_number']) . "</td>";
            echo "<td>" . htmlspecialchars($customer['date_of_birth']) . "</td>";
            echo "<td>" . htmlspecialchars($customer['gender']) . "</td>";
            echo "<td style='color: $statusColor;'>" . $statusText . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Sample data error: " . $e->getMessage() . "<br>";
}

// Test today's customer birthdays
echo "<h2>4. Today's Customer Birthdays Test</h2>";
$today = date('m-d');
echo "🗓️ Today's date format for matching: $today<br>";

try {
    $todaysCustomers = $birthdayService->getTodaysCustomerBirthdays();
    
    if (empty($todaysCustomers)) {
        echo "ℹ️ No customers have birthdays today<br>";
        
        // Check if there are any customers with birthdays this month
        $thisMonth = date('m');
        $stmt = $pdo->prepare("
            SELECT id, full_name, mobile_number, date_of_birth 
            FROM customer_master 
            WHERE MONTH(date_of_birth) = ? 
            AND mobile_number IS NOT NULL 
            AND mobile_number != ''
            AND status = '0'
            LIMIT 5
        ");
        $stmt->execute([$thisMonth]);
        $monthCustomers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (!empty($monthCustomers)) {
            echo "<p><strong>Customers with birthdays this month:</strong></p>";
            echo "<ul>";
            foreach ($monthCustomers as $customer) {
                echo "<li>" . htmlspecialchars($customer['full_name']) . " - " . htmlspecialchars($customer['date_of_birth']) . " (" . htmlspecialchars($customer['mobile_number']) . ")</li>";
            }
            echo "</ul>";
        }
        
    } else {
        echo "🎉 Found " . count($todaysCustomers) . " customers with birthdays today:<br>";
        foreach ($todaysCustomers as $customer) {
            echo "- " . htmlspecialchars($customer['name']) . " (" . htmlspecialchars($customer['phone']) . ")<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Today's birthdays error: " . $e->getMessage() . "<br>";
}

// Test comprehensive birthday statistics
echo "<h2>5. Comprehensive Birthday Statistics</h2>";
try {
    $stats = $birthdayService->getBirthdayStatistics();
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
    echo "<h4>Today's Birthday Count:</h4>";
    echo "👨‍💼 Employees: " . $stats['employees'] . "<br>";
    echo "👥 Customers: " . $stats['customers'] . "<br>";
    echo "📅 Appointment Customers: " . $stats['appointment_customers'] . "<br>";
    echo "🎂 <strong>Total Unique: " . $stats['total_unique'] . "</strong><br>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "❌ Statistics error: " . $e->getMessage() . "<br>";
}

// Add test customer for today
echo "<h2>6. Add Test Customer (Optional)</h2>";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_test_customer'])) {
    $testName = $_POST['test_name'];
    $testMobile = $_POST['test_mobile'];
    $testBirthday = $_POST['test_birthday'];
    $testGender = $_POST['test_gender'];
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO customer_master (full_name, mobile_number, date_of_birth, gender, status, add_date) 
            VALUES (?, ?, ?, ?, '0', CURDATE())
        ");
        $stmt->execute([$testName, $testMobile, $testBirthday, $testGender]);
        
        echo "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px;'>";
        echo "✅ Test customer added successfully! Refresh page to see updated statistics.";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px;'>";
        echo "❌ Error adding test customer: " . $e->getMessage();
        echo "</div>";
    }
}
?>

<form method="POST" style="background: #e9ecef; padding: 15px; border-radius: 5px; margin-top: 10px;">
    <h5>Add Test Customer with Today's Birthday:</h5>
    <table>
        <tr>
            <td>Name:</td>
            <td><input type="text" name="test_name" value="Test Customer <?php echo date('His'); ?>" required></td>
        </tr>
        <tr>
            <td>Mobile:</td>
            <td><input type="text" name="test_mobile" value="91999999<?php echo rand(1000,9999); ?>" required></td>
        </tr>
        <tr>
            <td>Birthday:</td>
            <td><input type="date" name="test_birthday" value="<?php echo date('Y-m-d'); ?>" required></td>
        </tr>
        <tr>
            <td>Gender:</td>
            <td>
                <select name="test_gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button type="submit" name="add_test_customer" style="background: #28a745; color: white; padding: 8px 15px; border: none; border-radius: 3px;">
                    Add Test Customer
                </button>
            </td>
        </tr>
    </table>
</form>

<hr>
<h2>Next Steps:</h2>
<ul>
    <li><strong>If no customers found:</strong> Add customers through <a href="../admin/customer_master.php" target="_blank">Admin Panel</a></li>
    <li><strong>Test API:</strong> Use <a href="comprehensive_dashboard.php" target="_blank">Comprehensive Dashboard</a></li>
    <li><strong>Check logs:</strong> View <a href="logs/" target="_blank">Log Files</a></li>
    <li><strong>Manual test:</strong> Run <a href="comprehensive_scheduler.php?force=true" target="_blank">Full Scheduler</a></li>
</ul>
