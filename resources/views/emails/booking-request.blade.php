<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isConfirmation ? 'Booking Request Received' : 'New Booking Request' }}</title>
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
            <h2>Thank You for Your Booking Request!</h2>
            <p>Dear {{ $formData['name'] }},</p>
            <p>We have received your booking request and will get back to you within 24-48 hours.</p>
        @else
            <h2>New Booking Request Received</h2>
            <p>A new booking request has been submitted through the website.</p>
        @endif

        <div class="info-box">
            <h3 style="margin-top: 0;">Booking Details</h3>
            <div class="info-row">
                <span class="label">Name:</span> {{ $formData['name'] }}
            </div>
            <div class="info-row">
                <span class="label">Email:</span> {{ $formData['email'] }}
            </div>
            <div class="info-row">
                <span class="label">Phone:</span> {{ $formData['phone'] }}
            </div>
            <div class="info-row">
                <span class="label">Service Type:</span> {{ ucfirst(str_replace('-', ' ', $formData['service'])) }}
            </div>
            <div class="info-row">
                <span class="label">Preferred Date:</span> {{ \Carbon\Carbon::parse($formData['date'])->format('F d, Y') }}
            </div>
            @if(!empty($formData['message']))
            <div class="info-row">
                <span class="label">Additional Details:</span><br>
                {{ $formData['message'] }}
            </div>
            @endif
        </div>

        @if($isConfirmation)
            <p>Our team will contact you shortly to confirm your booking details.</p>
            <p>If you have any immediate questions, please feel free to contact us:</p>
            <ul>
                <li>Phone: +91 9554337440 / +91 9451080021</li>
                <li>Email: {{ config('mail.to.address') }}</li>
            </ul>
        @else
            <p>Please contact the customer to confirm the booking availability.</p>
        @endif
    </div>

    <div class="footer">
        <p>&copy; {{ date('Y') }} Meraki Recording Studio. All rights reserved.</p>
        <p>B98 Basement, Sarvodaya Enclave, New Delhi - 110017</p>
    </div>
</body>
</html>
