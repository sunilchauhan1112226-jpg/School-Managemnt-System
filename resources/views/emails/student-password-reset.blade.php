<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <title>Reset Your Password | EWPES Student Portal</title>
</head>
<body style="margin:0; padding:0; background-color:#1c84ff; font-family:Arial, Helvetica, sans-serif; -webkit-text-size-adjust:100%; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="width:100%; background-color:#1c84ff; padding:40px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="width:100%; max-width:560px; background:#ffffff; border-radius:8px; overflow:hidden; border-collapse:collapse; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
                    <tr>
                        <td style="padding:28px 40px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="vertical-align:middle;">
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="vertical-align:middle;">
                                                    <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES Logo" width="76" style="display:block; width:76px; max-width:100%; height:auto; border:0;">
                                                </td>
                                                <td style="padding-left:12px; vertical-align:middle; color:#1a1a1a; font-size:18px; font-weight:600;">EWPES</td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" style="font-size:11px; color:#999999; line-height:1.5;">
                                        {{ date('d M Y') }}<br>
                                        {{ date('h:i A') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px 20px;">
                            <h1 style="margin:0; font-size:26px; font-weight:600; color:#1a1a1a; line-height:1.3;">
                                Reset your<br>password, {{ $student->first_name }}.
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f8ff; border-radius:6px;">
                                <tr>
                                    <td style="padding:26px 30px; color:#4a5568; font-size:15px; line-height:1.65;">
                                        <p style="margin:0 0 16px;">
                                            We received a request to reset the password for your EWPES Student Portal account.
                                        </p>
                                        <p style="margin:0 0 18px;">
                                            Use the secure link below to choose a new password. It expires in
                                            <strong style="color:#1a1a1a;">60 minutes</strong>.
                                        </p>
                                        <p style="margin:0; font-size:12px; font-weight:bold; text-transform:uppercase; color:#718096; letter-spacing:0.5px;">Student ID</p>
                                        <p style="margin:4px 0 0; font-size:16px; font-weight:600; color:#1a1a1a;">{{ $student->student_id }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:30px 40px 24px;">
                            <p style="margin:0 0 18px; font-size:17px; font-weight:600; color:#1a1a1a;">Ready to secure your account?</p>
                            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}" style="background:#1c84ff; color:#ffffff; padding:14px 0; border-radius:4px; text-decoration:none; font-weight:600; display:block; text-align:center; font-size:14px; letter-spacing:0.3px; text-transform:uppercase;">Reset My Password</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 40px 28px;">
                            <p style="font-size:13px; color:#718096; line-height:1.6; margin:0 0 8px;">If the button doesn’t work, copy and paste this link into your browser:</p>
                            <p style="font-size:13px; line-height:1.6; margin:0; word-break:break-all;">
                                <a href="{{ $resetUrl }}" style="color:#1c84ff; text-decoration:underline;">{{ $resetUrl }}</a>
                            </p>
                            <p style="font-size:13px; color:#718096; line-height:1.6; margin:18px 0 0;">If you didn’t request a reset, ignore this email—your password won’t change. You still sign in using your Student ID.</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#f7f9fa" style="padding:24px 40px; text-align:center; border-top:1px solid #edf2f7;">
                            <p style="font-size:12px; color:#718096; margin:0;">&copy; {{ date('Y') }} EWPES Student Portal. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
