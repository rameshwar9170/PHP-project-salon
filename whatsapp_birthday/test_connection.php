<?php
echo "<h1>Database Connection Test</h1>";

// Test 1: Basic MySQL Connection
echo "<h2>Test 1: Basic MySQL Connection (Port 3307)</h2>";
try {
    $pdo = new PDO("mysql:host=localhost:3307", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Basic MySQL connection successful on port 3307<br>";
    
    // Check if MySQL is running
    $stmt = $pdo->query("SELECT VERSION() as version");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ MySQL Version: " . $result['version'] . "<br>";
    
} catch (PDOException $e) {
    echo "❌ Basic MySQL connection failed: " . $e->getMessage() . "<br>";
    echo "<strong>Solution:</strong> Make sure XAMPP MySQL is running<br>";
    exit;
}

// Test 2: Check if c3salon database exists
echo "<h2>Test 2: Database Existence Check</h2>";
try {
    $stmt = $pdo->query("SHOW DATABASES LIKE 'c3salon'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Database 'c3salon' exists<br>";
    } else {
        echo "❌ Database 'c3salon' does not exist<br>";
        echo "<strong>Creating database...</strong><br>";
        $pdo->exec("CREATE DATABASE c3salon");
        echo "✅ Database 'c3salon' created<br>";
    }
} catch (PDOException $e) {
    echo "❌ Database check failed: " . $e->getMessage() . "<br>";
}

// Test 3: Connect to c3salon database
echo "<h2>Test 3: Connect to c3salon Database</h2>";
try {
    $pdo = new PDO("mysql:host=localhost:3307;dbname=c3salon", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Connected to c3salon database<br>";
} catch (PDOException $e) {
    echo "❌ Connection to c3salon failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 4: Check tables
echo "<h2>Test 4: Table Check</h2>";
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Found " . count($tables) . " tables:<br>";
    foreach ($tables as $table) {
        echo "- $table<br>";
    }
    
    if (in_array('employee_master', $tables)) {
        echo "✅ employee_master table exists<br>";
        
        // Check employee count
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM employee_master");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✅ Found {$result['count']} employees<br>";
    } else {
        echo "❌ employee_master table missing<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Table check failed: " . $e->getMessage() . "<br>";
}

// Test 5: Test WhatsApp Birthday System Config
echo "<h2>Test 5: WhatsApp Birthday System Config</h2>";
try {
    require_once 'config.php';
    
    echo "Configuration loaded:<br>";
    echo "- Host: " . DB_HOST . "<br>";
    echo "- User: " . DB_USER . "<br>";
    echo "- Database: " . DB_NAME . "<br>";
    
    $testPdo = getDBConnection();
    if ($testPdo) {
        echo "✅ WhatsApp Birthday System connection successful<br>";
    } else {
        echo "❌ WhatsApp Birthday System connection failed<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Config test failed: " . $e->getMessage() . "<br>";
}

echo "<h2>Diagnosis Complete</h2>";
echo "<p>If all tests show ✅, your database is ready!</p>";
echo "<p>If you see ❌, please:</p>";
echo "<ul>";
echo "<li>Make sure XAMPP is running</li>";
echo "<li>Start MySQL service in XAMPP Control Panel</li>";
echo "<li>Run <a href='setup_database.php'>Database Setup</a> to create tables and sample data</li>";
echo "</ul>";
?>
