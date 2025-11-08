<?php
// whatsapp_functions.php

// Load live server configuration if it exists
if (file_exists(__DIR__ . '/../config_live.php')) {
    require_once __DIR__ . '/../config_live.php';
}

function sendWhatsAppMessage($mobile, $customerName, $messageType = 'loyaltycardpromo', $appointmentDate = '', $appointmentTime = '') {
    // Log the message attempt
    wf_log('sendWhatsAppMessage: type=' . $messageType . ' mobile=' . $mobile . ' name=' . $customerName);
    
    // Different API endpoints for different message types
    if ($messageType == 'appointmentreminder') {
        $baseUrl = 'https://webhook.whatapi.in/webhook/68e0e02c1b9845c02d334abb';
        // Format: ?number=91{mobile}&message=appointmentreminder,{name},{date},{time}
        $url = $baseUrl . '?number=91' . $mobile . '&message=' . $messageType . ',' . urlencode($customerName) . ',' . urlencode($appointmentDate) . ',' . urlencode($appointmentTime);
    } else {
        // Loyalty card and other messages
        $baseUrl = 'https://webhook.whatapi.in/webhook/68e0e5d51b9845c02d335132';
        // Format: ?number=91{mobile}&message=loyaltycardpromo,{customerName}
        $url = $baseUrl . '?number=91' . $mobile . '&message=' . $messageType . ',' . urlencode($customerName);
    }
    
    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    // Log the result
    wf_log('sendWhatsAppMessage result: http=' . $httpCode . ' error=' . ($error ?: 'none'));
    
    return array('success' => $httpCode == 200, 'response' => $response, 'url' => $url);
}

// Helpers for secure, tokenized invoice link
function wf_base_url() {
    // If a public base URL is defined, use it
    if (defined('WF_PUBLIC_BASE_URL') && WF_PUBLIC_BASE_URL) {
        return rtrim(WF_PUBLIC_BASE_URL, '/');
    }
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    
    // Check if running on localhost
    $isLocalhost = ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1' || strpos($host, '192.168.') === 0);
    
    if ($isLocalhost) {
        // For localhost, include /ITPL/ in the path
        return $protocol . '://' . $host . '/ITPL';
    } else {
        // For live server, use domain root
        return $protocol . '://' . $host;
    }
}

function wf_token_secret() {
    return 'itpl-invoice-secret-2025';
}

function wf_log($message) {
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n";
    @file_put_contents($dir . '/whatsapp_send.log', $line, FILE_APPEND | LOCK_EX);
}

function wf_encode_token($invoiceId) {
    $id = (string)$invoiceId;
    $sig = hash_hmac('sha256', $id, wf_token_secret(), true);
    $payload = $id . '.' . substr($sig, 0, 8);
    return rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
}

function wf_decode_token($token) {
    $token = strtr($token, '-_', '+/');
    $padding = strlen($token) % 4;
    if ($padding) {
        $token .= str_repeat('=', 4 - $padding);
    }

    $raw = base64_decode($token, true);
    if ($raw === false) return null;
    $parts = explode('.', $raw);
    if (count($parts) !== 2) return null;
    $id = $parts[0];
    $sig = $parts[1];
    $calc = substr(hash_hmac('sha256', $id, wf_token_secret(), true), 0, 8);
    if (!hash_equals($calc, $sig)) return null;
    if (!ctype_digit($id)) return null;
    return (int)$id;
}

