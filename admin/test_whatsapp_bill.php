<?php
// Test WhatsApp PDF Bill Sending
include("../db/db.php");
include("whatsapp_functions.php");

// Test configuration
$test_mobile = "8421980796"; // Your test mobile number
$test_name = "Test Customer";
$test_invoice_id = "123"; // Test invoice ID

echo "<h2>WhatsApp PDF Bill Test</h2>";
echo "<hr>";

// Test 1: Send PDF Bill (URL Method)
echo "<h3>Test 1: Sending PDF Bill (URL Method)</h3>";
echo "<p><strong>Mobile:</strong> $test_mobile</p>";
echo "<p><strong>Customer Name:</strong> $test_name</p>";
echo "<p><strong>Invoice ID:</strong> $test_invoice_id</p>";

$result = sendPDFBill($test_mobile, $test_name, $test_invoice_id);

echo "<h4>API Response:</h4>";
echo "<pre>";
echo "Success: " . ($result['success'] ? 'YES' : 'NO') . "\n";
echo "HTTP Code: " . $result['http_code'] . "\n";
echo "URL Called: " . $result['url'] . "\n";
echo "PDF URL Sent: " . $result['pdf_url'] . "\n";
echo "Error: " . ($result['error'] ? $result['error'] : 'None') . "\n";
echo "Response: " . $result['response'] . "\n";
echo "</pre>";

echo "<h4>PDF URL Test:</h4>";
echo "<p>The system is sending this PDF URL to WhatsApp API:</p>";
echo "<p><a href='" . $result['pdf_url'] . "' target='_blank'>" . $result['pdf_url'] . "</a></p>";
echo "<p><em>Click the link above to verify the PDF generates correctly</em></p>";

echo "<hr>";

// Test 2: Send PDF Bill (File Upload Method)
echo "<h3>Test 2: Sending PDF Bill (File Upload Method)</h3>";
$fileResult = sendPDFBillWithFile($test_mobile, $test_name, $test_invoice_id);

echo "<h4>File Upload Response:</h4>";
echo "<pre>";
echo "Success: " . ($fileResult['success'] ? 'YES' : 'NO') . "\n";
echo "HTTP Code: " . $fileResult['http_code'] . "\n";
echo "Method: " . $fileResult['method'] . "\n";
echo "File Path: " . (isset($fileResult['file_path']) ? $fileResult['file_path'] : 'N/A') . "\n";
echo "Error: " . ($fileResult['error'] ? $fileResult['error'] : 'None') . "\n";
echo "Response: " . $fileResult['response'] . "\n";
echo "</pre>";

if (isset($fileResult['file_path']) && file_exists($fileResult['file_path'])) {
    $fileUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/ITPL/admin/invoices/invoice_' . $test_invoice_id . '.html';
    echo "<p><a href='$fileUrl' target='_blank'>View Generated Invoice File</a></p>";
}

// Handle send link-only request
if (isset($_GET['send_link'])) {
    $invoice_id = $_GET['send_link'];
    // Get customer details
    $sql = "SELECT i.invoiceid, c.full_name, c.mobile_number 
            FROM invoice i 
            LEFT JOIN customer_master c ON i.custid = c.id 
            WHERE i.invoiceid = $invoice_id";
    $result = $conn->query($sql);
    $invoice_data = $result->fetch(PDO::FETCH_ASSOC);

    echo "<hr>";
    echo "<h3>Sending Link Only for Invoice #$invoice_id</h3>";
    if ($invoice_data) {
        $linkResult = sendWhatsAppInvoiceDirectLink($invoice_data['mobile_number'], $invoice_id);
        if ($linkResult['success']) {
            echo "<p style='color: green;'>✓ Link sent successfully!</p>";
        } else {
            echo "<p style='color: red;'>✗ Failed to send link</p>";
        }
        echo "<pre>";
        echo "HTTP Code: " . $linkResult['http_code'] . "\n";
        echo "Requested URL: " . htmlspecialchars($linkResult['url']) . "\n";
        echo "Invoice URL: " . htmlspecialchars($linkResult['invoice_url']) . "\n";
        echo "Error: " . ($linkResult['error'] ? $linkResult['error'] : 'None') . "\n";
        echo "Response: " . $linkResult['response'] . "\n";
        echo "</pre>";
        echo "<p><em>Note: If this link uses localhost, recipients outside this computer cannot open it. Use LAN IP or a public URL.</em></p>";
    } else {
        echo "<p style='color: red;'>Invoice not found.</p>";
    }
}

echo "<hr>";

// Test 3: Send PDF Bill (Document Method)
echo "<h3>Test 3: Sending PDF Bill (Document Method)</h3>";
$docResult = sendPDFBillAsDocument($test_mobile, $test_name, $test_invoice_id);

echo "<h4>Document Method Response:</h4>";
echo "<pre>";
echo "Success: " . ($docResult['success'] ? 'YES' : 'NO') . "\n";
echo "HTTP Code: " . $docResult['http_code'] . "\n";
echo "Method: " . $docResult['method'] . "\n";
echo "File URL: " . (isset($docResult['file_url']) ? $docResult['file_url'] : 'N/A') . "\n";
echo "Error: " . ($docResult['error'] ? $docResult['error'] : 'None') . "\n";
echo "Response: " . $docResult['response'] . "\n";
echo "</pre>";

echo "<hr>";

// Test 4: Show API URL format
echo "<h3>Test 4: API URL Format</h3>";
echo "<p>The WhatsApp API is being called with the following format:</p>";
echo "<code>" . htmlspecialchars($result['url']) . "</code>";

echo "<hr>";

