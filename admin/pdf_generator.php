<?php
// PDF Generator for Invoice
require_once("../db/db.php");

// Simple PDF generation function (without external libraries)
function generateInvoicePDF($invoiceId, $savePath = null) {
    global $conn;
    
    // Get invoice data
    $sql = "SELECT * FROM invoice WHERE invoiceid = " . $invoiceId;
    $STH = $conn->query($sql);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $rowUser = $STH->fetch();
    
    if (!$rowUser) {
        return false;
    }
    
    $cust_id = $rowUser['custid'];
    $appointment_id = $rowUser['appointment_id'];
    
    // Get customer details
    $sqlcust = "SELECT * FROM customer_master WHERE id = $cust_id";
    $STH = $conn->query($sqlcust);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $rowcust = $STH->fetch();
    
    // Generate HTML content
    $html = generateInvoiceHTML($rowUser, $rowcust, $appointment_id, $invoiceId);
    
    // If no save path specified, return HTML content
    if (!$savePath) {
        return $html;
    }
    
    // Save HTML as file (can be converted to PDF later)
    file_put_contents($savePath, $html);
    return $savePath;
}

function generateInvoiceHTML($rowUser, $rowcust, $appointment_id, $invoiceId) {
    global $conn;
    
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Invoice #<?php echo $invoiceId; ?></title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; font-size: 12px; }
            .header { text-align: center; margin-bottom: 20px; }
            .company-info { text-align: right; margin-bottom: 20px; }
            .billing-details { margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            table, th, td { border: 1px solid #000; }
            th, td { padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
            .total-section { text-align: right; font-size: 14px; font-weight: bold; margin-top: 20px; }
            .invoice-title { font-size: 24px; font-weight: bold; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>C3 UNISEX SALON</h1>
        </div>
        
        <div class="company-info">
            <strong>C3 Unisex Salon</strong><br>
            1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,<br>
            behind Mahendra jewllers building,<br>
            Kolhapur, Maharashtra 416008<br>
            <strong>Contact No.: +91 7798001238, +91 7796973115</strong>
        </div>
        
        <div class="invoice-title">INVOICE #<?php echo $invoiceId; ?></div>
        
        <div class="billing-details">
            <strong>Billing Details:</strong><br>
            <?php echo $rowcust['full_name']; ?><br>
            <?php echo $rowcust['mobile_number']; ?><br>
            <?php echo $rowcust['address']; ?>
        </div>
        
        <h3>Services</h3>
        <table>
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>Price</th>
                    <th>GST %</th>
                    <th>GST Amount</th>
                    <th>Discount %</th>
                    <th>Discount Amount</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sql = "SELECT * FROM `invoiceservices` WHERE appointment_id='" . $appointment_id . "'";
                $STH = $conn->query($sql);
                $STH->setFetchMode(PDO::FETCH_ASSOC);
                $totalAmount_productservice = 0;

                while ($row = $STH->fetch()) {
                    echo "<tr>
                        <td>" . getservice_name($conn, $row['service_id']) . "</td>
                        <td>" . $row['sprice'] . "</td>
                        <td>" . $row['sgst'] . "</td>
                        <td>" . $row['sgstAmount'] . "</td>
                        <td>" . $row['sdiscount'] . "</td>
                        <td>" . $row['sdiscountAmount'] . "</td>
                        <td>" . $row['samount'] . "</td>
                    </tr>";
                    $totalAmount_productservice += $row['samount'];
                }
                ?>
            </tbody>
        </table>
        
        <h3>Products</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>GST %</th>
                    <th>GST Amount</th>
                    <th>Discount %</th>
                    <th>Discount Amount</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sql = "SELECT * FROM `invoiceproducts` WHERE appointment_id='" . $appointment_id . "'";
                $STH = $conn->query($sql);
                $STH->setFetchMode(PDO::FETCH_ASSOC);
                $totalAmount_product = 0;
                
                while ($row = $STH->fetch()) {
                    echo "<tr>
                        <td>" . getProductName($conn, $row['product_id']) . "</td>
                        <td>" . $row['pprice'] . "</td>
                        <td>" . $row['qty'] . "</td>
                        <td>" . $row['pgst'] . "</td>
                        <td>" . $row['pgstAmount'] . "</td>
                        <td>" . $row['pdiscount'] . "</td>
                        <td>" . $row['pdiscountAmount'] . "</td>
                        <td>" . $row['pamount'] . "</td>
                    </tr>";
                    $totalAmount_product += $row['pamount'];
                }
                ?>
            </tbody>
        </table>
        
        <div class="total-section">
            <p>Bill Amount: Rs. <?php echo $totalAmount_productservice + $totalAmount_product; ?></p>
            <p>Paid Amount: Rs. <?php echo $rowUser['payableAmount']; ?></p>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

// Function to create PDF file and return path
function createInvoicePDFFile($invoiceId) {
    // Create invoices directory if it doesn't exist
    $invoiceDir = __DIR__ . '/invoices/';
    if (!is_dir($invoiceDir)) {
        mkdir($invoiceDir, 0755, true);
    }
    
    $pdfPath = $invoiceDir . 'invoice_' . $invoiceId . '.pdf';
    
    // Generate HTML content with print-friendly styling
    $htmlContent = generateInvoicePDFForWhatsApp($invoiceId);
    
    if (!$htmlContent) {
        return false;
    }
    
    // Save as HTML (this will be used for PDF generation)
    $htmlPath = $invoiceDir . 'invoice_' . $invoiceId . '.html';
    file_put_contents($htmlPath, $htmlContent);
    
    // Try to convert to PDF if wkhtmltopdf is available
    $wkhtmltopdf = 'C:\\Program Files\\wkhtmltopdf\\bin\\wkhtmltopdf.exe';
    if (file_exists($wkhtmltopdf)) {
        $command = '"' . $wkhtmltopdf . '" "' . $htmlPath . '" "' . $pdfPath . '"';
        exec($command, $output, $return_var);
        if ($return_var === 0 && file_exists($pdfPath)) {
            return $pdfPath;
        }
    }
    
    // If PDF conversion failed, return HTML path
    // The WhatsApp API can still use the HTML file
    return $htmlPath;
}

// Generate clean HTML for PDF/WhatsApp
function generateInvoicePDFForWhatsApp($invoiceId) {
    global $conn;
    
    // Get invoice data
    $sql = "SELECT * FROM invoice WHERE invoiceid = " . $invoiceId;
    $STH = $conn->query($sql);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $rowUser = $STH->fetch();
    
    if (!$rowUser) {
        return false;
    }
    
    $cust_id = $rowUser['custid'];
    $appointment_id = $rowUser['appointment_id'];
    
    // Get customer details
    $sqlcust = "SELECT * FROM customer_master WHERE id = $cust_id";
    $STH = $conn->query($sqlcust);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $rowcust = $STH->fetch();
    
    $customerName = $rowcust ? $rowcust['full_name'] : '';
    $customerMobile = $rowcust ? $rowcust['mobile_number'] : '';
    
    ob_start();
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #<?php echo $invoiceId; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #000;
            padding: 20px;
            background: #fff;
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 10px;
        }
        .system-name { text-align: right; font-weight: bold; font-size: 12px; }
        .logo-section {
            background: #000;
            padding: 15px;
            text-align: center;
            margin: 10px 0;
        }
        .company-info {
            text-align: center;
            margin: 10px 0;
        }
        .company-info h1 {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
        }
        .company-info p {
            font-size: 10px;
            margin: 2px 0;
        }
        .billing-details {
            margin: 15px 0;
            padding: 8px 0;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        .billing-details h3 {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .billing-details p {
            font-size: 10px;
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: left;
            font-size: 10px;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .totals {
            margin-top: 15px;
            text-align: left;
        }
        .totals p {
            font-size: 11px;
            font-weight: bold;
            margin: 3px 0;
        }
    </style>
</head>
<body>
    <div class="header-row">
        <div><?php echo date('d/m/Y, h:i A'); ?></div>
        <div class="system-name">Salon System</div>
    </div>
    
    <div class="logo-section">
        <img src="<?php echo __DIR__ . '/../c3salon_logo.png'; ?>" alt="C3 Salon Logo" style="max-width: 180px;" />
    </div>
    
    <div class="company-info">
        <h1>C3 Unisex Salon</h1>
        <p>1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,</p>
        <p>behind Mahendra jewllers building, Kolhapur, Maharashtra 416008</p>
        <p><strong>Contact No.: +91 7798001238, +91 7796973115</strong></p>
    </div>
    
    <div class="billing-details">
        <h3>Billing Details,</h3>
        <p><?php echo htmlspecialchars($customerName); ?></p>
        <p><?php echo htmlspecialchars($customerMobile); ?></p>
    </div>
    
    <?php
    // Get services
    $sql = "SELECT * FROM `invoiceservices` WHERE appointment_id='" . $appointment_id . "'";
    $STH = $conn->query($sql);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $totalAmount_service = 0;
    $services = [];
    while ($row = $STH->fetch()) {
        $services[] = $row;
        $totalAmount_service += $row['samount'];
    }
    
    if (count($services) > 0):
    ?>
    <table>
        <thead>
            <tr>
                <th>Service Name</th>
                <th>Price</th>
                <th>GST %</th>
                <th>GST Amount</th>
                <th>Discount %</th>
                <th>Discount Amount</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($services as $row): ?>
            <tr>
                <td><?php echo getservice_name($conn, $row['service_id']); ?></td>
                <td><?php echo number_format($row['sprice'], 0); ?></td>
                <td><?php echo number_format($row['sgst'], 0); ?></td>
                <td><?php echo number_format($row['sgstAmount'], 0); ?></td>
                <td><?php echo number_format($row['sdiscount'], 0); ?></td>
                <td><?php echo number_format($row['sdiscountAmount'], 0); ?></td>
                <td><?php echo number_format($row['samount'], 0); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    
    <?php
    // Get products
    $sql = "SELECT * FROM `invoiceproducts` WHERE appointment_id='" . $appointment_id . "'";
    $STH = $conn->query($sql);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $totalAmount_product = 0;
    $products = [];
    while ($row = $STH->fetch()) {
        $products[] = $row;
        $totalAmount_product += $row['pamount'];
    }
    
    if (count($products) > 0):
    ?>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>GST %</th>
                <th>GST Amount</th>
                <th>Discount %</th>
                <th>Discount Amount</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $row): ?>
            <tr>
                <td><?php echo getProductName($conn, $row['product_id']); ?></td>
                <td><?php echo number_format($row['pprice'], 0); ?></td>
                <td><?php echo number_format($row['qty'], 0); ?></td>
                <td><?php echo number_format($row['pgst'], 0); ?></td>
                <td><?php echo number_format($row['pgstAmount'], 0); ?></td>
                <td><?php echo number_format($row['pdiscount'], 0); ?></td>
                <td><?php echo number_format($row['pdiscountAmount'], 0); ?></td>
                <td><?php echo number_format($row['pamount'], 0); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    
    <div class="totals">
        <p>Bill Amount : Rs. <?php echo number_format($totalAmount_service + $totalAmount_product, 0); ?> ||</p>
        <p>Paid Amount : Rs. <?php echo number_format($rowUser['payableAmount'], 0); ?></p>
    </div>
</body>
</html>
    <?php
    return ob_get_clean();
}
?>
