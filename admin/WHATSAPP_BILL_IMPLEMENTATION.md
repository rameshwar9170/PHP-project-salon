# WhatsApp PDF Bill Implementation

## Overview
This implementation allows automatic sending of invoice PDFs via WhatsApp when an invoice is created, using the webhook.whatapi.in API.

## Files Created/Modified

### 1. **generate_invoice_pdf.php** (NEW)
- Generates a printable PDF version of the invoice
- Can be viewed in browser or printed
- URL format: `generate_invoice_pdf.php?orderid={invoice_id}`
- Displays customer details, services, products, and totals

### 2. **whatsapp_functions.php** (MODIFIED)
- Added new function: `sendPDFBill($mobile, $customerName, $invoiceId)`
- Sends WhatsApp message with PDF bill attachment
- API endpoint: `https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf`
- Message format: `pdfbill,{customerName},{invoiceId}`

### 3. **invoice.php** (MODIFIED)
- Automatically sends WhatsApp bill after invoice creation
- Redirects to invoice details page after successful creation
- Shows alert with invoice ID

### 4. **invoice_details.php** (MODIFIED)
- Added "Send WhatsApp Bill" button
- Added "View PDF" button to preview invoice
- Allows manual resending of WhatsApp bills

### 5. **test_whatsapp_bill.php** (NEW)
- Test page to verify WhatsApp API integration
- Shows recent invoices with send options
- Displays API response details
- URL: `admin/test_whatsapp_bill.php`

## How It Works

### Automatic Flow (When Creating Invoice)
1. User creates invoice in `invoice.php`
2. Invoice is saved to database
3. `sendPDFBill()` function is called automatically
4. WhatsApp API sends bill to customer's mobile
5. User is redirected to invoice details page

### Manual Flow (From Invoice Details)
1. User opens `invoice_details.php?orderid={id}`
2. Clicks "Send WhatsApp Bill" button
3. Bill is sent via WhatsApp API
4. Success/error message is displayed

## API Configuration

### Current API Endpoint
```
https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf
```

### API Call Format
```
?number=91{mobile}&message=pdfbill,{customerName},{invoiceId}
```

### Example
```
https://webhook.whatapi.in/webhook/68e0f17a1b9845c02d3360cf?number=918421980796&message=pdfbill,John%20Doe,123
```

## IMPORTANT: API Provider Configuration Required

⚠️ **CRITICAL**: The WhatsApp API provider needs to configure the "pdfbill" template on their end.

### What to Request from API Provider

The current implementation calls the API with the format shown above, but the API provider needs to:

1. **Configure the "pdfbill" template** to accept dynamic parameters
2. **Enable PDF attachment support** for this template
3. **Set up the template** to fetch the PDF from your server

### Two Possible Approaches

#### Approach 1: API Provider Fetches PDF (RECOMMENDED)
Ask the API provider to configure the template to:
- Accept PDF URL as parameter
- Fetch PDF from: `http://yoursite.com/ITPL/admin/generate_invoice_pdf.php?orderid={invoiceId}`
- Attach PDF to WhatsApp message

**Required API Format:**
```
?number=91{mobile}&message=pdfbill,{name}&pdf_url={your_pdf_url}
```

#### Approach 2: Pre-configured Template
If the API provider has a fixed template:
- They need to know your PDF URL format
- They configure it on their side
- Your code just triggers the send with customer details

### Contact Your API Provider

Send them the `API_PROVIDER_REQUEST.txt` file which contains:
- Detailed explanation of requirements
- Current webhook ID: `68e0f17a1b9845c02d3360cf`
- Expected behavior
- Business requirements

## Testing

### Step 1: Test PDF Generation
1. Open: `http://localhost/ITPL/admin/generate_invoice_pdf.php?orderid=1`
2. Verify invoice displays correctly
3. Try printing to PDF

### Step 2: Test WhatsApp API
1. Open: `http://localhost/ITPL/admin/test_whatsapp_bill.php`
2. Review API response
3. Check if HTTP code is 200
4. Verify no errors

### Step 3: Test from Invoice Creation
1. Create a new invoice
2. Check if WhatsApp message is sent
3. Verify customer receives the bill

### Step 4: Test Manual Send
1. Go to invoice details page
2. Click "Send WhatsApp Bill"
3. Verify message is sent

## Troubleshooting

### Issue: API returns 200 but no message received
**Solution**: Contact API provider to configure "pdfbill" template

### Issue: PDF not displaying correctly
**Solution**: Check database connection and invoice data

### Issue: Mobile number format error
**Solution**: Ensure mobile numbers are stored without country code (91 is added automatically)

### Issue: WhatsApp API timeout
**Solution**: Check internet connection and API endpoint availability

## Code Functions

### sendPDFBill($mobile, $customerName, $invoiceId)
**Parameters:**
- `$mobile` - Customer mobile number (without country code)
- `$customerName` - Customer full name
- `$invoiceId` - Invoice ID (optional)

**Returns:**
```php
array(
    'success' => true/false,
    'response' => 'API response',
    'url' => 'Called URL',
    'error' => 'Error message if any',
    'http_code' => 200
)
```

## Database Tables Used
- `invoice` - Invoice details
- `customer_master` - Customer information
- `invoiceservices` - Services in invoice
- `invoiceproducts` - Products in invoice
- `service_master` - Service details
- `product_master` - Product details

## Security Notes
1. Mobile numbers are validated before sending
2. Invoice IDs are verified against database
3. Customer data is sanitized
4. API calls use HTTPS

## Future Enhancements
1. Add PDF attachment upload to API
2. Store WhatsApp send status in database
3. Add retry mechanism for failed sends
4. Create WhatsApp send log table
5. Add bulk invoice sending feature

## Support
For issues or questions:
1. Check `test_whatsapp_bill.php` for diagnostics
2. Review API provider documentation
3. Check server error logs
4. Verify database connections

## License
Internal use for C3 Unisex Salon

---
**Last Updated:** October 2025
**Version:** 1.0
