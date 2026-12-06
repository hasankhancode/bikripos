<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify your email address</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:540px;background-color:#ffffff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;">
                    <tr>
                        <td style="padding:26px 32px;border-bottom:1px solid #e2e8f0;background-color:#0f172a;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="width:42px;vertical-align:middle;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 32 32" fill="none" style="display:block;">
                                            <rect width="32" height="32" rx="7" fill="#059669" />
                                            <path d="M9 8.5C9 7.67157 9.67157 7 10.5 7H21.5C22.3284 7 23 7.67157 23 8.5V24.5L20.5 22.8L18 24.5L16 22.8L14 24.5L11.5 22.8L9 24.5V8.5Z" fill="#FFFFFF" />
                                            <path d="M12.5 12H19.5M12.5 15.5H17.5M12.5 19H15.5" stroke="#059669" stroke-width="2" stroke-linecap="round" />
                                        </svg>
                                    </td>
                                    <td style="padding-left:12px;vertical-align:middle;">
                                        <div style="font-size:20px;font-weight:700;color:#ffffff;letter-spacing:-0.02em;line-height:1.1;">
                                            Bikri<span style="color:#34d399;">POS</span>
                                        </div>
                                        <div style="font-size:11px;font-weight:500;color:#94a3b8;letter-spacing:0.06em;text-transform:uppercase;margin-top:3px;">
                                            Smart Retail &amp; Inventory
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:32px;">
                            <h1 style="margin:0 0 12px;font-size:20px;font-weight:600;line-height:1.3;color:#0f172a;">
                                Verify your email address
                            </h1>

                            <p style="margin:0 0 16px;font-size:15px;line-height:1.6;color:#475569;">
                                Hello {{ $userName }},
                            </p>

                            <p style="margin:0 0 24px;font-size:15px;line-height:1.6;color:#475569;">
                                @if ($shopName)
                                    Thank you for registering <strong style="color:#0f172a;">{{ $shopName }}</strong>. Please confirm your email address to activate your POS workspace and secure your account.
                                @else
                                    Thank you for signing up. Please confirm your email address to activate your POS workspace and secure your account.
                                @endif
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 24px;">
                                <tr>
                                    <td style="border-radius:6px;background-color:#059669;">
                                        <a href="{{ $url }}" target="_blank" style="display:inline-block;padding:12px 24px;font-size:14px;font-weight:600;color:#ffffff;text-decoration:none;">
                                            Verify Email Address
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 8px;font-size:13px;line-height:1.5;color:#64748b;">
                                This verification link will expire in 60 minutes. If you did not create this account, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px;background-color:#f8fafc;border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 6px;font-size:12px;line-height:1.5;color:#64748b;">
                                If the button does not work, copy and paste this link into your browser:
                            </p>
                            <p style="margin:0;font-size:12px;line-height:1.5;word-break:break-all;">
                                <a href="{{ $url }}" style="color:#059669;text-decoration:underline;">{{ $url }}</a>
                            </p>
                        </td>
                    </tr>
                </table>

                <p style="margin:16px 0 0;font-size:12px;color:#94a3b8;">
                    &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
