<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password</title>
</head>
<body style="margin:0; padding:0; font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; background-color:#1a1d2e;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#1a1d2e;">
        <tr>
            <td style="padding:40px 20px;">

                <table width="100%" cellpadding="0" cellspacing="0" style="margin:0 auto 20px; max-width:600px;">
                    <tr>
                        <td align="center">
                            <img src="{{ asset('holomoc.png') }}" alt="" style="max-width:140px; height:auto;">
                        </td>
                    </tr>
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" style="margin:0 auto; max-width:600px; background-color:#252837; border-radius:10px; padding:30px; box-sizing:border-box;">
                    <tr>
                        <td align="center">
                            <h1 style="color:#ffffff; font-size:24px; margin:0 0 10px; font-weight:600;">
                                Reset Your Password
                            </h1>

                            <p style="color:#9ca3af; font-size:14px; line-height:1.6; margin:0 0 25px; max-width:480px;">
                                You are receiving this email because we received a password reset request for your account. Click the button below to reset your password.
                            </p>

                            <a href="{{ $url }}"
                               style="display:inline-block; background-color:#6366f1; color:#ffffff; text-decoration:none; padding:12px 26px; border-radius:8px; font-size:14px; font-weight:600; word-break:break-all;">
                                Reset Password
                            </a>
                        </td>
                    </tr>
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px auto 0; max-width:600px;">
                    <tr>
                        <td align="center">
                            <p style="color:#6b7280; font-size:12px; margin:0;">
                                Copyright {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>
</body>
</html>