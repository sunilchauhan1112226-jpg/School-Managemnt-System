<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Approved</title>
</head>

<body style="margin:0; padding:0; background-color:#1c84ff; font-family:Arial, Helvetica, sans-serif;-webkit-font-smoothing:antialiased;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#1c84ff; padding:40px 10px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; border-collapse:collapse; box-shadow:0 4px 16px rgba(0,0,0,0.06);">

                    <!-- Header Section with Brand and Date Layout -->
                    <tr>
                        <td style="padding:32px 40px 24px 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="font-size:18px; font-weight:600; color:#1a1a1a;">
                                        <img src="{{ asset('build/assets/ewpes-logo.png') }}" alt="EWPES" width="120" style="display:block; width:120px; max-width:100%; height:auto; border:0;">
                                    </td>
                                    <td align="right" style="font-size:11px; color:#999999; line-height:1.4;">
                                        {{ date('d M Y') }}<br>
                                        {{ date('h:i A') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Headline Block mimicking the reference layout -->
                    <tr>
                        <td style="padding:0 40px 20px 40px;">
                            <h1 style="margin:0; font-size:26px; font-weight:600; color:#1a1a1a; line-height:1.3;">
                                Welcome,<br>{{ $student->first_name }}!
                            </h1>
                        </td>
                    </tr>

                    <!-- Speech-bubble style Content Container with Lock Icon Layout -->
                    <tr>
                        <td style="padding:0 40px;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f8ff; border-radius:6px; position:relative;">
                                <tr>
                                    <td style="padding:30px; color:#4a5568; font-size:15px; line-height:1.6;">
                                        <!-- Main Text -->
                                        <p style="margin:0 0 16px 0; font-weight:400;">
                                            Your account request has been approved. You can now sign in to the student portal using the credentials below.
                                        </p>

                                        <!-- Credentials Area -->
                                        <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;">
                                            <tr>
                                                <td style="padding-bottom:12px;">
                                                    <span style="font-size:12px; font-weight:bold; text-transform:uppercase; color:#718096; letter-spacing:0.5px;">Student ID</span>
                                                    <div style="font-size:16px; font-weight:600; color:#1a1a1a; margin-top:4px;">{{ $student->student_id }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <span style="font-size:12px; font-weight:bold; text-transform:uppercase; color:#718096; letter-spacing:0.5px;">Temporary Password</span>
                                                    <div style="font-size:18px; font-weight:600; color:#1a1a1a; font-family:Consolas, monospace; letter-spacing:1px; margin-top:4px;">{{ $plainPassword }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <!-- Padlock Artwork Alignment Column -->
                                    <td width="110" valign="bottom" align="right" style="padding-right:24px; padding-bottom:20px;">
                                        <!-- Minimal Padlock Vector/CSS representation -->
                                        <table cellpadding="0" cellspacing="0" align="right">
                                            <tr>
                                                <td align="center" style="padding-bottom:4px;">
                                                    <span style="color:#ffb800; font-size:12px; letter-spacing:2px;">••••</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td align="center">
                                                    <table cellpadding="0" cellspacing="0" width="46" style="border-collapse:collapse;">
                                                        <tr>
                                                            <td align="center">
                                                                <div style="width:28px; height:18px; border:4px solid #1c84ff; border-bottom:none; border-top-left-radius:14px; border-top-right-radius:14px;"></div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td bgcolor="#ffb800" height="32" style="border-radius:2px; text-align:center; vertical-align:middle;">
                                                                <div style="width:6px; height:6px; background:#1a1a1a; border-radius:50%; margin:0 auto;"></div>
                                                                <div style="width:2px; height:6px; background:#1a1a1a; margin:0 auto;"></div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Call To Action Text & Button Section -->
                    <tr>
                        <td align="center" style="padding:32px 40px 24px 40px;">
                            <p style="margin:0 0 20px 0; font-size:18px; font-weight:600; color:#1a1a1a;">
                                Click below to sign in today.
                            </p>
                            <table cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('student.login') }}" style="background:#1c84ff; color:#ffffff; padding:14px 0; border-radius:4px; text-decoration:none; font-weight:600; display:block; text-align:center; font-size:14px; letter-spacing:0.3px; text-transform:uppercase;">
                                            Sign In to Student Portal
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Context Note -->
                    <tr>
                        <td style="padding:0 40px 32px 40px; text-align:center;">
                            <p style="font-size:13px; color:#718096; line-height:1.5; margin:0;">
                                You sign in with your Student ID. Your email is only used for password resets and school communication. Keep your password private.
                            </p>
                        </td>
                    </tr>

                    <!-- Image-Accurate Split Footer Elements -->
                    <tr>
                        <td bgcolor="#f7f9fa" style="padding:32px 40px; text-align:center; border-top:1px solid #edf2f7;">
                            <p style="font-size:12px; color:#718096; margin:0 0 12px 0;">
                                &copy; {{ date('Y') }} EWPES. All Rights Reserved.
                            </p>
                            <p style="font-size:12px; color:#718096; margin:0; line-height:1.8;">
                                <a href="#" style="color:#1c84ff; text-decoration:none; margin:0 6px;">Privacy policy</a> &bull;
                                <a href="#" style="color:#1c84ff; text-decoration:none; margin:0 6px;">Unsubscribe</a> &bull;
                                <a href="#" style="color:#1c84ff; text-decoration:none; margin:0 6px;">Terms of Service</a>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
