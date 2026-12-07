<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $heading }}</title>
</head>

<body
    style="margin: 0; padding: 24px; background-color: #F4F7FB; font-family: Arial, Helvetica, sans-serif; color: #0F172A;">
    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width: 580px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; border: 1px solid #DBEAFE; overflow: hidden;">
        <!-- Header Banner -->
        <tr>
            <td
                style="background: linear-gradient(135deg, #0F294A 0%, #1D4ED8 100%); padding: 24px 28px; color: #FFFFFF;">
                <div
                    style="font-size: 11px; font-weight: 700; letter-spacing: 1px; color: #93C5FD; text-transform: uppercase;">
                    ROCKLIZ SOLUTION DIGITAL CRM
                </div>
                <h2 style="margin: 6px 0 0 0; font-size: 20px; font-weight: 800; color: #FFFFFF;">
                    {{ $heading }}
                </h2>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding: 26px 28px;">
                <p style="margin: 0 0 14px 0; font-size: 14px; color: #334155;">
                    Hi <strong>{{ $recipientName }}</strong>,
                </p>

                <span
                    style="display: inline-block; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; margin-bottom: 12px;">
                    {{ $badgeText }}
                </span>

                <h3 style="margin: 4px 0 16px 0; font-size: 18px; color: #0F294A;">
                    {{ $itemTitle }}
                </h3>

                <!-- Details Box -->
                <table width="100%" cellpadding="0" cellspacing="0"
                    style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 14px 16px; margin-bottom: 22px;">
                    @foreach($details as $label => $value)
                        <tr>
                            <td style="padding: 6px 0; font-size: 13px; color: #64748B; width: 38%;">
                                {{ $label }}:
                            </td>
                            <td style="padding: 6px 0; font-size: 13px; font-weight: 700; color: #0F294A;">
                                {{ $value }}
                            </td>
                        </tr>
                    @endforeach
                </table>

                <!-- Direct Action Button -->
                <div style="text-align: center; margin: 24px 0 10px 0;">
                    <a href="{{ $actionUrl }}"
                        style="display: inline-block; background: #1D4ED8; color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 26px; border-radius: 10px;">
                        {{ $actionLabel }} &rarr;
                    </a>
                </div>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td
                style="background: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 14px 28px; text-align: center; font-size: 11.5px; color: #64748B;">
                This is an automated notification from Rockliz Solution Digital CRM.
            </td>
        </tr>
    </table>
</body>

</html>