<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Rent Approved</title>
    <style>
        body, table, td, p, h1 {
            margin: 0;
            padding: 0;
        }
        
        @media only screen and (max-width: 620px) {
            .container {
                width: 100% !important;
                max-width: 100% !important;
            }
            
            .content-box {
                width: 100% !important;
                padding: 20px !important;
            }
            
            .outer-padding {
                padding: 20px 10px !important;
            }
            
            h1 {
                font-size: 20px !important;
            }
            
            .description {
                font-size: 13px !important;
                padding: 0 10px !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #1a1d2e;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #1a1d2e;">
        <tr>
            <td class="outer-padding" style="padding: 40px 20px;">
                <table class="container" width="600" cellpadding="0" cellspacing="0" style="margin: 0 auto; max-width: 600px; width: 100%;">
                    <tr>
                        <td align="center">
                            <h1 style="color: #ffffff; font-size: 24px; margin: 0 0 10px 0; font-weight: 600;">Game Rent Approved</h1>
                            
                            <p class="description" style="color: #9ca3af; font-size: 14px; line-height: 1.6; margin: 0 0 20px 0; max-width: 500px;">
                                Your game rental has been successfully approved. Below are your rental details.
                            </p>
                        </td>
                    </tr>
                </table>

                <table class="container content-box" width="600" cellpadding="0" cellspacing="0" style="margin: 0 auto; max-width: 600px; width: 100%; background-color: #252837; border-radius: 10px; padding: 30px;">
                    <tr>
                        <td>
                            <div style="color: #ffffff; font-size: 16px; margin: 0 0 10px; font-weight: 600;">Rental Details</div>
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Order Number :</span> {{ $gameRent->order_number }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Game :</span> {{ $gameRent->game->name ?? '-' }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Quantity :</span> {{ $gameRent->quantity }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Start Date :</span> {{ \Carbon\Carbon::parse($gameRent->start_date)->format('d M Y') }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">End Date :</span> {{ \Carbon\Carbon::parse($gameRent->end_date)->format('d M Y') }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Total Price :</span> Rp {{ number_format($gameRent->price * $gameRent->quantity, 0, ',', '.') }}
                                </div>
                            </table>
                        </td>
                    </tr>
                </table>

                <table class="container" width="600" cellpadding="0" cellspacing="0" style="margin: 20px auto 0; max-width: 600px; width: 100%;">
                    <tr>
                        <td align="center">
                            <p style="color: #6b7280; font-size: 12px; margin: 0;">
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