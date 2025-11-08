<?php
// generate_pdf_invoice.php - Generate actual PDF file for invoice
require_once("../db/db.php");
require_once('tcpdf/tcpdf.php');

function generateInvoicePDFFile($invoiceId, $outputMode = 'F') {
    global $conn;
    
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
    
    // Create new PDF document
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    // Set document information
    $pdf->SetCreator('C3 Unisex Salon');
    $pdf->SetAuthor('C3 Unisex Salon');
    $pdf->SetTitle('Invoice #' . $invoiceId);
    $pdf->SetSubject('Salon Invoice');
    
    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Set margins
    $pdf->SetMargins(15, 15, 15);
    $pdf->SetAutoPageBreak(TRUE, 15);
    
    // Add a page
    $pdf->AddPage();
    
    // Set font
    $pdf->SetFont('helvetica', '', 10);
    
    // Build HTML content
    $html = '
    <style>
        body { font-family: helvetica; }
        .header { text-align: center; margin-bottom: 10px; }
        .logo-box { background-color: #000000; padding: 10px; text-align: center; margin-bottom: 10px; }
        .company-name { font-size: 16px; font-weight: bold; margin: 5px 0; }
        .company-address { font-size: 9px; line-height: 1.4; }
        .billing-section { margin: 15px 0; }
        .billing-title { font-size: 11px; font-weight: bold; margin-bottom: 5px; }
        .billing-info { font-size: 9px; line-height: 1.3; }
        table { border-collapse: collapse; width: 100%; margin: 10px 0; }
        th { background-color: #f0f0f0; border: 1px solid #000; padding: 6px; font-size: 9px; font-weight: bold; text-align: left; }
        td { border: 1px solid #000; padding: 5px; font-size: 9px; }
        .total-section { margin-top: 15px; text-align: left; }
        .total-row { font-size: 10px; margin: 3px 0; }
    </style>
    
    <div class="header">
        <div style="text-align: left; font-size: 9px; margin-bottom: 5px;">' . date('d/m/Y, h:i A') . '</div>
        <div style="text-align: right; font-size: 11px; font-weight: bold; margin-top: -15px;">Salon System</div>
    </div>
    
    <div class="logo-box">
        <img src="../c3salon_logo.png" width="150" />
    </div>
    
    <div class="company-name">C3 Unisex Salon</div>
    <div class="company-address">
        1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,<br/>
        behind Mahendra jewllers building, Kolhapur, Maharashtra 416008<br/>
        <strong>Contact No.: +91 7798001238, +91 7796973115</strong>
    </div>
    
    <div class="billing-section">
        <div class="billing-title">Billing Details,</div>
        <div class="billing-info">
            ' . htmlspecialchars($customerName) . '<br/>
            ' . htmlspecialchars($customerMobile) . '
        </div>
    </div>';
    
    // Services Table
    if (count($services) > 0) {
        $html .= '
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
            <tbody>';
        
        foreach ($services as $service) {
            $html .= '<tr>
                <td>' . htmlspecialchars($service['name']) . '</td>
                <td>' . number_format($service['price'], 0) . '</td>
                <td>' . number_format($service['gst'], 0) . '</td>
                <td>' . number_format($service['gst_amount'], 0) . '</td>
                <td>' . number_format($service['discount'], 0) . '</td>
                <td>' . number_format($service['discount_amount'], 0) . '</td>
                <td>' . number_format($service['total'], 0) . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table>';
    }
    
    // Products Table (if any)
    if (count($products) > 0) {
        $html .= '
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
            <tbody>';
        
        foreach ($products as $product) {
            $html .= '<tr>
                <td>' . htmlspecialchars($product['name']) . '</td>
                <td>' . number_format($product['price'], 0) . '</td>
                <td>' . number_format($product['qty'], 0) . '</td>
                <td>' . number_format($product['gst'], 0) . '</td>
                <td>' . number_format($product['gst_amount'], 0) . '</td>
                <td>' . number_format($product['discount'], 0) . '</td>
                <td>' . number_format($product['discount_amount'], 0) . '</td>
                <td>' . number_format($product['total'], 0) . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table>';
    }
    
    // Totals
    $html .= '
    <div class="total-section">
        <div class="total-row"><strong>Bill Amount : Rs. ' . number_format($grandTotal, 0) . ' ||</strong></div>
        <div class="total-row"><strong>Paid Amount : Rs. ' . number_format($paidAmount, 0) . '</strong></div>
    </div>';
    
    // Write HTML to PDF
    $pdf->writeHTML($html, true, false, true, false, '');
    
    // Output based on mode
    $pdfDir = __DIR__ . '/invoices/';
    if (!is_dir($pdfDir)) {
        mkdir($pdfDir, 0755, true);
    }
    
    $filename = 'invoice_' . $invoiceId . '.pdf';
    $filepath = $pdfDir . $filename;
    
    if ($outputMode == 'F') {
        // Save to file
        $pdf->Output($filepath, 'F');
        return $filepath;
    } elseif ($outputMode == 'I') {
        // Display in browser
        $pdf->Output($filename, 'I');
        exit;
    } elseif ($outputMode == 'D') {
        // Force download
        $pdf->Output($filename, 'D');
        exit;
    } elseif ($outputMode == 'S') {
        // Return as string
        return $pdf->Output('', 'S');
    }
    
    return false;
}

// If called directly, generate and display PDF
if (isset($_GET['orderid'])) {
    $orderid = (int)$_GET['orderid'];
    $mode = isset($_GET['mode']) ? $_GET['mode'] : 'I'; // I=inline, D=download, F=file
    generateInvoicePDFFile($orderid, $mode);
}
?>
