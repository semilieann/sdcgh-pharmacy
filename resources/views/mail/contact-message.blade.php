<!DOCTYPE html>
<html>

<body style="font-family: Helvetica, Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2 style="color: #00466a;">New message from the website</h2>
    <p><strong>Name:</strong> {{ $senderName }}</p>
    <p><strong>Phone:</strong> {{ $senderPhone ?? 'Not given' }}</p>
    <p><strong>Email:</strong> {{ $senderEmail ?? 'Not given' }}</p>
    <p><strong>Message:</strong><br>{!! nl2br(e($body)) !!}</p>
    <p style="color: #888; font-size: 0.9em;">{{ readConfig('site_name') }}</p>
</body>

</html>
