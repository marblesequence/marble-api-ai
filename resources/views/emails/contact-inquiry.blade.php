<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>New Contact Inquiry</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1a2420; line-height: 1.5; max-width: 600px; margin: 0 auto; padding: 24px;">
    <h2 style="color: #146553; margin-bottom: 8px;">New MarbleSequence Enterprise Inquiry</h2>
    <p style="margin-top: 0; color: #4a5550;">Submitted via marblesequence.com</p>
    <table style="width: 100%; border-collapse: collapse; margin-top: 16px;">
        <tr><td style="padding: 8px 0; font-weight: bold; width: 140px;">Name</td><td style="padding: 8px 0;">{{ $inquiry->name }}</td></tr>
        <tr><td style="padding: 8px 0; font-weight: bold;">Email</td><td style="padding: 8px 0;">{{ $inquiry->email }}</td></tr>
        <tr><td style="padding: 8px 0; font-weight: bold;">Company</td><td style="padding: 8px 0;">{{ $inquiry->company ?: 'N/A' }}</td></tr>
        <tr><td style="padding: 8px 0; font-weight: bold;">Role</td><td style="padding: 8px 0;">{{ $inquiry->role ?: 'N/A' }}</td></tr>
        <tr><td style="padding: 8px 0; font-weight: bold;">Plan Interest</td><td style="padding: 8px 0;">{{ ucfirst($inquiry->plan_interest ?: 'general') }}</td></tr>
        <tr><td style="padding: 8px 0; font-weight: bold;">Regional Office</td><td style="padding: 8px 0;">{{ $inquiry->office === 'sri_lanka' ? 'Kandy, Sri Lanka' : 'San Francisco, USA' }}</td></tr>
    </table>
    <div style="margin-top: 16px; padding: 14px; background: #f4f6f5; border-left: 3px solid #187f65;">
        <p style="margin: 0; font-weight: bold;">Message</p>
        <p style="margin: 6px 0 0; white-space: pre-line;">{{ $inquiry->message }}</p>
    </div>
</body>
</html>
