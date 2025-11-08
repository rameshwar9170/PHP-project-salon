<?php
// debug_invoice_link.php - Debug tokenized invoice links
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Invoice Link Debug</h1>";

// Test 1: Check if files exist
echo "<h2>1. File Check</h2>";
echo "whatsapp_functions.php exists: " . (file_exists(__DIR__ . '/admin/whatsapp_functions.php') ? "✅ Yes" : "❌ No") . "<br>";
echo "db.php exists: " . (file_exists(__DIR__ . '/db/db.php') ? "✅ Yes" : "❌ No") . "<br>";

// Test 2: Include files
echo "<h2>2. Including Files</h2>";
try {
    require_once __DIR__ . '/admin/whatsapp_functions.php';
    echo "✅ whatsapp_functions.php loaded<br>";
} catch (Exception $e) {
    echo "❌ Error loading whatsapp_functions.php: " . $e->getMessage() . "<br>";
}

try {
    require_once __DIR__ . '/db/db.php';
    echo "✅ db.php loaded<br>";
} catch (Exception $e) {
    echo "❌ Error loading db.php: " . $e->getMessage() . "<br>";
}

// Test 3: Check functions exist
echo "<h2>3. Function Check</h2>";
echo "wf_decode_token exists: " . (function_exists('wf_decode_token') ? "✅ Yes" : "❌ No") . "<br>";
echo "wf_encode_token exists: " . (function_exists('wf_encode_token') ? "✅ Yes" : "❌ No") . "<br>";
echo "wf_token_secret exists: " . (function_exists('wf_token_secret') ? "✅ Yes" : "❌ No") . "<br>";

// Test 4: Test token from URL
echo "<h2>4. Token Test</h2>";
$token = isset($_GET['t']) ? $_GET['t'] : 'OTU0LtA1cLbx7tBl';
echo "Token: <code>" . htmlspecialchars($token) . "</code><br>";

if (function_exists('wf_decode_token')) {
    $invoiceId = wf_decode_token($token);
    echo "Decoded Invoice ID: " . ($invoiceId !== null ? $invoiceId : "❌ NULL (invalid token)") . "<br>";
    
    if ($invoiceId !== null) {
        // Test 5: Check if invoice exists in database
        echo "<h2>5. Database Check</h2>";
        try {
            $sql = "SELECT * FROM invoice WHERE invoiceid = :invoiceid";
            $stmt = $conn->prepare($sql);
            $stmt->execute(['invoiceid' => $invoiceId]);
            $invoice = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($invoice) {
                echo "✅ Invoice found in database<br>";
                echo "Invoice ID: " . $invoice['invoiceid'] . "<br>";
                echo "Customer ID: " . $invoice['custid'] . "<br>";
                echo "Amount: Rs. " . $invoice['payableAmount'] . "<br>";
                echo "Date: " . $invoice['adddate'] . "<br>";
            } else {
                echo "❌ Invoice not found in database<br>";
            }
        } catch (Exception $e) {
            echo "❌ Database error: " . $e->getMessage() . "<br>";
        }
    }
} else {
    echo "❌ wf_decode_token function not available<br>";
}

// Test 6: Generate test tokens
echo "<h2>6. Generate Test Tokens</h2>";
if (function_exists('wf_encode_token')) {
    echo "Token for invoice #954: <code>" . wf_encode_token(954) . "</code><br>";
    echo "Token for invoice #955: <code>" . wf_encode_token(955) . "</code><br>";
    echo "Token for invoice #956: <code>" . wf_encode_token(956) . "</code><br>";
    
    echo "<br><strong>Test Links:</strong><br>";
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/ITPL';
    echo "<a href='{$baseUrl}/public_invoice.php?t=" . wf_encode_token(954) . "' target='_blank'>Invoice #954</a><br>";
    echo "<a href='{$baseUrl}/public_invoice.php?t=" . wf_encode_token(955) . "' target='_blank'>Invoice #955</a><br>";
    echo "<a href='{$baseUrl}/public_invoice.php?t=" . wf_encode_token(956) . "' target='_blank'>Invoice #956</a><br>";
}

// Test 7: Check recent invoices
echo "<h2>7. Recent Invoices</h2>";
try {
    $sql = "SELECT invoiceid, custid, payableAmount, adddate FROM invoice ORDER BY invoiceid DESC LIMIT 5";
    $stmt = $conn->query($sql);
    $invoices = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Invoice ID</th><th>Amount</th><th>Date</th><th>Token</th><th>Link</th></tr>";
    foreach ($invoices as $inv) {
        $token = function_exists('wf_encode_token') ? wf_encode_token($inv['invoiceid']) : 'N/A';
        $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/ITPL';
        $link = $baseUrl . '/public_invoice.php?t=' . $token;
        echo "<tr>";
        echo "<td>" . $inv['invoiceid'] . "</td>";
        echo "<td>Rs. " . $inv['payableAmount'] . "</td>";
        echo "<td>" . $inv['adddate'] . "</td>";
        echo "<td><code>" . $token . "</code></td>";
        echo "<td><a href='{$link}' target='_blank'>Open</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 8: Environment info
echo "<h2>8. Environment Info</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script Path: " . __FILE__ . "<br>";
?>
