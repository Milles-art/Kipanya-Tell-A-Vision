<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f6f4ee;font-family:Arial,Helvetica,sans-serif;color:#221c17;">
    <table role="presentation" width="100%" style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #e6dccb;border-radius:8px;">
        <tr>
            <td style="padding:24px;">
                <h1 style="margin:0 0 4px;font-size:18px;">New contact message</h1>
                <p style="margin:0 0 16px;color:#7a6f63;font-size:13px;">{{ $inquiry['topic'] }} · {{ now()->format('M j, Y H:i') }}</p>
                <p style="margin:0;font-size:13px;">
                    <strong>{{ $inquiry['name'] }}</strong>
                    &lt;{{ $inquiry['email'] }}&gt;
                </p>
                <hr style="border:none;border-top:1px solid #e6dccb;margin:16px 0;">
                <p style="white-space:pre-line;font-size:14px;line-height:1.5;margin:0;">{{ $inquiry['message'] }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
