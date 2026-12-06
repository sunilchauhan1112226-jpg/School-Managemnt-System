<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Your Password</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f4f6; font-family:Arial, Helvetica, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f3f4f6; padding:30px 0;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden;">

                    <tr>
                        <td style="background:#1d4ed8; padding:24px; text-align:center; color:#ffffff;">
                            <h1 style="margin:0; font-size:22px;">Password Reset Request</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px; color:#374151; font-size:15px; line-height:1.6;">
                            <p style="margin-top:0;">
                                Hello {{ $student->first_name }},
                            </p>

                            <p>
                                We received a request to reset the password for your EWPES Student Portal account
                                (<strong>{{ $student->student_id }}</strong>).
                            </p>

                            <p>
                                Click the button below to choose a new password. This link expires in
                                <strong>60 minutes</strong>.
                            </p>

                            <p style="text-align:center; margin:28px 0;">
                                <a href="{{ $resetUrl }}"
                                   style="background:#1d4ed8; color:#ffffff; padding:12px 28px; border-radius:6px; text-decoration:none; font-weight:bold; display:inline-block;">
                                    Reset My Password
                                </a>
                            </p>

                            <p style="font-size:13px; color:#6b7280;">
                                If the button doesn't work, copy and paste this link into your browser:
                                <br>
                                <span style="word-break:break-all; color:#1d4ed8;">{{ $resetUrl }}</span>
                            </p>

                            <hr style="border:none; border-top:1px solid #e5e7eb; margin:24px 0;">

                            <p style="font-size:13px; color:#6b7280; margin-bottom:0;">
                                If you didn't request this, you can safely ignore this email — your password won't
                                change. Your login still uses your Student ID.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>