// Test 3: Check if generate_invoice_pdf.php exists
echo "<h3>Test 3: PDF Generator Check</h3>";
$pdf_file = "generate_invoice_pdf.php";
if (file_exists($pdf_file)) {
    echo "<p style='color: green;'>✓ PDF generator file exists: $pdf_file</p>";
    echo "<p><a href='$pdf_file?orderid=1' target='_blank'>Test PDF Generator (Invoice ID: 1)</a></p>";
} else {
    echo "<p style='color: red;'>✗ PDF generator file NOT found: $pdf_file</p>";
}

echo "<hr>";

// Test 4: Database connection check
echo "<h3>Test 4: Database Connection</h3>";
try {
    $sql = "SELECT COUNT(*) as count FROM invoice";
    $result = $conn->query($sql);
    $row = $result->fetch(PDO::FETCH_ASSOC);
    echo "<p style='color: green;'>✓ Database connected successfully</p>";
    echo "<p>Total invoices in database: " . $row['count'] . "</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database connection error: " . $e->getMessage() . "</p>";
}

echo "<hr>";

// Test 5: Show recent invoices
echo "<h3>Test 5: Recent Invoices</h3>";
try {
    $sql = "SELECT i.invoiceid, i.custid, c.full_name, c.mobile_number, i.payableAmount, i.adddate 
            FROM invoice i 
            LEFT JOIN customer_master c ON i.custid = c.id 
            ORDER BY i.invoiceid DESC 
            LIMIT 5";
    $result = $conn->query($sql);
    
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr>
            <th>Invoice ID</th>
            <th>Customer Name</th>
            <th>Mobile</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>";
    
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['invoiceid'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td>" . $row['mobile_number'] . "</td>";
        echo "<td>Rs. " . $row['payableAmount'] . "</td>";
        echo "<td>" . $row['adddate'] . "</td>";
        echo "<td>
                <a href='generate_invoice_pdf.php?orderid=" . $row['invoiceid'] . "' target='_blank'>View PDF</a> | 
                <a href='?send_test=" . $row['invoiceid'] . "'>Send WhatsApp (Template)</a> | 
                <a href='?send_link=" . $row['invoiceid'] . "'>Send Link Only</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

// Handle send test request
if (isset($_GET['send_test'])) {
    $invoice_id = $_GET['send_test'];
    
    // Get customer details
    $sql = "SELECT i.invoiceid, c.full_name, c.mobile_number 
            FROM invoice i 
            LEFT JOIN customer_master c ON i.custid = c.id 
            WHERE i.invoiceid = $invoice_id";
    $result = $conn->query($sql);
    $invoice_data = $result->fetch(PDO::FETCH_ASSOC);
    
    if ($invoice_data) {
        echo "<hr>";
        echo "<h3>Sending WhatsApp Bill for Invoice #$invoice_id</h3>";
        $whatsapp_result = sendPDFBill($invoice_data['mobile_number'], $invoice_data['full_name'], $invoice_id);
        
        if ($whatsapp_result['success']) {
            echo "<p style='color: green;'>✓ WhatsApp bill sent successfully!</p>";
        } else {
            echo "<p style='color: red;'>✗ Failed to send WhatsApp bill</p>";
            echo "<p>Error: " . $whatsapp_result['error'] . "</p>";
        }
        echo "<p>URL: " . htmlspecialchars($whatsapp_result['url']) . "</p>";
    }
}

echo "<hr>";

// Test different URL formats
echo "<h3>Test Different API Formats</h3>";
echo "<p>If the main format doesn't work, try these alternatives:</p>";

$formats = [
    1 => "pdf_url parameter",
    2 => "PDF URL in message", 
    3 => "file parameter",
    4 => "attachment parameter"
];

echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Format</th><th>Description</th><th>Test</th></tr>";

foreach($formats as $formatNum => $description) {
    echo "<tr>";
    echo "<td>Format $formatNum</td>";
    echo "<td>$description</td>";
    echo "<td><a href='?test_format=$formatNum'>Test This Format</a></td>";
    echo "</tr>";
}
echo "</table>";

if (isset($_GET['test_format'])) {
    $format = $_GET['test_format'];
    echo "<h4>Testing Format $format: " . $formats[$format] . "</h4>";
    
    $altResult = sendPDFBillAlternative($test_mobile, $test_name, $test_invoice_id, $format);
    
    echo "<pre>";
    echo "Format Used: " . $altResult['format_used'] . "\n";
    echo "Success: " . ($altResult['success'] ? 'YES' : 'NO') . "\n";
    echo "HTTP Code: " . $altResult['http_code'] . "\n";
    echo "URL Called: " . $altResult['url'] . "\n";
    echo "PDF URL: " . $altResult['pdf_url'] . "\n";
    echo "Error: " . ($altResult['error'] ? $altResult['error'] : 'None') . "\n";
    echo "Response: " . $altResult['response'] . "\n";
    echo "</pre>";
}

echo "<hr>";
echo "<h3>Important Notes:</h3>";
echo "<ul>";
echo "<li>The WhatsApp API endpoint is: <code>https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf</code></li>";
echo "<li>The system now sends the <strong>actual PDF URL</strong> to the API provider</li>";
echo "<li>Your API provider needs to fetch the PDF from the URL and attach it to WhatsApp</li>";
echo "<li>The PDF URL format is: <code>http://yoursite.com/ITPL/admin/generate_invoice_pdf.php?orderid={invoice_id}</code></li>";
echo "<li>If the API returns success but no PDF is attached, try different formats above</li>";
echo "<li>Contact your API provider and show them the PDF URL being sent</li>";
echo "</ul>";
?>
