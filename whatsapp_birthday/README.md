# WhatsApp Birthday Automation System

This system automatically sends birthday wishes via WhatsApp API at 4:30 PM daily to contacts whose birthday is today.

## Features

- 🎂 **Automatic Birthday Detection**: Checks daily for contacts with birthdays
- 📱 **WhatsApp Integration**: Sends personalized birthday messages via WhatsApp API
- ⏰ **Scheduled Execution**: Runs automatically at 4:30 PM daily
- 🌐 **Web Interface**: Easy-to-use web dashboard to manage contacts
- 📊 **Dashboard**: View today's birthdays, upcoming birthdays, and statistics
- 📝 **Logging**: Complete activity logs for monitoring
- ✅ **Duplicate Prevention**: Ensures no duplicate messages are sent on the same day

## Setup Instructions

### 1. Database Setup
The system will automatically create the required database and tables on first run. Make sure your MySQL server is running.

### 2. Configuration
Edit `config.php` if needed to customize:
- Database connection settings
- WhatsApp API URL (already configured with your endpoint)
- Birthday message template
- Check time (default: 9:00 AM)

### 3. Web Interface Access
Open your browser and go to:
```
http://localhost/ITPL/whatsapp_birthday/
```

### 4. Automatic Scheduling (Windows)

#### Option A: Windows Task Scheduler (Recommended)
1. Run `setup_scheduler.bat` as Administrator
2. This will create a daily task that runs at 9:00 AM

#### Option B: Manual Cron-like Setup
Add this to your Windows Task Scheduler manually:
- **Program**: `php.exe`
- **Arguments**: `"C:\xampp\htdocs\ITPL\whatsapp_birthday\scheduler.php"`
- **Schedule**: Daily at 9:00 AM

### 5. Testing the System

#### Test Individual Messages
1. Go to the web interface
2. Add a contact with today's date as birthday
3. Click the "Send Wish" button to test

#### Test Automatic Scheduler
Visit: `http://localhost/ITPL/whatsapp_birthday/scheduler.php?force=true`

## File Structure

```
whatsapp_birthday/
├── config.php              # Configuration settings
├── ContactManager.php       # Contact management class
├── WhatsAppService.php      # WhatsApp API integration
├── scheduler.php            # Daily birthday checker
├── index.php               # Web dashboard
├── setup_scheduler.bat     # Windows scheduler setup
├── logs/                   # Activity logs
└── README.md              # This file
```

## Usage

### Adding Contacts
1. Open the web interface
2. Fill in the "Add New Contact" form:
   - **Name**: Contact's name
   - **Phone**: Phone number with country code (e.g., 919876543210)
   - **Birthday**: Select the birth date

### Managing Contacts
- **Edit**: Click the edit button next to any contact
- **Delete**: Click the delete button (with confirmation)
- **Send Test Message**: Click the paper plane icon to send a test birthday message

### Monitoring
- Check the **logs/** directory for detailed activity logs
- The dashboard shows statistics and upcoming birthdays
- Today's birthdays are highlighted in red

## WhatsApp API Details

**Your API Endpoint**: `https://webhook.whatapi.in/webhook/68e0ec7e1b9845c02d33595f`

**Message Format**: 
```
Hi {name}, wishing you a fantastic birthday! May your day be filled with joy and celebration.🎉
```

The `{name}` placeholder is automatically replaced with the contact's name.

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Ensure MySQL is running
   - Check database credentials in `config.php`

2. **WhatsApp Messages Not Sending**
   - Verify your WhatsApp API is active
   - Check the logs for error messages
   - Test with the manual "Send Wish" button

3. **Scheduler Not Running**
   - Ensure the Windows Task is created properly
   - Check if PHP is in your system PATH
   - Run the scheduler manually to test

### Manual Testing Commands

```bash
# Test the scheduler manually
php scheduler.php

# Force run regardless of time
php scheduler.php (visit with ?force=true in browser)
```

## Logs

All activities are logged in the `logs/scheduler.log` file:
- Birthday check executions
- Message sending results
- Error messages
- Timing information

## Security Notes

- The system uses prepared statements to prevent SQL injection
- Phone numbers and personal data are stored securely
- API calls use proper error handling
- No sensitive data is exposed in logs

## Support

If you encounter any issues:
1. Check the logs in the `logs/` directory
2. Verify your WhatsApp API is working
3. Ensure all file permissions are correct
4. Test individual components using the web interface

---

**Happy Birthday Automation! 🎉**
