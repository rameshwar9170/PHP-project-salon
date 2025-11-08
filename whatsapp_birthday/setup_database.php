<?php
// Database Setup Script for WhatsApp Birthday System

echo "<h1>Database Setup for WhatsApp Birthday System</h1>";

// Step 1: Create database and tables
echo "<h2>Step 1: Creating Database and Tables</h2>";

try {
    // Connect to MySQL without database (port 3307)
    $pdo = new PDO("mysql:host=localhost:3307", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS c3salon");
    echo "✅ Database 'c3salon' created/verified<br>";
    
    // Connect to the database
    $pdo->exec("USE c3salon");
    
    // Create employee_master table
    $sql = "CREATE TABLE IF NOT EXISTS employee_master (
        employee_id INT AUTO_INCREMENT PRIMARY KEY,
        employee_name VARCHAR(255) NOT NULL,
        email_id VARCHAR(255),
        contact VARCHAR(20),
        address TEXT,
        date_of_birth DATE,
        pancard_no VARCHAR(20),
        username VARCHAR(100),
        password VARCHAR(100),
        designation VARCHAR(100),
        salary_days INT,
        salary DECIMAL(10,2),
        comission_per DECIMAL(5,2),
        comission_product DECIMAL(5,2),
        add_date DATE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    echo "✅ employee_master table created/verified<br>";
    
    // Create birthday_logs table
    $sql = "CREATE TABLE IF NOT EXISTS birthday_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id INT,
        sent_date DATE,
        status VARCHAR(50),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employee_id) REFERENCES employee_master(employee_id) ON DELETE CASCADE,
        UNIQUE KEY unique_employee_date (employee_id, sent_date)
    )";
    $pdo->exec($sql);
    echo "✅ birthday_logs table created/verified<br>";
    
} catch (PDOException $e) {
    echo "❌ Database setup error: " . $e->getMessage() . "<br>";
    exit;
}

// Step 2: Check if we have employees
echo "<h2>Step 2: Checking Employee Data</h2>";

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM employee_master");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $employeeCount = $result['count'];
    
    echo "Found $employeeCount employees in the database<br>";
    
    if ($employeeCount == 0) {
        echo "<h3>Adding Sample Employees</h3>";
        
        // Add sample employees with birthdays
        $sampleEmployees = [
            [
                'name' => 'Akshay Sharma',
                'email' => 'akshay@c3salon.com',
                'contact' => '919876543210',
                'address' => 'Kolhapur, Maharashtra',
                'birthday' => '1990-10-08', // Today for testing
                'designation' => 'Manager'
            ],
            [
                'name' => 'Priya Patil',
                'email' => 'priya@c3salon.com',
                'contact' => '919876543211',
                'address' => 'Pune, Maharashtra',
                'birthday' => '1992-12-25',
                'designation' => 'Worker'
            ],
            [
                'name' => 'Rahul Desai',
                'email' => 'rahul@c3salon.com',
                'contact' => '919876543212',
                'address' => 'Mumbai, Maharashtra',
                'birthday' => '1988-01-15',
                'designation' => 'Accountant'
            ],
            [
                'name' => 'Sneha Kulkarni',
                'email' => 'sneha@c3salon.com',
                'contact' => '919876543213',
                'address' => 'Nashik, Maharashtra',
                'birthday' => '1995-03-20',
                'designation' => 'Worker'
            ]
        ];
        
        $stmt = $pdo->prepare("
            INSERT INTO employee_master 
            (employee_name, email_id, contact, address, date_of_birth, designation, add_date) 
            VALUES (?, ?, ?, ?, ?, ?, CURDATE())
        ");
        
        foreach ($sampleEmployees as $emp) {
            $stmt->execute([
                $emp['name'],
                $emp['email'],
                $emp['contact'],
                $emp['address'],
                $emp['birthday'],
                $emp['designation']
            ]);
            echo "✅ Added employee: {$emp['name']} (Birthday: {$emp['birthday']})<br>";
        }
        
        echo "<br><strong>Sample employees added successfully!</strong><br>";
    } else {
        echo "✅ Employee data already exists<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Employee data error: " . $e->getMessage() . "<br>";
}

// Step 3: Test the connection
echo "<h2>Step 3: Testing WhatsApp Birthday System Connection</h2>";

try {
    // Include the config to test
    require_once 'config.php';
    
    $testPdo = getDBConnection();
    if ($testPdo) {
        echo "✅ WhatsApp Birthday System connection successful<br>";
        
        // Test today's birthdays
        $stmt = $testPdo->query("
            SELECT employee_name, contact, date_of_birth 
            FROM employee_master 
            WHERE DATE_FORMAT(date_of_birth, '%m-%d') = DATE_FORMAT(CURDATE(), '%m-%d')
            AND contact IS NOT NULL 
            AND contact != ''
        ");
        $todaysBirthdays = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "✅ Found " . count($todaysBirthdays) . " employees with birthdays today<br>";
        
        if (!empty($todaysBirthdays)) {
            echo "<strong>Today's birthday employees:</strong><br>";
            foreach ($todaysBirthdays as $emp) {
                echo "- {$emp['employee_name']} ({$emp['contact']})<br>";
            }
        }
        
    } else {
        echo "❌ WhatsApp Birthday System connection failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Connection test error: " . $e->getMessage() . "<br>";
}

echo "<h2>Setup Complete!</h2>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li><a href='test_employee_system.php'>Run System Test</a></li>";
echo "<li><a href='employee_birthday_dashboard.php'>Open Employee Dashboard</a></li>";
echo "<li><a href='scheduler.php?force=true'>Test Birthday Scheduler</a></li>";
echo "</ul>";

echo "<hr>";
echo "<p><small>Setup completed at: " . date('Y-m-d H:i:s') . "</small></p>";
?>
