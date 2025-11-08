# Live Server Setup Guide - Invoice Links

## Issue: Public Invoice Links Not Working on Live Server

The tokenized invoice links (`public_invoice.php?t=...`) work on localhost but fail on live server.

## Common Causes & Solutions

### 1. Path Issues (Most Common)

**Problem**: File paths differ between localhost and live server.

**Solution**: Update `wf_base_url()` function in `admin/whatsapp_functions.php`

```php
function wf_base_url() {
    // OPTION 1: Define your live domain explicitly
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
        // For live server, adjust based on your setup
        // OPTION A: If ITPL is in root: return $protocol . '://' . $host;
        // OPTION B: If ITPL is in subfolder: return $protocol . '://' . $host . '/ITPL';
        return $protocol . '://' . $host;
    }
}
```

**Quick Fix**: Add this to the top of `admin/whatsapp_functions.php`:

```php
// Define your live server URL
define('WF_PUBLIC_BASE_URL', 'https://yourdomain.com');
```

### 2. File Permissions

**Problem**: PHP can't read required files on live server.

**Check**:
```bash
# SSH into your server and run:
ls -la /path/to/ITPL/admin/whatsapp_functions.php
ls -la /path/to/ITPL/db/db.php
```

**Fix**:
```bash
chmod 644 /path/to/ITPL/admin/whatsapp_functions.php
chmod 644 /path/to/ITPL/db/db.php
chmod 755 /path/to/ITPL/admin
```

### 3. PHP Version Differences

**Problem**: Live server has older PHP version.

**Check**: Add to `public_invoice.php` temporarily:
```php
echo "PHP Version: " . phpversion();
```

**Fix**: Ensure live server has PHP 7.0+

### 4. Database Connection Issues

**Problem**: Database credentials differ on live server.

**Check**: Verify `db/db.php` has correct live credentials:
```php
$host = 'localhost'; // or your DB host
$db   = 'your_database_name';
$user = 'your_db_user';
$pass = 'your_db_password';
```

### 5. Token Secret Mismatch

**Problem**: Token generated on one server, decoded on another with different secret.

**Fix**: Ensure `wf_token_secret()` returns the same value on both servers:

```php
function wf_token_secret() {
    // Use a consistent secret across all environments
    return 'itpl-invoice-secret-2025';
}
```

### 6. .htaccess Issues

**Problem**: URL rewriting or PHP settings blocking the script.

**Check**: Look for `.htaccess` file in ITPL root.

**Fix**: Add to `.htaccess` if needed:
```apache
# Allow PHP execution
<Files "public_invoice.php">
    Allow from all
</Files>

# Enable error display (remove after debugging)
php_flag display_errors on
php_value error_reporting E_ALL
```

## Debugging Steps

### Step 1: Test Basic Access

Visit: `https://yourdomain.com/ITPL/debug_invoice_link.php`

This will show:
- ✅ Which files are found
- ✅ Which functions exist
- ✅ Token encoding/decoding test
- ✅ Database connection status
- ✅ Recent invoices with working links

### Step 2: Enable Error Display

Temporarily uncomment in `public_invoice.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Step 3: Check Server Logs

**cPanel**: Go to Error Logs section
**SSH**: 
```bash
tail -f /var/log/apache2/error.log
# or
tail -f /var/log/nginx/error.log
```

### Step 4: Test Token Manually

```php
// Add to top of public_invoice.php temporarily
echo "Token received: " . htmlspecialchars($_GET['t']) . "<br>";
echo "Decoded ID: " . wf_decode_token($_GET['t']) . "<br>";
exit;
```

## Live Server Configuration

### For Shared Hosting (cPanel)

1. **Upload Files**:
   - Upload entire ITPL folder to `public_html/`
   - Or upload to `public_html/ITPL/`

2. **Set Base URL**:
   ```php
   // In admin/whatsapp_functions.php
   define('WF_PUBLIC_BASE_URL', 'https://yourdomain.com/ITPL');
   ```

3. **Database**:
   - Update `db/db.php` with cPanel database credentials
   - Ensure database is imported

4. **Permissions**:
   - Set folders to 755
   - Set files to 644

### For VPS/Dedicated Server

1. **Document Root**:
   ```bash
   # Apache
   /var/www/html/ITPL/
   
   # Nginx
   /usr/share/nginx/html/ITPL/
   ```

2. **Virtual Host Config**:
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/ITPL
       
       <Directory /var/www/html/ITPL>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. **PHP-FPM** (if using Nginx):
   ```nginx
   location ~ \.php$ {
       fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
       fastcgi_index index.php;
       include fastcgi_params;
   }
   ```

## Testing Checklist

- [ ] Visit `debug_invoice_link.php` on live server
- [ ] Check all files exist (green checkmarks)
- [ ] Verify functions are loaded
- [ ] Test token encoding/decoding
- [ ] Check database connection
- [ ] Try generated test links
- [ ] Test with real invoice from WhatsApp
- [ ] Verify on mobile device
- [ ] Check in different browsers

## Quick Fixes

### Fix 1: Hardcode Base URL
```php
// admin/whatsapp_functions.php - Line ~40
function wf_base_url() {
    return 'https://yourdomain.com/ITPL'; // Change this!
}
```

### Fix 2: Simplify Token Validation
```php
// public_invoice.php - Add after line 34
if ($invoiceId === null) {
    // Log for debugging
    file_put_contents(__DIR__ . '/token_errors.log', 
        date('Y-m-d H:i:s') . " - Invalid token: " . $token . "\n", 
        FILE_APPEND
    );
    // Show error...
}
```

### Fix 3: Bypass Token (Temporary Testing Only!)
```php
// public_invoice.php - Replace token decode temporarily
// $invoiceId = wf_decode_token($token);
$invoiceId = 954; // Test with known invoice ID
```

## Support Files

### Debug Page
Upload `debug_invoice_link.php` to your live server and visit it.

### Error Log
Check `token_errors.log` if created.

### Test URLs
```
Debug: https://yourdomain.com/ITPL/debug_invoice_link.php
Invoice: https://yourdomain.com/ITPL/public_invoice.php?t=OTU0LtA1cLbx7tBl
```

## Contact Support

If issues persist:
1. Run debug page and screenshot results
2. Check server error logs
3. Verify database connection
4. Confirm file paths are correct
5. Test with a fresh token generated on live server

## Security Notes

After fixing:
1. Remove or comment out debug code
2. Disable error display
3. Delete `debug_invoice_link.php`
4. Clear any test logs
5. Verify tokens expire appropriately

## Common Error Messages

### "Invalid or Expired Link"
- Token is malformed
- Token secret differs between servers
- Invoice ID doesn't exist

### "Error: whatsapp_functions.php not found"
- File path is wrong
- File permissions issue
- File not uploaded

### "Invoice not found"
- Invoice ID decoded correctly but doesn't exist in database
- Database connection issue
- Wrong database selected

### Blank Page
- PHP error with display_errors off
- Check server error logs
- Enable error display temporarily
