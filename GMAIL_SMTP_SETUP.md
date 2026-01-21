# Gmail SMTP Configuration Guide

This application uses Gmail SMTP to send emails when forms are submitted. Follow these steps to configure it:

## Prerequisites

1. A Gmail account (merakistudios01@gmail.com or your preferred email)
2. App Password enabled for the Gmail account (required for SMTP)

## Step 1: Enable 2-Factor Authentication

1. Go to your Google Account settings: https://myaccount.google.com/
2. Navigate to **Security** > **2-Step Verification**
3. Enable 2-Step Verification if not already enabled

## Step 2: Generate App Password

1. After enabling 2-Step Verification, go to **Security** > **App passwords**
2. Select **Mail** as the app
3. Select **Other (Custom name)** as the device
4. Enter a name like "Meraki Studio Website"
5. Click **Generate**
6. **Copy the 16-character password** (you'll need this for your .env file)

## Step 3: Configure Environment Variables

Add the following to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=merakistudios01@gmail.com
MAIL_PASSWORD=your-app-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=merakistudios01@gmail.com
MAIL_FROM_NAME="Meraki Recording Studio"
MAIL_TO_ADDRESS=merakistudios01@gmail.com
MAIL_TO_NAME="Meraki Recording Studio"
```

**Important Notes:**
- Replace `your-app-password-here` with the 16-character App Password you generated
- Do NOT use your regular Gmail password
- The `MAIL_FROM_ADDRESS` should match your `MAIL_USERNAME`
- `MAIL_TO_ADDRESS` is where form submissions will be sent (notification emails)
- You can set `MAIL_TO_ADDRESS` to a different email than `MAIL_FROM_ADDRESS` if needed

## Step 4: Test Configuration

After configuring, test the email functionality by:
1. Submitting the contact form
2. Submitting the booking form
3. Checking that emails are sent to both the studio and the customer

## Troubleshooting

### Emails not sending?

1. **Check logs**: View `storage/logs/laravel.log` for error messages
2. **Verify App Password**: Make sure you're using an App Password, not your regular password
3. **Check firewall**: Ensure port 587 is not blocked
4. **Verify credentials**: Double-check your MAIL_USERNAME and MAIL_PASSWORD in .env
5. **Clear config cache**: Run `php artisan config:clear`

### "Authentication failed" error?

- Make sure 2-Factor Authentication is enabled
- Verify you're using an App Password (16 characters, no spaces)
- Check that the MAIL_USERNAME matches the account that generated the App Password

### Emails going to spam?

- Check your Gmail spam folder
- Consider setting up SPF and DKIM records for your domain (if using custom domain)
- Use a professional email address

## Security Best Practices

1. **Never commit .env to version control** - It's already in .gitignore
2. **Use App Passwords** - Never use your main Gmail password
3. **Rotate passwords regularly** - Generate new App Passwords periodically
4. **Limit App Password scope** - Only grant necessary permissions

## Additional Information

- The system sends emails automatically when users reach the thank you page
- Two emails are sent per form submission:
  - Notification email to the studio (configured via `MAIL_TO_ADDRESS` in .env)
  - Confirmation email to the customer (using their submitted email address)
- Emails are sent synchronously (blocking) - consider queueing for production use

## Email Configuration Variables

| Variable | Description | Example |
|----------|-------------|---------|
| `MAIL_TO_ADDRESS` | Recipient email for form submissions | merakistudios01@gmail.com |
| `MAIL_TO_NAME` | Recipient name for form submissions | Meraki Recording Studio |
| `MAIL_FROM_ADDRESS` | Sender email address | merakistudios01@gmail.com |
| `MAIL_FROM_NAME` | Sender name | Meraki Recording Studio |
| `MAIL_USERNAME` | Gmail account for SMTP authentication | merakistudios01@gmail.com |
| `MAIL_PASSWORD` | Gmail App Password (16 characters) | xxxx xxxx xxxx xxxx |
