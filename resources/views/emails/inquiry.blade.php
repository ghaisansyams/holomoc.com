<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inquiry</title>
    <style>
        /* Reset styles */
        body, table, td, p, h1 {
            margin: 0;
            padding: 0;
        }
        
        /* Responsive styles */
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
                            <h1 style="color: #ffffff; font-size: 24px; margin: 0 0 10px 0; font-weight: 600;">Product Inquiry</h1>
                            
                            <p class="description" style="color: #9ca3af; font-size: 14px; line-height: 1.6; margin: 0 0 20px 0; max-width: 500px;">
                                You have received a new product inquiry from your website. A potential customer is interested in your products and has submitted their contact information along with their message.
                            </p>
                        </td>
                    </tr>
                </table>

                <table class="container content-box" width="600" cellpadding="0" cellspacing="0" style="margin: 0 auto; max-width: 600px; width: 100%; background-color: #252837; border-radius: 10px; padding: 30px;">
                    <tr>
                        <td>
                            @if(isset($product) && $product)
                                <div style="color: #ffffff; font-size: 16px; margin: 0 0 10px; font-weight: 600;">Product Inquiry</div>
                                <table width="100%" cellpadding="10" cellspacing="0" style="border: 1px solid #374151; border-collapse: collapse; margin-bottom: 30px;">
                                    <tr>
                                        <td style="padding: 10px; border-bottom: 1px solid #374151; border-right: 1px solid #374151; color: #9ca3af; font-size: 14px;">
                                            Product Name
                                        </td>
                                        <td style="padding: 10px; border-bottom: 1px solid #374151; color: #ffffff; font-size: 16px;">
                                            {{ $product->name }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 10px; border-right: 1px solid #374151; color: #9ca3af; font-size: 14px;">
                                            Product Link
                                        </td>
                                        <td style="padding: 10px;">
                                            <a href="{{ route('product-detail', ['section' => $product->category->section->slug, 'category' => $product->category->slug, 'slug' => $product->slug]) }}" style="color: #60a5fa; text-decoration: underline;">View Product</a>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                            
                            <div style="color: #ffffff; font-size: 16px; margin: 0 0 10px; font-weight: 600;">Customer Information</div>
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Name :</span> {{ $customerName }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Email :</span> {{ $customerEmail }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Phone :</span> {{ $customerPhone }}
                                </div>
                                <div style="margin-bottom: 5px; color: #ffffff; font-size: 14px;">
                                    <span style="color: #9ca3af; font-size: 14px;">Message :</span> {{ $customerMessage }}
                                </div>
                            </table>
                        </td>
                    </tr>
                </table>

                <table class="container" width="600" cellpadding="0" cellspacing="0" style="margin: 20px auto 0; max-width: 600px; width: 100%;">
                    <tr>
                        <td align="center">
                            <p style="color: #6b7280; font-size: 12px; margin: 0;">
                                Copyright {{ date('Y') }} Holomoc. All Rights Reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>