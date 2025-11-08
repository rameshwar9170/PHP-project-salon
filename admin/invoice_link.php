<?php
// invoice_link.php - decodes token and redirects to real invoice PDF URL
require_once __DIR__ . '/whatsapp_functions.php';

// Basic security headers
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

$token = isset($_GET['t']) ? $_GET['t'] : '';

$invoiceId = wf_decode_token($token);
if ($invoiceId === null) {
    http_response_code(404);
    echo 'Invalid or expired link';
    exit;
}

// Do not redirect. Render the invoice directly so the URL never exposes the id
$_GET['orderid'] = $invoiceId;
// Optional: content type header for HTML
header('Content-Type: text/html; charset=utf-8');
include __DIR__ . '/generate_invoice_pdf.php';
exit;
