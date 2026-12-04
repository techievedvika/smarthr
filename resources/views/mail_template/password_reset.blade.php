<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hrorbit Password Reset</title>
</head>
<body style="margin:0;padding:30px;background:#f5f5f5;font-family:Arial,sans-serif;">
    <div style="max-width:550px;margin:auto;background:#ffffff;padding:30px;border-radius:8px;">
        <h2 style="color:#f0592f;">Hrorbit</h2>
        <h3>Password Setup / Reset</h3>
        <p>Hello {{ $name }},</p>
        <p>We received a request to set or reset the password for your Hrorbit account.</p>
        <p>Click the button below to continue:</p>
        <p style="margin:30px 0;">
            <a href="{{ $resetUrl }}" style="background:#f0592f;color:#ffffff;padding:13px 25px;text-decoration:none;border-radius:5px;display:inline-block;">
                Set New Password
            </a>
        </p>
        <p>This link will expire in {{ $expiresIn }} minutes and can only be used once.</p>
        <p>If you did not request this, you can safely ignore this email.</p>
        <hr>
        <p style="font-size:12px;color:#777;">Hrorbit - HR Management System</p>
    </div>
</body>
</html>