<?php
// public_invoice.php - Public invoice view and download page

// Load live server configuration if it exists
if (file_exists(__DIR__ . '/config_live.php')) {
    require_once __DIR__ . '/config_live.php';
}

// Enable error reporting for debugging (remove in production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Include required files
$adminPath = __DIR__ . '/admin/whatsapp_functions.php';
$dbPath = __DIR__ . '/db/db.php';

if (!file_exists($adminPath)) {
    die("Error: whatsapp_functions.php not found at: " . $adminPath);
}
if (!file_exists($dbPath)) {
    die("Error: db.php not found at: " . $dbPath);
}

require_once $adminPath;
require_once $dbPath;

// Basic security headers
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

$token = isset($_GET['t']) ? trim($_GET['t']) : '';

// Validate token format
if (empty($token)) {
    http_response_code(400);
    die("Error: No token provided");
}

$invoiceId = wf_decode_token($token);
if ($invoiceId === null) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Invalid Link</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .error-box {
                background: white;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
                text-align: center;
            }
            .error-icon {
                font-size: 60px;
                color: #e74c3c;
            }
            h1 {
                color: #333;
                margin: 20px 0;
            }
        </style>
    </head>
    <body>
        <div class="error-box">
            <div class="error-icon">⚠️</div>
            <h1>Invalid or Expired Link</h1>
            <p>This invoice link is not valid. Please contact the salon for assistance.</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Fetch invoice details
$sql = "SELECT * FROM invoice WHERE invoiceid = :invoiceid";
$stmt = $conn->prepare($sql);
$stmt->execute(['invoiceid' => $invoiceId]);
$invoice = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$invoice) {
    http_response_code(404);
    echo "Invoice not found";
    exit;
}

$cust_id = $invoice['custid'];
$appointment_id = $invoice['appointment_id'];

