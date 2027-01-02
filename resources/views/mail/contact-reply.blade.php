<!DOCTYPE html>
<html>

<body style="font-family: Helvetica, Arial, sans-serif; font-size: 16px; color: #333; line-height: 1.6;">
    <p>Hi {{ $question->name }},</p>
    <p>{!! nl2br(e($reply)) !!}</p>
    <p>{{ \App\Mail\ContactMessageReply::HOSPITAL }}<br>{{ readConfig('contact_phone') }}</p>
    <div style="margin-top: 24px; padding-left: 12px; border-left: 3px solid #ddd; color: #666;">
        <p>Your message on {{ $question->created_at->format('M d, Y') }}:<br>{!! nl2br(e($question->message)) !!}</p>
    </div>
</body>

</html>
