@echo off
REM Windows Task Scheduler Setup for Dual WhatsApp Birthday Messages
REM This creates TWO scheduled tasks:
REM 1. Birthday Greeting at 9:00 AM
REM 2. Birthday Offer at 9:01 AM

echo Setting up Dual WhatsApp Birthday Scheduler...
echo.

REM Create the first scheduled task for birthday offers (9:00 AM - 1 day before birthday)
echo Creating Birthday OFFER task (9:00 AM - 1 day before birthday)...
schtasks /create /tn "WhatsApp Birthday Offer" /tr "php.exe \"C:\xampp\htdocs\ITPL\whatsapp_birthday\birthday_offer_scheduler.php\"" /sc daily /st 09:00 /f

if %errorlevel% equ 0 (
    echo ✅ Birthday OFFER task created successfully!
) else (
    echo ❌ Failed to create Birthday OFFER task
)

echo.

REM Create the second scheduled task for birthday greetings (9:00 AM - on birthday day)
echo Creating Birthday GREETING task (9:00 AM - on birthday day)...
schtasks /create /tn "WhatsApp Birthday Greeting" /tr "php.exe \"C:\xampp\htdocs\ITPL\whatsapp_birthday\birthday_greeting_scheduler.php\"" /sc daily /st 09:00 /f

if %errorlevel% equ 0 (
    echo ✅ Birthday GREETING task created successfully!
) else (
    echo ❌ Failed to create Birthday GREETING task
)

echo.
echo ========================================
echo DUAL BIRTHDAY AUTOMATION SETUP COMPLETE
echo ========================================
echo.
echo 📅 Daily Schedule:
echo   9:00 AM - Birthday Offer Messages (1 day BEFORE birthday)
echo   9:00 AM - Birthday Greeting Messages (ON birthday day)
echo.
echo 👥 Covers ALL users:
echo   - Employees
echo   - Customers  
echo   - Appointment Users
echo.
echo 🔧 Manual Testing:
echo   Offer (tomorrow's birthdays):    http://localhost/ITPL/whatsapp_birthday/birthday_offer_scheduler.php?force=offer
echo   Greeting (today's birthdays):    http://localhost/ITPL/whatsapp_birthday/birthday_greeting_scheduler.php?force=greeting
echo.
echo 📊 Test Dashboard: http://localhost/ITPL/whatsapp_birthday/birthday_test_anytime.php
echo.

pause
