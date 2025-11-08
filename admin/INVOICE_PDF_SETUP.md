# Invoice PDF Generation Setup

## Overview
The system now generates clean, professional invoice PDFs matching your desired format and sends them via WhatsApp.

## How It Works

### 1. PDF Generation
- **File**: `pdf_generator.php`
- **Function**: `createInvoicePDFFile($invoiceId)`
- Generates a clean HTML invoice matching the format in your image
- Optionally converts to PDF if wkhtmltopdf is installed

### 2. WhatsApp Sending
- **File**: `whatsapp_functions.php`
- **Function**: `sendPDFBillWithFile($mobile, $customerName, $invoiceId)`
- Sends the actual PDF/HTML file via WhatsApp (not just a link)
- Uses file upload to WhatsApp API

### 3. Public Invoice View
- **File**: `public_invoice.php`
- Provides a secure, tokenized link for customers to view/download their invoice
- Can be printed or saved as PDF from browser

## Installation Options

### Option 1: Use HTML Files (Current Setup)
**No additional software needed!**

The system currently generates HTML files that:
- Look exactly like PDFs
- Can be sent via WhatsApp
- Can be printed to PDF by customers
- Work on all devices

**This is already working!**

### Option 2: Generate Actual PDF Files (Recommended)
To generate actual `.pdf` files, install wkhtmltopdf:

#### Windows Installation:
1. Download: https://wkhtmltopdf.org/downloads.html
2. Install to: `C:\Program Files\wkhtmltopdf\`
3. The system will automatically detect and use it

#### Alternative: Use Online PDF Conversion
If you can't install wkhtmltopdf, you can use:
- Browser print-to-PDF (already works)
- Online PDF conversion services
- Cloud-based PDF APIs

## File Locations

### Generated Invoices
- **Path**: `admin/invoices/`
- **Format**: `invoice_{id}.html` or `invoice_{id}.pdf`
- **Access**: Admin only (not publicly accessible)

### Public Access
- **URL**: `http://yoursite.com/ITPL/public_invoice.php?t={token}`
- **Security**: Tokenized, no direct invoice ID exposure
- **Features**: View, print, download

## Testing

### Test Invoice Generation
```php
// Visit this URL to test:
http://localhost/ITPL/admin/invoices/invoice_956.html
```

### Test WhatsApp Sending
1. Go to: `admin/invoice_details.php?orderid=956`
2. Click "Send WhatsApp Bill" button
3. Check if customer receives the invoice

### Test Public Link
```php
// Generate public link:
http://localhost/ITPL/public_invoice.php?t={token}
```

## Current vs New Format

### Before (Old Format)
- Colorful, fancy design
- Large file size
- Many decorative elements
- Emojis and gradients

### After (New Format - Matches Your Image)
- Clean, professional layout
- Black logo box
- Simple tables with borders
- Minimal styling
- Smaller file size
- Print-friendly

## WhatsApp Integration

### Method 1: Send File Directly (Recommended)
```php
sendPDFBillWithFile($mobile, $customerName, $invoiceId);
```
- Sends actual file via WhatsApp
- Customer receives PDF/HTML document
- No link clicking required

### Method 2: Send Secure Link
```php
sendWhatsAppInvoiceDirectLink($mobile, $invoiceId, $customerName);
```
- Sends tokenized link
- Customer clicks to view online
- Can download/print from there

## Customization

### To Change Invoice Design
Edit: `admin/pdf_generator.php`
Function: `generateInvoicePDFForWhatsApp()`

### To Change Company Details
Update the HTML in `pdf_generator.php`:
```php
<h1>C3 Unisex Salon</h1>
<p>Your address here...</p>
<p><strong>Contact No.: Your numbers</strong></p>
```

### To Change Logo
Replace: `c3salon_logo.png` in root directory

## Troubleshooting

### Issue: HTML files sent instead of PDF
**Solution**: Install wkhtmltopdf or use browser print-to-PDF

### Issue: Logo not showing in PDF
**Solution**: Check logo file path in `pdf_generator.php`

### Issue: WhatsApp not receiving file
**Solution**: 
1. Check WhatsApp API logs: `admin/logs/whatsapp_send.log`
2. Verify file is generated: `admin/invoices/`
3. Test with different file formats

### Issue: Customer can't download
**Solution**: Share public link instead: `public_invoice.php?t={token}`

## API Endpoints

### Generate Invoice File
```php
POST admin/pdf_generator.php
createInvoicePDFFile($invoiceId)
Returns: file path
```

### Send via WhatsApp
```php
POST admin/whatsapp_functions.php
sendPDFBillWithFile($mobile, $customerName, $invoiceId)
Returns: success/failure
```

### Public View
```php
GET public_invoice.php?t={token}
Returns: HTML invoice page
```

## Security Features

1. **Tokenized Links**: Invoice IDs are encrypted
2. **No Direct Access**: Can't guess invoice URLs
3. **File Protection**: Invoice files in admin folder
4. **Secure Generation**: No SQL injection vulnerabilities

## Next Steps

1. ✅ Test invoice generation with your data
2. ✅ Verify WhatsApp sending works
3. ⬜ Install wkhtmltopdf (optional, for real PDFs)
4. ⬜ Customize design if needed
5. ⬜ Test with real customers

## Support

For issues or questions:
- Check logs: `admin/logs/whatsapp_send.log`
- Test page: `admin/test_whatsapp_bill.php`
- Invoice details: `admin/invoice_details.php?orderid={id}`
