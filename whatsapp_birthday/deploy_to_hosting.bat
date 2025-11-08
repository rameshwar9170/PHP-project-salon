@echo off
echo ========================================
echo   WhatsApp Birthday System Deployment
echo ========================================
echo.

echo 1. Creating deployment folder...
if not exist "deployment" mkdir deployment

echo 2. Copying files for hosting...
copy "*.php" "deployment\" >nul
copy "config_hosting.php" "deployment\config.php" >nul

echo 3. Creating logs directory...
if not exist "deployment\logs" mkdir "deployment\logs"

echo 4. Creating .htaccess for security...
echo # Protect logs directory > "deployment\logs\.htaccess"
echo deny from all >> "deployment\logs\.htaccess"

echo 5. Creating hosting instructions...
echo HOSTING DEPLOYMENT INSTRUCTIONS > "deployment\HOSTING_INSTRUCTIONS.txt"
echo ================================== >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo. >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo 1. Upload all files to your hosting public_html folder >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo 2. Edit config.php and update database settings >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo 3. Visit: yourdomain.com/whatsapp_birthday/test_customer_reminders.php >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo 4. Setup cron jobs in cPanel: >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo    - 0 9 * * * /usr/local/bin/php /home/username/public_html/whatsapp_birthday/comprehensive_scheduler.php >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo    - 0 10 * * * /usr/local/bin/php /home/username/public_html/whatsapp_birthday/customer_reminder_scheduler.php >> "deployment\HOSTING_INSTRUCTIONS.txt"
echo 5. Test: yourdomain.com/whatsapp_birthday/comprehensive_scheduler.php?force=true >> "deployment\HOSTING_INSTRUCTIONS.txt"

echo.
echo ✅ Deployment files ready in 'deployment' folder!
echo.
echo Next steps:
echo 1. Upload 'deployment' folder contents to your hosting
echo 2. Edit config.php with your hosting database details
echo 3. Setup cron jobs in cPanel
echo 4. Test the system
echo.
pause
