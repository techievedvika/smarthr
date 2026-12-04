```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Hrorbit Email</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f5f7;font-family:Arial,Helvetica,sans-serif;color:#21211f;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f4f5f7;padding:35px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td align="center" style="background-color:#21211f;padding:28px 20px;">
                            <h1 style="margin:0;color:#ffffff;font-size:30px;font-weight:700;">Hrorbit</h1>
                            <p style="margin:8px 0 0;color:#e5e5e5;font-size:14px;">Simplify HR. Empower Your People.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:35px 30px;">
                            <h2 style="margin:0 0 20px;color:#21211f;font-size:24px;">Verify Your Email Address</h2>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;">Hello {{ $name }},</p>
                            <p style="margin:0 0 16px;font-size:15px;line-height:1.7;">Thank you for registering your company with Hrorbit. Please verify your email address to activate your account.</p>
                            <p style="margin:0 0 25px;font-size:15px;line-height:1.7;"><strong>Registered email:</strong> {{ $email }}</p>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin:0 auto 25px;">
                                <tr>
                                    <td align="center" bgcolor="#F0592F" style="border-radius:6px;">
                                        <a href="{{ $verificationUrl }}" target="_blank" style="display:inline-block;padding:14px 28px;color:#ffffff;text-decoration:none;font-size:15px;font-weight:700;border-radius:6px;">Verify Email Address</a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 12px;font-size:14px;line-height:1.7;color:#555555;">This verification link will expire in <strong>30 minutes</strong>.</p>
                            <p style="margin:0 0 12px;font-size:14px;line-height:1.7;color:#555555;">If the button does not work, copy and paste this link into your browser:</p>
                            <p style="margin:0 0 24px;font-size:13px;line-height:1.7;word-break:break-all;">
                                <a href="{{ $verificationUrl }}" target="_blank" style="color:#C0222F;">{{ $verificationUrl }}</a>
                            </p>
                            <p style="margin:0;font-size:14px;line-height:1.7;color:#555555;">If you did not create a Hrorbit account, you can ignore this email.</p>
                            <p style="margin:25px 0 0;font-size:15px;line-height:1.7;">Regards,<br><strong>Team Hrorbit</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background-color:#f9f9f9;padding:18px 20px;border-top:1px solid #eeeeee;">
                            <p style="margin:0;color:#777777;font-size:12px;line-height:1.7;">This is an automated email. Please do not reply to this message.</p>
                            <p style="margin:5px 0 0;color:#999999;font-size:12px;">&copy; {{ date('Y') }} Hrorbit. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
```