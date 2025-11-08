<?php
// send_invoice_link.php - Send invoice link via WhatsApp
include("../db/db.php");
include("whatsapp_functions.php");

// Handle send request
$sendResult = null;
if (isset($_POST['send_invoice'])) {
    $invoiceId = $_POST['invoice_id'];
    $mobile = $_POST['mobile'];
    $customerName = $_POST['customer_name'];
    
    // Send WhatsApp invoice link
    $sendResult = sendWhatsAppInvoiceDirectLink($mobile, $invoiceId);
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Invoice Link - WhatsApp</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 30px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        tbody tr:hover {
            background: #f8f9fa;
        }
        
        .btn {
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            font-size: 14px;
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
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .modal-header {
            margin-bottom: 20px;
        }
        
        .modal-header h2 {
            color: #333;
            font-size: 22px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group input:disabled {
            background: #f5f5f5;
            cursor: not-allowed;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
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
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .info-box h3 {
            color: #1976D2;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .info-box ul {
            margin-left: 20px;
            color: #333;
        }
        
        .info-box li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        
        <h1>📱 Send Invoice Link via WhatsApp</h1>
        <p class="subtitle">Send secure invoice download links to customers</p>
        
        <?php if ($sendResult): ?>
            <?php if ($sendResult['success']): ?>
                <div class="alert alert-success">
                    ✅ <strong>Success!</strong> Invoice link sent successfully via WhatsApp!
                    <br><small>Invoice URL: <?php echo htmlspecialchars($sendResult['invoice_url']); ?></small>
                </div>
            <?php else: ?>
                <div class="alert alert-error">
                    ❌ <strong>Error!</strong> Failed to send invoice link.
                    <br><small>Error: <?php echo htmlspecialchars($sendResult['error'] ?: 'Unknown error'); ?></small>
                    <br><small>HTTP Code: <?php echo $sendResult['http_code']; ?></small>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="info-box">
            <h3>ℹ️ How it works:</h3>
            <ul>
                <li>Click "Send Link" button next to any invoice</li>
                <li>Customer receives a secure WhatsApp message with the invoice link</li>
                <li>Customer clicks the link to view and download the invoice</li>
                <li>Link is secure with encrypted token - no invoice ID exposed</li>
                <li>Customer can download PDF directly from the public page</li>
            </ul>
        </div>
        
        <h2 style="margin-top: 30px; color: #333;">Recent Invoices</h2>
        
        <table>
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Customer Name</th>
                    <th>Mobile</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT i.invoiceid, i.custid, c.full_name, c.mobile_number, i.payableAmount, i.adddate 
                            FROM invoice i 
                            LEFT JOIN customer_master c ON i.custid = c.id 
                            ORDER BY i.invoiceid DESC 
                            LIMIT 20";
                    $result = $conn->query($sql);
                    
                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                        $hasValidMobile = !empty($row['mobile_number']) && strlen($row['mobile_number']) >= 10;
                        echo "<tr>";
                        echo "<td><strong>#" . $row['invoiceid'] . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['mobile_number']) . "</td>";
                        echo "<td>₹" . number_format($row['payableAmount'], 2) . "</td>";
                        echo "<td>" . date('d M Y', strtotime($row['adddate'])) . "</td>";
                        echo "<td>";
                        if ($hasValidMobile) {
                            echo "<span class='badge badge-success'>Ready</span>";
                        } else {
                            echo "<span class='badge badge-warning'>No Mobile</span>";
                        }
                        echo "</td>";
                        echo "<td>";
                        
                        // View invoice link
                        $token = wf_encode_token($row['invoiceid']);
                        $viewUrl = '../public_invoice.php?t=' . urlencode($token);
                        echo "<a href='$viewUrl' target='_blank' class='btn btn-secondary' style='margin-right: 5px;'>👁️ View</a>";
                        
                        // Send WhatsApp button
                        if ($hasValidMobile) {
                            echo "<button class='btn btn-success' onclick='openSendModal(" . 
                                 $row['invoiceid'] . ", \"" . 
                                 htmlspecialchars($row['mobile_number'], ENT_QUOTES) . "\", \"" . 
                                 htmlspecialchars($row['full_name'], ENT_QUOTES) . "\")'>📱 Send Link</button>";
                        } else {
                            echo "<button class='btn btn-secondary' disabled>No Mobile</button>";
                        }
                        
                        echo "</td>";
                        echo "</tr>";
                    }
                } catch (Exception $e) {
                    echo "<tr><td colspan='7' style='text-align: center; color: red;'>Error: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <!-- Send Modal -->
    <div id="sendModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📱 Send Invoice Link</h2>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Invoice ID</label>
                    <input type="text" id="modal_invoice_id" name="invoice_id" readonly>
                </div>
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" id="modal_customer_name" name="customer_name" readonly>
                </div>
                <div class="form-group">
                    <label>Mobile Number</label>
                    <input type="text" id="modal_mobile" name="mobile" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeSendModal()">Cancel</button>
                    <button type="submit" name="send_invoice" class="btn btn-primary">Send WhatsApp Link</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openSendModal(invoiceId, mobile, customerName) {
            document.getElementById('modal_invoice_id').value = invoiceId;
            document.getElementById('modal_mobile').value = mobile;
            document.getElementById('modal_customer_name').value = customerName;
            document.getElementById('sendModal').classList.add('active');
        }
        
        function closeSendModal() {
            document.getElementById('sendModal').classList.remove('active');
        }
        
        // Close modal when clicking outside
        document.getElementById('sendModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSendModal();
            }
        });
    </script>
</body>
</html>