// Send only a direct invoice link text (no template), masking real invoice id
function sendWhatsAppInvoiceDirectLink($mobile, $invoiceId, $customerName = '', $invoiceDate = '') {
    $token = wf_encode_token($invoiceId);
    $invoiceUrl = wf_base_url() . '/public_invoice.php?t=' . urlencode($token);
    
    // New API endpoint for invoice
    $baseUrl = 'https://webhook.whatapi.in/webhook/68f0820a1b9845c02d3afbd7';
    $numberParam = '91' . preg_replace('/[^0-9]/', '', $mobile);
    
    // Get customer name and date if not provided
    if (empty($customerName) || empty($invoiceDate)) {
        global $conn;
        try {
            $stmt = $conn->prepare("SELECT c.full_name, i.adddate 
                                     FROM invoice i 
                                     LEFT JOIN customer_master c ON i.custid = c.id 
                                     WHERE i.invoiceid = ?");
            $stmt->execute([$invoiceId]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data) {
                if (empty($customerName)) $customerName = $data['full_name'];
                if (empty($invoiceDate)) $invoiceDate = $data['adddate'];
            }
        } catch (Exception $e) {
            wf_log('Error fetching invoice data: ' . $e->getMessage());
        }
    }
    
    // Message format: ram,name,link
    $messageRaw = 'ram,' . $customerName . ',' . $invoiceUrl;
    $url = $baseUrl . '?number=' . $numberParam . '&message=' . urlencode($messageRaw);
    
    wf_log('sendWhatsAppInvoiceDirectLink invoiceId=' . $invoiceId . ' mobile=' . $mobile . ' name=' . $customerName . ' date=' . $invoiceDate);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    wf_log('sendWhatsAppInvoiceDirectLink result: http=' . $httpCode . ' error=' . ($error ?: 'none'));
    
    return array(
        'success' => $httpCode == 200,
        'response' => $response,
        'url' => $url,
        'invoice_url' => $invoiceUrl,
        'customer_name' => $customerName,
        'invoice_date' => $invoiceDate,
        'error' => $error,
        'http_code' => $httpCode
    );
}

function sendBulkWhatsAppMessages($customers, $messageType = 'loyaltycardpromo') {
    $results = array();
    
    foreach($customers as $customer) {
        $result = sendWhatsAppMessage($customer['mobile'], $customer['name'], $messageType);
        $results[] = array(
            'customer_id' => $customer['id'],
            'mobile' => $customer['mobile'],
            'name' => $customer['name'],
            'success' => $result['success']
        );
        
        // Add delay to prevent API rate limiting
        sleep(1);
    }
    
    return $results;
}

// Send appointment reminder with date and time
function sendAppointmentReminder($mobile, $customerName, $appointmentDate, $appointmentTime) {
    return sendWhatsAppMessage($mobile, $customerName, 'appointmentreminder', $appointmentDate, $appointmentTime);
}

// Send PDF Bill via WhatsApp - Method 1: Send PDF URL
function sendPDFBill($mobile, $customerName, $invoiceId = '') {
    // WhatsApp API endpoint for PDF bill
    $baseUrl = 'https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf';
    
    // Generate the PDF URL for the specific invoice
    $serverName = $_SERVER['HTTP_HOST'];
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $pdfUrl = $protocol . '://' . $serverName . '/ITPL/admin/generate_invoice_pdf.php?orderid=' . $invoiceId;
    
    // Format with PDF URL - Try multiple formats as API provider may support different ones
    
    // Option 1: Try with pdf_url parameter (most common)
    $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . '&pdf_url=' . urlencode($pdfUrl);
    
    // If Option 1 doesn't work, you can try these alternatives:
    // Option 2: Include PDF URL in message
    // $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . ',' . urlencode($pdfUrl);
    
    // Option 3: Use file parameter
    // $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . '&file=' . urlencode($pdfUrl);
    
    // Initialize cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return array(
        'success' => $httpCode == 200, 
        'response' => $response, 
        'url' => $url,
        'pdf_url' => $pdfUrl,
        'error' => $error,
        'http_code' => $httpCode
    );
}

// Send PDF Bill via WhatsApp - Method 2: Upload PDF File
function sendPDFBillWithFile($mobile, $customerName, $invoiceId = '') {
    require_once('pdf_generator.php');
    
    // Generate the invoice file
    $invoiceFilePath = createInvoicePDFFile($invoiceId);
    
    if (!$invoiceFilePath || !file_exists($invoiceFilePath)) {
        return array(
            'success' => false,
            'error' => 'Failed to generate invoice file',
            'http_code' => 0
        );
    }
    
    // WhatsApp API endpoint
    $baseUrl = 'https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf';
    
    // Create a temporary randomized filename without exposing invoice id
    $invoiceDir = dirname($invoiceFilePath) . DIRECTORY_SEPARATOR;
    $randBytes = function_exists('random_bytes') ? random_bytes(4) : (function_exists('openssl_random_pseudo_bytes') ? openssl_random_pseudo_bytes(4) : substr(sha1(uniqid('', true)), 0, 8));
    $hex = bin2hex($randBytes);
    if ($hex === false) { $hex = substr(sha1(uniqid('', true)), 0, 8); }
    $tmpName = 'Invoice_' . $hex . '.pdf';
    $tmpPath = $invoiceDir . $tmpName;
    @copy($invoiceFilePath, $tmpPath);
    
    // Approach 1: POST with file upload (as PDF document with generic filename)
    $postFields = array(
        'number' => '91' . preg_replace('/[^0-9]/', '', $mobile),
        'message' => 'Invoice Document',
        'file' => new CURLFile($tmpPath, 'application/pdf', 'Invoice.pdf')
    );
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if (file_exists($tmpPath)) { @unlink($tmpPath); }
    wf_log('sendPDFBillWithFile invoiceId=' . $invoiceId . ' mobile=' . $mobile . ' http=' . $httpCode . ' error=' . ($error ?: 'none'));
    return array(
        'success' => $httpCode == 200,
        'response' => $response,
        'method' => 'file_upload',
        'file_path' => $invoiceFilePath,
        'error' => $error,
        'http_code' => $httpCode
    );
}

