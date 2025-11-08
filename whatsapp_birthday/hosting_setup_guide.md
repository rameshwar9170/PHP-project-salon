# 🚀 Hosting वर Automatic WhatsApp Messages Setup Guide

## 📋 Pre-Deployment Checklist

### 1. Files तयार करा
सर्व files upload करण्यापूर्वी check करा:
- ✅ `config.php` - Database settings
- ✅ `CustomerReminderService.php`
- ✅ `customer_reminder_scheduler.php`
- ✅ `comprehensive_scheduler.php`
- ✅ `WhatsAppService.php`
- ✅ All other project files

### 2. Database Configuration
`config.php` मध्ये hosting database details update करा:
```php
// Hosting Database Configuration
define('DB_HOST', 'localhost');  // Your hosting DB host
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'your_db_name');
```

## 🌐 Hosting वर Upload केल्यावर Setup

### Step 1: cPanel मध्ये Cron Jobs Setup

#### 📍 cPanel → Advanced → Cron Jobs मध्ये जा

#### 🎂 Birthday Messages (9:00 AM Daily):
```bash
0 9 * * * /usr/local/bin/php /home/yourusername/public_html/whatsapp_birthday/comprehensive_scheduler.php >/dev/null 2>&1
```

#### 📞 Customer Reminders (10:00 AM Daily):
```bash
0 10 * * * /usr/local/bin/php /home/yourusername/public_html/whatsapp_birthday/customer_reminder_scheduler.php >/dev/null 2>&1
```

#### 🔄 किंवा Single Comprehensive Cron (Every Hour):
```bash
0 * * * * /usr/local/bin/php /home/yourusername/public_html/whatsapp_birthday/comprehensive_scheduler.php >/dev/null 2>&1
```

### Step 2: Path Configuration

#### Find PHP Path:
Most hosting providers use:
- `/usr/local/bin/php`
- `/usr/bin/php`
- `/opt/cpanel/ea-php81/root/usr/bin/php` (for specific PHP version)

#### Test PHP Path:
Create test file `test_php_path.php`:
```php
<?php
echo "PHP Path: " . PHP_BINARY . "\n";
echo "Current Time: " . date('Y-m-d H:i:s') . "\n";
?>
```

### Step 3: Verify Setup

#### 🧪 Test URLs (Replace with your domain):
```
https://yourdomain.com/whatsapp_birthday/test_customer_reminders.php
https://yourdomain.com/whatsapp_birthday/customer_reminder_scheduler.php?force=true
https://yourdomain.com/whatsapp_birthday/comprehensive_scheduler.php?force=true
```

## 📊 Monitoring & Logs

### Log Files Location:
```
/home/yourusername/public_html/whatsapp_birthday/logs/
├── customer_reminder.log
├── comprehensive_scheduler.log
└── scheduler.log
```

### Check Logs via cPanel File Manager:
1. Navigate to logs folder
2. Download/view log files
3. Check for SUCCESS/FAILURE entries

## ⚙️ Alternative Hosting Solutions

### 1. Shared Hosting (cPanel):
- Use cron jobs as shown above
- Most reliable method

### 2. VPS/Dedicated Server:
```bash
# Add to system crontab
sudo crontab -e

# Add these lines:
0 9 * * * /usr/bin/php /var/www/html/whatsapp_birthday/comprehensive_scheduler.php
0 10 * * * /usr/bin/php /var/www/html/whatsapp_birthday/customer_reminder_scheduler.php
```

### 3. Cloud Hosting (AWS/DigitalOcean):
```bash
# Create systemd timer or use cron
0 9,10 * * * /usr/bin/php /var/www/whatsapp_birthday/comprehensive_scheduler.php
```

## 🔧 Troubleshooting

### Common Issues:

#### 1. Cron Not Running:
- Check PHP path: `which php` in terminal
- Verify file permissions: `chmod 755 *.php`
- Check cron syntax

#### 2. Database Connection:
- Update `config.php` with hosting DB details
- Test connection via browser first

#### 3. WhatsApp API:
- Ensure API endpoints are accessible from hosting server
- Check firewall/security settings

#### 4. Timezone Issues:
```php
// Add to config.php
date_default_timezone_set('Asia/Kolkata');
```

## 📱 Testing Commands

### Manual Test (via browser):
```
https://yourdomain.com/whatsapp_birthday/comprehensive_scheduler.php?force=true
```

### Check Cron Status:
```bash
# In hosting terminal/SSH
tail -f /var/log/cron
# or
grep CRON /var/log/syslog
```

## 🎯 Final Checklist

- [ ] Files uploaded to hosting
- [ ] Database configured
- [ ] Cron jobs created
- [ ] PHP path verified
- [ ] Test URLs working
- [ ] Logs directory writable
- [ ] WhatsApp API accessible
- [ ] Timezone set correctly

## 📞 Support

If cron jobs don't work:
1. Contact hosting provider for PHP path
2. Ask about cron job limitations
3. Check hosting control panel documentation
4. Consider using hosting-specific scheduling tools

---

**🚀 Once setup, messages will automatically send daily without any manual intervention!**
