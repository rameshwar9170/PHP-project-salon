<?php
// test_invoice_pdf.php - Test invoice PDF generation
require_once("../db/db.php");
require_once("pdf_generator.php");
require_once("whatsapp_functions.php");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Test Invoice PDF Generation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        .section {
            margin: 30px 0;
            padding: 20px;
            background: #f9f9f9;
            border-left: 4px solid #667eea;
        }
        .section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 5px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #5568d3;
        }
        .btn-success {
            background: #28a745;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-info {
            background: #17a2b8;
        }
        .btn-info:hover {
            background: #138496;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        .status {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        .status-success {
            background: #d4edda;
            color: #155724;
        }
        .status-error {
            background: #f8d7da;
            color: #721c24;
        }
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .code {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 3px;
            font-family: monospace;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📄 Invoice PDF Generation Test</h1>
        
        <div class="info-box">
            <strong>ℹ️ Information:</strong><br>
            This page tests the new invoice PDF generation system that creates clean, professional invoices matching your desired format.
        </div>
        
        <?php
        // Get recent invoices for testing
        $sql = "SELECT i.invoiceid, i.adddate, i.payableAmount, c.full_name, c.mobile_number 
                FROM invoice i 
                LEFT JOIN customer_master c ON i.custid = c.id 
                ORDER BY i.invoiceid DESC 
                LIMIT 10";
        $STH = $conn->query($sql);
        $STH->setFetchMode(PDO::FETCH_ASSOC);
        $invoices = $STH->fetchAll();
        ?>
        
        <div class="section">
            <h2>📋 Recent Invoices</h2>
            <table>
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Customer</th>
                        <th>Mobile</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo $invoice['invoiceid']; ?></td>
                        <td><?php echo htmlspecialchars($invoice['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['mobile_number']); ?></td>
                        <td>₹<?php echo number_format($invoice['payableAmount'], 2); ?></td>
                        <td><?php echo date('d M Y', strtotime($invoice['adddate'])); ?></td>
                        <td>
                            <a href="?generate=<?php echo $invoice['invoiceid']; ?>" class="btn">Generate PDF</a>
                            <a href="generate_invoice_pdf.php?orderid=<?php echo $invoice['invoiceid']; ?>" target="_blank" class="btn btn-info">View HTML</a>
                            <?php if (file_exists(__DIR__ . '/invoices/invoice_' . $invoice['invoiceid'] . '.html')): ?>
                                <a href="invoices/invoice_<?php echo $invoice['invoiceid']; ?>.html" target="_blank" class="btn btn-success">View Generated</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php
        // Handle PDF generation test
        if (isset($_GET['generate'])) {
            $invoiceId = (int)$_GET['generate'];
            echo '<div class="section">';
            echo '<h2>🔄 Generating Invoice #' . $invoiceId . '</h2>';
            
            try {
                $filePath = createInvoicePDFFile($invoiceId);
                
                if ($filePath && file_exists($filePath)) {
                    $fileSize = filesize($filePath);
                    $fileType = pathinfo($filePath, PATHINFO_EXTENSION);
                    
                    echo '<div class="status status-success">✅ Invoice generated successfully!</div>';
                    echo '<div class="code">';
                    echo '<strong>File Path:</strong> ' . $filePath . '<br>';
                    echo '<strong>File Size:</strong> ' . number_format($fileSize / 1024, 2) . ' KB<br>';
                    echo '<strong>File Type:</strong> ' . strtoupper($fileType) . '<br>';
                    echo '</div>';
                    
                    echo '<a href="' . str_replace(__DIR__ . '/', '', $filePath) . '" target="_blank" class="btn btn-success">📄 View Generated Invoice</a>';
                    echo '<a href="?test_whatsapp=' . $invoiceId . '" class="btn btn-info">📱 Test WhatsApp Send</a>';
                } else {
                    echo '<div class="status status-error">❌ Failed to generate invoice</div>';
                }
            } catch (Exception $e) {
                echo '<div class="status status-error">❌ Error: ' . $e->getMessage() . '</div>';
            }
            
            echo '</div>';
        }
        
        // Handle WhatsApp test
        if (isset($_GET['test_whatsapp'])) {
            $invoiceId = (int)$_GET['test_whatsapp'];
            
            // Get customer details
            $sql = "SELECT c.mobile_number, c.full_name 
                    FROM invoice i 
                    LEFT JOIN customer_master c ON i.custid = c.id 
                    WHERE i.invoiceid = " . $invoiceId;
            $STH = $conn->query($sql);
            $STH->setFetchMode(PDO::FETCH_ASSOC);
            $customer = $STH->fetch();
            
            echo '<div class="section">';
            echo '<h2>📱 WhatsApp Send Test - Invoice #' . $invoiceId . '</h2>';
            
            if ($customer && $customer['mobile_number']) {
                echo '<div class="info-box">';
                echo '<strong>Customer:</strong> ' . htmlspecialchars($customer['full_name']) . '<br>';
                echo '<strong>Mobile:</strong> ' . htmlspecialchars($customer['mobile_number']) . '<br>';
                echo '</div>';
                
                // Test sending
                $result = sendPDFBillWithFile($customer['mobile_number'], $customer['full_name'], $invoiceId);
                
                if ($result['success']) {
                    echo '<div class="status status-success">✅ WhatsApp message sent successfully!</div>';
                } else {
                    echo '<div class="status status-error">❌ Failed to send WhatsApp message</div>';
                }
                
                echo '<div class="code">';
                echo '<strong>HTTP Code:</strong> ' . $result['http_code'] . '<br>';
                echo '<strong>Method:</strong> ' . ($result['method'] ?? 'file_upload') . '<br>';
                echo '<strong>File Path:</strong> ' . ($result['file_path'] ?? 'N/A') . '<br>';
                if ($result['error']) {
                    echo '<strong>Error:</strong> ' . $result['error'] . '<br>';
                }
                echo '</div>';
            } else {
                echo '<div class="status status-error">❌ Customer mobile number not found</div>';
            }
            
            echo '</div>';
        }
        ?>
        
        <div class="section">
            <h2>📁 Generated Files</h2>
            <?php
            $invoiceDir = __DIR__ . '/invoices/';
            if (is_dir($invoiceDir)) {
                $files = array_diff(scandir($invoiceDir), array('.', '..'));
                if (count($files) > 0) {
                    echo '<table>';
                    echo '<thead><tr><th>Filename</th><th>Size</th><th>Modified</th><th>Action</th></tr></thead>';
                    echo '<tbody>';
                    foreach ($files as $file) {
                        $filePath = $invoiceDir . $file;
                        $fileSize = filesize($filePath);
                        $fileTime = filemtime($filePath);
                        echo '<tr>';
                        echo '<td>' . $file . '</td>';
                        echo '<td>' . number_format($fileSize / 1024, 2) . ' KB</td>';
                        echo '<td>' . date('d M Y H:i', $fileTime) . '</td>';
                        echo '<td><a href="invoices/' . $file . '" target="_blank" class="btn">View</a></td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table>';
                } else {
                    echo '<p>No files generated yet. Click "Generate PDF" button above to create one.</p>';
                }
            } else {
                echo '<p>Invoices directory not found. It will be created automatically when you generate your first invoice.</p>';
            }
            ?>
        </div>
        
        <div class="section">
            <h2>🔧 System Information</h2>
            <div class="code">
                <strong>Invoice Directory:</strong> <?php echo __DIR__ . '/invoices/'; ?><br>
                <strong>Directory Exists:</strong> <?php echo is_dir(__DIR__ . '/invoices/') ? 'Yes ✅' : 'No ❌'; ?><br>
                <strong>Directory Writable:</strong> <?php echo is_writable(__DIR__ . '/invoices/') ? 'Yes ✅' : 'No ❌'; ?><br>
                <strong>PHP Version:</strong> <?php echo phpversion(); ?><br>
                <strong>wkhtmltopdf:</strong> <?php echo file_exists('C:\\Program Files\\wkhtmltopdf\\bin\\wkhtmltopdf.exe') ? 'Installed ✅' : 'Not Installed ⚠️'; ?><br>
            </div>
            
            <?php if (!file_exists('C:\\Program Files\\wkhtmltopdf\\bin\\wkhtmltopdf.exe')): ?>
            <div class="info-box">
                <strong>ℹ️ Note:</strong> wkhtmltopdf is not installed. The system will generate HTML files instead of PDF files. 
                HTML files work perfectly for WhatsApp and can be printed to PDF by customers.
                <br><br>
                To generate actual PDF files, install wkhtmltopdf from: <a href="https://wkhtmltopdf.org/downloads.html" target="_blank">https://wkhtmltopdf.org/downloads.html</a>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="section">
            <h2>📖 Documentation</h2>
            <p>For complete setup instructions and troubleshooting, see:</p>
            <a href="INVOICE_PDF_SETUP.md" target="_blank" class="btn">📄 View Setup Guide</a>
        </div>
    </div>
</body>
</html>
