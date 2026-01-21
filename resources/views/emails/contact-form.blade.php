<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isConfirmation ? 'Message Received' : 'New Contact Form Submission' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #000;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .content {
            background-color: #f9f9f9;
            padding: 30px;
            border: 1px solid #ddd;
        }
        .info-box {
            background-color: #fff;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #000;
        }
        .info-row {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #000;
        }
        .message-box {
            background-color: #fff;
            padding: 15px;
            margin: 20px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin: 0; font-family: 'Georgia', serif;">MERAKI</h1>
        <p style="margin: 5px 0 0 0;">Recording Studio</p>
    </div>

    <div class="content">
        @if($isConfirmation)
            <h2>Thank You for Contacting Us!</h2>
            <p>Dear {{ $formData['name'] }},</p>
            <p>We have received your message and will get back to you within 24-48 hours.</p>
        @else
            <h2>New Contact Form Submission</h2>
            <p>A new message has been submitted through the website contact form.</p>
        @endif

        <div class="info-box">
            <h3 style="margin-top: 0;">Contact Information</h3>
            <div class="info-row">
                <span class="label">Name:</span> {{ $formData['name'] }}
            </div>
            <div class="info-row">
                <span class="label">Email:</span> {{ $formData['email'] }}
            </div>
            @if(!empty($formData['phone']))
            <div class="info-row">
                <span class="label">Phone:</span> {{ $formData['phone'] }}
            </div>
            @endif
            <div class="info-row">
                <span class="label">Subject:</span> {{ $formData['subject'] }}
            </div>
        </div>

        <div class="message-box">
            <span class="label">Message:</span>
            <p style="margin-top: 10px; white-space: pre-wrap;">{{ $formData['message'] }}</p>
        </div>

        @if($isConfirmation)
            <p>Our team will review your message and respond as soon as possible.</p>
            <p>If you have any immediate questions, please feel free to contact us:</p>
            <ul>
                <li>Phone: +91 9554337440 / +91 9451080021</li>
                <li>Email: {{ config('mail.to.address') }}</li>
            </ul>
        @else
            <p>Please respond to the customer at your earliest convenience.</p>
        @endif
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} Meraki Recording Studio. All rights reserved.</p>
        <p>B98 Basement, Sarvodaya Enclave, New Delhi - 110017</p>
    </div>
</body>
</html>
