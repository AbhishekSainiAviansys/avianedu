<!doctype html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f4f6fb;font-family:Arial,sans-serif;color:#1f2937">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:640px;margin:0 auto;background:#fff;border-radius:12px">
        <tr><td style="padding:28px">
            <p>Dear {{ $enquiry->name }},</p>
            <p style="white-space:pre-line">{{ $enquiry->response_message }}</p>
            <p style="margin-top:28px">Thanks and regards,<br><strong>Support Team</strong></p>
            <div style="--primary:#2563eb;--heading:#1e293b;margin-top:12px">@include('partials.logo', ['class' => 'email-logo'])</div>
            <p style="color:#64748b;font-size:12px">AvianEdu · Aviansys Technologies</p>
        </td></tr>
    </table>
</body>
</html>