// Send PDF Bill with Document API (Alternative method)
function sendPDFBillAsDocument($mobile, $customerName, $invoiceId = '') {
    require_once('pdf_generator.php');
    
    // Generate the invoice file
    $invoiceFilePath = createInvoicePDFFile($invoiceId);
    
    if (!$invoiceFilePath || !file_exists($invoiceFilePath)) {
        return array(
            'success' => false,
            'error' => 'Failed to generate invoice file',
            'http_code' => 0
        );
    }
    
    // Make the file accessible via web URL
    $serverName = $_SERVER['HTTP_HOST'];
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $fileUrl = $protocol . '://' . $serverName . '/ITPL/admin/invoices/invoice_' . $invoiceId . '.html';
    
    // WhatsApp API with document URL
    $baseUrl = 'https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf';
    
    // Try different document sending formats
    $url = $baseUrl . '?number=91' . $mobile . '&message=document,' . urlencode($customerName) . '&file_url=' . urlencode($fileUrl);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return array(
        'success' => $httpCode == 200,
        'response' => $response,
        'method' => 'document_url',
        'file_url' => $fileUrl,
        'file_path' => $invoiceFilePath,
        'error' => $error,
        'http_code' => $httpCode
    );
}

// Alternative PDF Bill function with different URL formats
function sendPDFBillAlternative($mobile, $customerName, $invoiceId = '', $format = 1) {
    $baseUrl = 'https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf';
    
    // Generate the PDF URL
    $serverName = $_SERVER['HTTP_HOST'];
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $pdfUrl = $protocol . '://' . $serverName . '/ITPL/admin/generate_invoice_pdf.php?orderid=' . $invoiceId;
    
    // Different URL formats to try
    switch($format) {
        case 1: // pdf_url parameter
            $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . '&pdf_url=' . urlencode($pdfUrl);
            break;
        case 2: // Include PDF URL in message
            $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . ',' . urlencode($pdfUrl);
            break;
        case 3: // file parameter
            $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . '&file=' . urlencode($pdfUrl);
            break;
        case 4: // attachment parameter
            $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . '&attachment=' . urlencode($pdfUrl);
            break;
        default:
            $url = $baseUrl . '?number=91' . $mobile . '&message=pdfbill,' . urlencode($customerName) . '&pdf_url=' . urlencode($pdfUrl);
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return array(
        'success' => $httpCode == 200, 
        'response' => $response, 
        'url' => $url,
        'pdf_url' => $pdfUrl,
        'format_used' => $format,
        'error' => $error,
        'http_code' => $httpCode
    );
}

// Send simple WhatsApp message with clickable invoice link using provided webhook
function sendWhatsAppInvoiceLink($mobile, $customerName, $invoiceId, $invoiceDate = '') {
    // Build a masked link using token so original path/id are hidden
    $token = wf_encode_token($invoiceId);
    $invoiceUrl = wf_base_url() . '/public_invoice.php?t=' . urlencode($token);

    // New API endpoint for invoice
    $baseUrl = 'https://webhook.whatapi.in/webhook/68f0820a1b9845c02d3afbd7';

    // Get invoice date if not provided
    if (empty($invoiceDate)) {
        global $conn;
        try {
            $stmt = $conn->prepare("SELECT adddate FROM invoice WHERE invoiceid = ?");
            $stmt->execute([$invoiceId]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data) {
                $invoiceDate = $data['adddate'];
            }
        } catch (Exception $e) {
            wf_log('Error fetching invoice date: ' . $e->getMessage());
        }
    }
    
    // Compose message format: ram,name,link
    $messageRaw = 'ram,' . $customerName . ',' . $invoiceUrl;

    // Ensure country code 91 prefix
    $numberParam = '91' . preg_replace('/[^0-9]/', '', $mobile);

    $url = $baseUrl . '?number=' . $numberParam . '&message=' . urlencode($messageRaw);

    wf_log('sendWhatsAppInvoiceLink invoiceId=' . $invoiceId . ' mobile=' . $mobile . ' name=' . $customerName . ' date=' . $invoiceDate);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    wf_log('sendWhatsAppInvoiceLink result: http=' . $httpCode . ' error=' . ($error ?: 'none'));

    return array(
        'success' => $httpCode == 200,
        'response' => $response,
        'url' => $url,
        'invoice_url' => $invoiceUrl,
        'customer_name' => $customerName,
        'invoice_date' => $invoiceDate,
        'error' => $error,
        'http_code' => $httpCode
    );
}
?>
