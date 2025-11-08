@echo off
REM Windows Task Scheduler Setup for WhatsApp Birthday System
REM Run this batch file as Administrator to set up automatic daily execution

echo Setting up WhatsApp Birthday Scheduler...

REM Create the scheduled task
schtasks /create /tn "WhatsApp Comprehensive Birthday Scheduler" /tr "php.exe \"C:\xampp\htdocs\ITPL\whatsapp_birthday\comprehensive_scheduler.php\"" /sc daily /st 09:00 /f

if %errorlevel% equ 0 (
    echo SUCCESS: Comprehensive Birthday Scheduler created successfully!
    echo The birthday checker will run daily at 9:00 AM for ALL users
    echo.
    echo To manually run the scheduler, use:
    echo php "C:\xampp\htdocs\ITPL\whatsapp_birthday\comprehensive_scheduler.php"
    echo.
    echo Or visit: http://localhost/ITPL/whatsapp_birthday/comprehensive_scheduler.php?force=true
) else (
    echo ERROR: Failed to create scheduled task
    echo Please run this batch file as Administrator
)

pause
