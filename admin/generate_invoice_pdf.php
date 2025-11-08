<?php
require_once("../db/db.php");

// Get order ID from URL
$orderid = isset($_GET['orderid']) ? $_GET['orderid'] : 0;

if ($orderid == 0) {
    die("Invalid invoice ID");
}

// Fetch invoice details
$sql = "SELECT * FROM invoice WHERE invoiceid = " . $orderid;
$STH = $conn->query($sql);
$STH->setFetchMode(PDO::FETCH_ASSOC);
$rowUser = $STH->fetch();

if (!$rowUser) {
    die("Invoice not found");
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
$customerAddress = $rowcust ? $rowcust['address'] : '';

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 30px;
            color: #333;
            font-size: 14px;
        }

        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .invoice-body {
            padding: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-logo {
            background: #000;
            padding: 20px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .brand-logo img {
            max-width: 200px;
            height: auto;
            display: block;
        }

        .company-details {
            text-align: center;
            color: #555;
            line-height: 1.6;
        }

        .company-details h2 {
            margin: 0 0 10px;
            font-size: 20px;
            color: #333;
            font-weight: 600;
        }

        .company-details p {
            margin: 3px 0;
            font-size: 13px;
        }

        .info-cards {
            display: flex;
            gap: 20px;
            margin: 30px 0;
        }

        .info-card {
            flex: 1;
            background: #f9f9fb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 18px 20px;
        }

        .info-card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6366f1;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .info-card-title::before {
            content: '';
            display: inline-block;
            width: 16px;
            height: 16px;
        }

        .info-card.invoice .info-card-title::before {
            content: '📄';
        }

        .info-card.customer .info-card-title::before {
            content: '👤';
        }

        .info-card p {
            margin: 6px 0;
            font-size: 13px;
            color: #555;
        }

        .info-card strong {
            color: #333;
            font-weight: 600;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            margin: 35px 0 15px;
            font-weight: 600;
            color: #333;
        }

        .section-title::before {
            content: '🛠';
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        thead {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }

        th {
            font-weight: 600;
            font-size: 11px;
            text-transform: capitalize;
            padding: 14px 12px;
            color: #fff;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
            color: #333;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            background: #fff;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .totals-section {
            background: #f9f9fb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 20px;
            margin-top: 30px;
        }

        .totals-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .totals-row .label {
            font-weight: 500;
            color: #555;
        }

        .totals-row .value {
            font-weight: 600;
            color: #333;
        }

        .totals-row.paid {
            border-top: 2px solid #e5e7eb;
            padding-top: 12px;
            margin-top: 8px;
        }

        .totals-row.paid .label {
            color: #6366f1;
            font-weight: 600;
        }

        .totals-row.paid .value {
            color: #6366f1;
            font-size: 16px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
            color: #666;
            font-size: 13px;
        }

        .footer p {
            margin: 5px 0;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
                border-radius: 0;
            }

            .invoice-body {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-body">
            <div class="header">
                <div class="brand-logo">
                    <img src="../c3salon_logo.png" alt="C3 Salon Logo">
                </div>
                <div class="company-details">
                    <h2>C3 Unisex Salon</h2>
                    <p>1808 E ward, Sanadi Building 1st floor, Rajarampuri 3rd Lane,</p>
                    <p>behind Mahendra jewellers building,</p>
                    <p>Kolhapur, Maharashtra 416008</p>
                    <p><strong>Contact: +91 7798001238, +91 7796973115</strong></p>
                </div>
            </div>

            <div class="info-cards">
                <div class="info-card invoice">
                    <div class="info-card-title">Invoice Information</div>
                    <p><strong>Invoice #:</strong> <?php echo $orderid; ?></p>
                    <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($rowUser['adddate'])); ?></p>
                </div>
                <div class="info-card customer">
                    <div class="info-card-title">Customer Details</div>
                    <?php if ($customerName): ?>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($customerName); ?></p>
                    <?php endif; ?>
                    <?php if ($customerMobile): ?>
                        <p><strong>Mobile:</strong> <?php echo htmlspecialchars($customerMobile); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="section-title">Services</div>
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
                    <?php if (count($services) === 0): ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#777;">No services added.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($service['name']); ?></td>
                                <td>₹<?php echo number_format($service['price'], 2); ?></td>
                                <td><?php echo rtrim(rtrim(number_format($service['gst'], 2), '0'), '.'); ?>%</td>
                                <td>₹<?php echo number_format($service['gst_amount'], 2); ?></td>
                                <td><?php echo rtrim(rtrim(number_format($service['discount'], 2), '0'), '.'); ?>%</td>
                                <td>₹<?php echo number_format($service['discount_amount'], 2); ?></td>
                                <td><strong>₹<?php echo number_format($service['total'], 2); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if (count($products) > 0): ?>
            <div class="section-title">Products</div>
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
                    <?php if (count($products) === 0): ?>
                        <tr>
                            <td colspan="8" style="text-align:center; color:#777;">No products added.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>₹<?php echo number_format($product['price'], 2); ?></td>
                                <td><?php echo rtrim(rtrim(number_format($product['qty'], 2), '0'), '.'); ?></td>
                                <td><?php echo rtrim(rtrim(number_format($product['gst'], 2), '0'), '.'); ?>%</td>
                                <td>₹<?php echo number_format($product['gst_amount'], 2); ?></td>
                                <td><?php echo rtrim(rtrim(number_format($product['discount'], 2), '0'), '.'); ?>%</td>
                                <td>₹<?php echo number_format($product['discount_amount'], 2); ?></td>
                                <td><strong>₹<?php echo number_format($product['total'], 2); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <?php endif; ?>

            <div class="totals-section">
                <div class="totals-row">
                    <span class="label">Bill Amount :</span>
                    <span class="value">₹<?php echo number_format($grandTotal, 2); ?></span>
                </div>
                <div class="totals-row paid">
                    <span class="label">Paid Amount :</span>
                    <span class="value">₹<?php echo number_format($paidAmount, 2); ?></span>
                </div>
            </div>

            <div class="footer">
                <p>Thank you for choosing C3 Unisex Salon! 💜</p>
                <p>For any queries, please contact us at +91 7798001238</p>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            // window.print();
        }
    </script>
</body>
</html>
?>
