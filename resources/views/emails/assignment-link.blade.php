<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .btn { display: inline-block; background: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hello {{ $application->name }},</h2>
        <p>Thank you for applying for <strong>{{ $application->jobOpening->title }}</strong> at HAUS NUO-Pay.</p>
        <p>As the next step, please complete the following assignment:</p>
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}" class="btn">Start Assignment</a>
        </p>
        <p>This link is valid for 7 days. Please complete the assignment before it expires.</p>
        <p>Best regards,<br>HR Team</p>
    </div>
</body>
</html>