<?php
// test_new_invoice_api.php - Test new WhatsApp API format
include("../db/db.php");
include("whatsapp_functions.php");

// Get a sample invoice for testing
$sql = "SELECT i.invoiceid, i.custid, c.full_name, c.mobile_number, i.adddate, i.payableAmount
        FROM invoice i 
        LEFT JOIN customer_master c ON i.custid = c.id 
        WHERE c.mobile_number IS NOT NULL AND c.mobile_number != ''
        ORDER BY i.invoiceid DESC 
        LIMIT 1";
$result = $conn->query($sql);
$sampleInvoice = $result->fetch(PDO::FETCH_ASSOC);

// Handle test send
$testResult = null;
if (isset($_POST['test_send']) && $sampleInvoice) {
    $testResult = sendWhatsAppInvoiceDirectLink(
        $sampleInvoice['mobile_number'],
        $sampleInvoice['invoiceid']
    );
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test New Invoice API</title>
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
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        
        .info-box h3 {
            color: #1976D2;
            margin-bottom: 10px;
        }
        
        .info-box code {
            background: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
            color: #d63384;
        }
        
        .api-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .api-details h3 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .api-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .api-row:last-child {
            border-bottom: none;
        }
        
        .api-label {
            font-weight: 600;
            width: 150px;
            color: #495057;
        }
        
        .api-value {
            flex: 1;
            color: #212529;
            word-break: break-all;
            font-family: monospace;
            font-size: 13px;
        }
        
        .sample-invoice {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        
        .sample-invoice h3 {
            color: #856404;
            margin-bottom: 15px;
        }
        
        .invoice-detail {
            padding: 8px 0;
            display: flex;
        }
        
        .invoice-detail strong {
            width: 150px;
            color: #856404;
        }
        
        .alert {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .alert-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .alert-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .alert h3 {
            margin-bottom: 10px;
        }
        
        .result-details {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            font-family: monospace;
            font-size: 12px;
            overflow-x: auto;
        }
        
        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .action-buttons {
            margin-top: 30px;
            text-align: center;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="send_invoice_link.php" class="back-link">← Back to Send Invoice Links</a>
        
        <h1>🧪 Test New Invoice API</h1>
        <p class="subtitle">Testing the updated WhatsApp API with customer name and invoice date</p>
        
        <?php if ($testResult): ?>
            <?php if ($testResult['success']): ?>
                <div class="alert alert-success">
                    <h3>✅ Success! Message Sent</h3>
                    <p>The invoice link was sent successfully via WhatsApp!</p>
                    <div class="result-details">
                        <strong>HTTP Code:</strong> <?php echo $testResult['http_code']; ?><br>
                        <strong>Customer:</strong> <?php echo htmlspecialchars($testResult['customer_name']); ?><br>
                        <strong>Date:</strong> <?php echo htmlspecialchars($testResult['invoice_date']); ?><br>
                        <strong>Invoice URL:</strong> <?php echo htmlspecialchars($testResult['invoice_url']); ?><br>
                        <strong>API Response:</strong> <?php echo htmlspecialchars($testResult['response']); ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-error">
                    <h3>❌ Error! Message Failed</h3>
                    <p>Failed to send the invoice link.</p>
                    <div class="result-details">
                        <strong>HTTP Code:</strong> <?php echo $testResult['http_code']; ?><br>
                        <strong>Error:</strong> <?php echo htmlspecialchars($testResult['error'] ?: 'Unknown error'); ?><br>
                        <strong>Response:</strong> <?php echo htmlspecialchars($testResult['response']); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="info-box">
            <h3>📋 Invoice API Format</h3>
            <p><strong>Endpoint:</strong> <code>https://webhook.whatapi.in/webhook/68f0820a1b9845c02d3afbd7</code></p>
            <p style="margin-top: 10px;"><strong>Message Format:</strong> <code>ram,{customer_name},{invoice_link}</code></p>
            <p style="margin-top: 10px;"><strong>Template:</strong> ram</p>
            <p style="margin-top: 10px;"><strong>Example:</strong></p>
            <code style="display: block; margin-top: 5px; padding: 10px; background: white;">
                ?number=919175514916&message=ram,John Doe,https://yoursite.com/invoice_link
            </code>
        </div>
        
        <div class="api-details">
            <h3>🔧 API Configuration</h3>
            <div class="api-row">
                <div class="api-label">Endpoint:</div>
                <div class="api-value">https://webhook.whatapi.in/webhook/68f0820a1b9845c02d3afbd7</div>
            </div>
            <div class="api-row">
                <div class="api-label">Template:</div>
                <div class="api-value">ram</div>
            </div>
            <div class="api-row">
                <div class="api-label">Parameters:</div>
                <div class="api-value">
                    1. Customer Name (from database)<br>
                    2. Invoice Link (encrypted token)<br>
                    Note: Date is shown as link text by the template
                </div>
            </div>
            <div class="api-row">
                <div class="api-label">Country Code:</div>
                <div class="api-value">91 (automatically added)</div>
            </div>
        </div>
        
        <?php if ($sampleInvoice): ?>
            <div class="sample-invoice">
                <h3>📄 Sample Invoice for Testing</h3>
                <div class="invoice-detail">
                    <strong>Invoice #:</strong>
                    <span><?php echo $sampleInvoice['invoiceid']; ?></span>
                </div>
                <div class="invoice-detail">
                    <strong>Customer Name:</strong>
                    <span><?php echo htmlspecialchars($sampleInvoice['full_name']); ?></span>
                </div>
                <div class="invoice-detail">
                    <strong>Mobile:</strong>
                    <span><?php echo htmlspecialchars($sampleInvoice['mobile_number']); ?></span>
                </div>
                <div class="invoice-detail">
                    <strong>Invoice Date:</strong>
                    <span><?php echo date('d-M-Y', strtotime($sampleInvoice['adddate'])); ?></span>
                </div>
                <div class="invoice-detail">
                    <strong>Amount:</strong>
                    <span>₹<?php echo number_format($sampleInvoice['payableAmount'], 2); ?></span>
                </div>
                
                <?php
                // Generate preview of what will be sent
                $token = wf_encode_token($sampleInvoice['invoiceid']);
                $invoiceUrl = wf_base_url() . '/ITPL/public_invoice.php?t=' . urlencode($token);
                $formattedDate = date('d-M-Y', strtotime($sampleInvoice['adddate']));
                $messagePreview = 'ram,' . $sampleInvoice['full_name'] . ',' . $invoiceUrl;
                ?>
                
                <div style="margin-top: 15px; padding-top: 15px; border-top: 2px solid #ffc107;">
                    <strong style="display: block; margin-bottom: 10px;">Message Preview:</strong>
                    <div style="background: white; padding: 10px; border-radius: 5px; font-family: monospace; font-size: 11px; word-break: break-all;">
                        <?php echo htmlspecialchars($messagePreview); ?>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <form method="POST" style="display: inline;">
                    <button type="submit" name="test_send" class="btn btn-primary">
                        📱 Send Test Message to <?php echo htmlspecialchars($sampleInvoice['full_name']); ?>
                    </button>
                </form>
                <a href="send_invoice_link.php" class="btn btn-secondary">Go to Invoice Sender</a>
            </div>
        <?php else: ?>
            <div class="alert alert-error">
                <h3>⚠️ No Sample Invoice Found</h3>
                <p>No invoices with valid mobile numbers found in the database. Please create an invoice first.</p>
            </div>
        <?php endif; ?>
        
        <div style="margin-top: 40px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
            <h3 style="color: #333; margin-bottom: 15px;">✅ What's Updated:</h3>
            <ul style="color: #666; line-height: 2;">
                <li>✓ API endpoint: <code>68f0820a1b9845c02d3afbd7</code></li>
                <li>✓ Template: <code>ram</code></li>
                <li>✓ Automatically fetches customer name from database</li>
                <li>✓ Message format: <code>ram,name,link</code></li>
                <li>✓ Both functions updated: <code>sendWhatsAppInvoiceDirectLink()</code> and <code>sendWhatsAppInvoiceLink()</code></li>
            </ul>
        </div>
    </div>
</body>
</html>