// Fetch customer details
$sqlcust = "SELECT * FROM customer_master WHERE id = :custid";
$stmt = $conn->prepare($sqlcust);
$stmt->execute(['custid' => $cust_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch services
$sqlServices = "SELECT * FROM invoiceservices WHERE appointment_id = :appointment_id";
$stmt = $conn->prepare($sqlServices);
$stmt->execute(['appointment_id' => $appointment_id]);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch products
$sqlProducts = "SELECT * FROM invoiceproducts WHERE appointment_id = :appointment_id";
$stmt = $conn->prepare($sqlProducts);
$stmt->execute(['appointment_id' => $appointment_id]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$totalAmount_services = 0;
foreach ($services as $service) {
    $totalAmount_services += $service['samount'];
}

$totalAmount_products = 0;
foreach ($products as $product) {
    $totalAmount_products += $product['pamount'];
}

$totalAmount = $totalAmount_services + $totalAmount_products;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $invoiceId; ?> - C3 Unisex Salon</title>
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
            overflow: hidden;
        }
        
        .header-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header-section h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .download-btn-top {
            display: inline-block;
            background: white;
            color: #667eea;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .download-btn-top:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        
        .invoice-content {
            padding: 40px;
        }
        
        .company-info {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .company-logo {
            max-width: 200px;
            height: auto;
            margin-bottom: 15px;
        }
        
        .company-info h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .company-info p {
            color: #666;
            line-height: 1.6;
        }
        
        .invoice-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .detail-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        
        .detail-box h3 {
            color: #667eea;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .detail-box p {
            color: #333;
            line-height: 1.6;
            margin: 5px 0;
        }
        
        .section-title {
            color: #333;
            font-size: 20px;
            margin: 30px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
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
            font-size: 14px;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }
        
        tbody tr:hover {
            background: #f8f9fa;
        }
        
        .total-section {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        
        .total-row.grand-total {
            border-top: 2px solid #667eea;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #f0f0f0;
        }
        
        .btn {
            padding: 15px 40px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-download {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        
        .btn-print {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-print:hover {
            background: #667eea;
            color: white;
        }
        
        .footer-note {
            text-align: center;
            color: #999;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
            font-size: 14px;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .header-section,
            .download-btn-top,
            .action-buttons,
            .footer-note {
                display: none;
            }
            
            .invoice-content {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .invoice-details {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .invoice-content {
                padding: 20px;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1>📄 Invoice #<?php echo $invoiceId; ?></h1>
            <p>C3 Unisex Salon</p>
            <a href="#" class="download-btn-top" onclick="downloadPDF(); return false;">⬇️ Download PDF</a>
        </div>
        
        <div class="invoice-content" id="invoice-content">
            <div class="company-info">
                <?php if (file_exists(__DIR__ . '/c3salon_logo.png')): ?>
                    <img src="c3salon_logo.png" alt="C3 Salon Logo" class="company-logo">
                <?php endif; ?>
                <h2>C3 Unisex Salon</h2>
                <p>
                    1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,<br>
                    behind Mahendra jewellers building,<br>
                    Kolhapur, Maharashtra 416008<br>
                    <strong>Contact: +91 7798001238, +91 7796973115</strong>
                </p>
            </div>
            
            <div class="invoice-details">
                <div class="detail-box">
                    <h3>📋 Invoice Information</h3>
                    <p><strong>Invoice #:</strong> <?php echo $invoiceId; ?></p>
                    <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($invoice['adddate'])); ?></p>
                </div>
                
                <div class="detail-box">
                    <h3>👤 Customer Details</h3>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($customer['full_name']); ?></p>
                    <p><strong>Mobile:</strong> <?php echo htmlspecialchars($customer['mobile_number']); ?></p>
                    <?php if (!empty($customer['address'])): ?>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($customer['address']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (count($services) > 0): ?>
                <h3 class="section-title">💇 Services</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Service Name</th>
                            <th>Price</th>
                            <th>GST %</th>
                            <th>GST Amt</th>
                            <th>Disc %</th>
                            <th>Disc Amt</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(getservice_name($conn, $service['service_id'])); ?></td>
                                <td>₹<?php echo number_format($service['sprice'], 2); ?></td>
                                <td><?php echo $service['sgst']; ?>%</td>
                                <td>₹<?php echo number_format($service['sgstAmount'], 2); ?></td>
                                <td><?php echo $service['sdiscount']; ?>%</td>
                                <td>₹<?php echo number_format($service['sdiscountAmount'], 2); ?></td>
                                <td><strong>₹<?php echo number_format($service['samount'], 2); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
            <?php if (count($products) > 0): ?>
                <h3 class="section-title">🛍️ Products</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>GST %</th>
                            <th>GST Amt</th>
                            <th>Disc %</th>
                            <th>Disc Amt</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(getProductName($conn, $product['product_id'])); ?></td>
                                <td>₹<?php echo number_format($product['pprice'], 2); ?></td>
                                <td><?php echo $product['qty']; ?></td>
                                <td><?php echo $product['pgst']; ?>%</td>
                                <td>₹<?php echo number_format($product['pgstAmount'], 2); ?></td>
                                <td><?php echo $product['pdiscount']; ?>%</td>
                                <td>₹<?php echo number_format($product['pdiscountAmount'], 2); ?></td>
                                <td><strong>₹<?php echo number_format($product['pamount'], 2); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
            <div class="total-section">
                <div class="total-row">
                    <span>Bill Amount:</span>
                    <span>₹<?php echo number_format($totalAmount, 2); ?></span>
                </div>
                <div class="total-row grand-total">
                    <span>Total Paid:</span>
                    <span>₹<?php echo number_format($invoice['payableAmount'], 2); ?></span>
                </div>
            </div>
            
            <div class="action-buttons">
                <button class="btn btn-download" onclick="downloadPDF()">⬇️ Download PDF</button>
                <button class="btn btn-print" onclick="window.print()">🖨️ Print Invoice</button>
            </div>
            
            <div class="footer-note">
                <p>Thank you for choosing C3 Unisex Salon! 💜</p>
                <p>For any queries, please contact us at +91 7798001238</p>
            </div>
        </div>
    </div>
    
    <script>
        function downloadPDF() {
            // Trigger browser print dialog which allows saving as PDF
            window.print();
        }
        
        // Prevent right-click on invoice (optional security)
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
    </script>
</body>
</html>
