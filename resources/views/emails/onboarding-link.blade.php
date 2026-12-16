<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; background: #f3f4f6; }
        .container { max-width: 600px; margin: 20px auto; background: white; padding: 30px; border-radius: 12px; }
        .btn { display: inline-block; background: #16a34a; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome {{ $application->name }}!</h2>
        <p>Congratulations! You have been selected for <strong>{{ $application->jobOpening->title ?? 'the position' }}</strong> at HAUS NUO-Pay.</p>
        <p>Please complete your onboarding tasks using the link below:</p>
        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}" class="btn">Start Onboarding</a>
        </p>
        <p>This link is valid for 14 days. Please complete all tasks before it expires.</p>
        <p>Best regards,<br>HR Team</p>
    </div>
</body>
</html>