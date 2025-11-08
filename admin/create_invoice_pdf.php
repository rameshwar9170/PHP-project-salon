<?php
// create_invoice_pdf.php - Create PDF file from invoice HTML
require_once("../db/db.php");

/**
 * Generate PDF invoice file
 * This creates a clean, simple PDF matching the format shown in the image
 */
function createInvoicePDF($invoiceId) {
    global $conn;
    
    // Create invoices directory if it doesn't exist
    $invoiceDir = __DIR__ . '/invoices/';
    if (!is_dir($invoiceDir)) {
        mkdir($invoiceDir, 0755, true);
    }
    
    $pdfFilename = 'invoice_' . $invoiceId . '.pdf';
    $pdfPath = $invoiceDir . $pdfFilename;
    
    // Fetch invoice details
    $sql = "SELECT * FROM invoice WHERE invoiceid = " . $invoiceId;
    $STH = $conn->query($sql);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $rowUser = $STH->fetch();
    
    if (!$rowUser) {
        return false;
    }
    
    $cust_id = $rowUser['custid'];
    $appointment_id = $rowUser['appointment_id'];
    
    // Fetch customer details
    $sqlcust = "SELECT * FROM customer_master WHERE id = $cust_id";
    $STH = $conn->query($sqlcust);
    $STH->setFetchMode(PDO::FETCH_ASSOC);
    $rowcust = $STH->fetch();
    
    $services = [];
    $products = [];
    $totalAmount_service = 0;
    $totalAmount_product = 0;
    
    $sqlServices = "SELECT * FROM invoiceservices WHERE appointment_id = '" . $appointment_id . "'";
    $STHServices = $conn->query($sqlServices);
    $STHServices->setFetchMode(PDO::FETCH_ASSOC);
    while ($row = $STHServices->fetch()) {
        $services[] = [
            'name' => getservice_name($conn, $row['service_id']),
            'price' => (float)$row['sprice'],
            'gst' => (float)$row['sgst'],
            'gst_amount' => (float)$row['sgstAmount'],
            'discount' => (float)$row['sdiscount'],
            'discount_amount' => (float)$row['sdiscountAmount'],
            'total' => (float)$row['samount'],
        ];
        $totalAmount_service += (float)$row['samount'];
    }
    
    $sqlProducts = "SELECT * FROM invoiceproducts WHERE appointment_id = '" . $appointment_id . "'";
    $STHProducts = $conn->query($sqlProducts);
    $STHProducts->setFetchMode(PDO::FETCH_ASSOC);
    while ($row = $STHProducts->fetch()) {
        $products[] = [
            'name' => getProductName($conn, $row['product_id']),
            'price' => (float)$row['pprice'],
            'qty' => (float)$row['qty'],
            'gst' => (float)$row['pgst'],
            'gst_amount' => (float)$row['pgstAmount'],
            'discount' => (float)$row['pdiscount'],
            'discount_amount' => (float)$row['pdiscountAmount'],
            'total' => (float)$row['pamount'],
        ];
        $totalAmount_product += (float)$row['pamount'];
    }
    
    $grandTotal = $totalAmount_service + $totalAmount_product;
    $paidAmount = (float)$rowUser['payableAmount'];
    
    $customerName = $rowcust ? $rowcust['full_name'] : '';
    $customerMobile = $rowcust ? $rowcust['mobile_number'] : '';
    
    // Generate HTML content for PDF
    $htmlContent = generatePDFHTML($invoiceId, $customerName, $customerMobile, $services, $products, $grandTotal, $paidAmount, $rowUser['adddate']);
    
    // Save HTML temporarily
    $htmlPath = $invoiceDir . 'invoice_' . $invoiceId . '.html';
    file_put_contents($htmlPath, $htmlContent);
    
    // Return the HTML path (can be converted to PDF using browser or external tool)
    // For WhatsApp, we'll send this HTML file or use a PDF conversion service
    return [
        'html_path' => $htmlPath,
        'pdf_path' => $pdfPath,
        'filename' => $pdfFilename,
        'invoice_id' => $invoiceId
    ];
}

function generatePDFHTML($invoiceId, $customerName, $customerMobile, $services, $products, $grandTotal, $paidAmount, $invoiceDate) {
    ob_start();
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #<?php echo $invoiceId; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { margin: 15mm; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            line-height: 1.3;
            color: #000;
        }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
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
        .logo-section img { max-width: 180px; height: auto; }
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
        @media print {
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-row">
            <div><?php echo date('d/m/Y, h:i A'); ?></div>
            <div class="system-name">Salon System</div>
        </div>
        
        <div class="logo-section">
            <img src="../c3salon_logo.png" alt="C3 Salon Logo" />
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
        
        <?php if (count($services) > 0): ?>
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
                <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($service['name']); ?></td>
                    <td><?php echo number_format($service['price'], 0); ?></td>
                    <td><?php echo number_format($service['gst'], 0); ?></td>
                    <td><?php echo number_format($service['gst_amount'], 0); ?></td>
                    <td><?php echo number_format($service['discount'], 0); ?></td>
                    <td><?php echo number_format($service['discount_amount'], 0); ?></td>
                    <td><?php echo number_format($service['total'], 0); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        
        <?php if (count($products) > 0): ?>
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
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo number_format($product['price'], 0); ?></td>
                    <td><?php echo number_format($product['qty'], 0); ?></td>
                    <td><?php echo number_format($product['gst'], 0); ?></td>
                    <td><?php echo number_format($product['gst_amount'], 0); ?></td>
                    <td><?php echo number_format($product['discount'], 0); ?></td>
                    <td><?php echo number_format($product['discount_amount'], 0); ?></td>
                    <td><?php echo number_format($product['total'], 0); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        
        <div class="totals">
            <p>Bill Amount : Rs. <?php echo number_format($grandTotal, 0); ?> ||</p>
            <p>Paid Amount : Rs. <?php echo number_format($paidAmount, 0); ?></p>
        </div>
    </div>
</body>
</html>
    <?php
    return ob_get_clean();
}

// If called directly with invoice ID
if (isset($_GET['orderid'])) {
    $invoiceId = (int)$_GET['orderid'];
    $result = createInvoicePDF($invoiceId);
    
    if ($result && isset($_GET['download'])) {
        // Serve the HTML file for download/viewing
        header('Content-Type: text/html; charset=utf-8');
        readfile($result['html_path']);
        exit;
    } elseif ($result) {
        echo json_encode($result);
    } else {
        echo json_encode(['error' => 'Failed to generate invoice']);
    }
}
?>
