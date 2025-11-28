<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Application Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h1 style="color: #2563eb; margin: 0 0 10px 0;">Application Status Update</h1>
        <p style="margin: 0; color: #666;">Reference Number: <strong>{{ $referenceNumber }}</strong></p>
    </div>

    <p>Dear {{ $customerName }},</p>

    <p>The status of your vehicle registration application has been updated.</p>

    <div style="background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin: 0 0 10px 0; color: #1e40af;">Status Change</h3>
        <p style="margin: 5px 0;"><strong>Previous Status:</strong> {{ $oldStatus }}</p>
        <p style="margin: 5px 0;"><strong>New Status:</strong> {{ $newStatus }}</p>
    </div>

    @if($notes)
    <div style="background: #fef3c7; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin: 0 0 10px 0; color: #92400e;">Notes from Processor</h3>
        <p style="margin: 0;">{{ $notes }}</p>
    </div>
    @endif

    @if($newStatus === 'Completed')
    <div style="background: #d1fae5; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin: 0 0 10px 0; color: #065f46;">Congratulations!</h3>
        <p style="margin: 0;">Your application has been completed successfully. Please log in to your account for further details.</p>
    </div>
    @elseif($newStatus === 'Rejected')
    <div style="background: #fee2e2; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin: 0 0 10px 0; color: #991b1b;">Action Required</h3>
        <p style="margin: 0;">Your application has been rejected. Please review the notes above and contact support if you have questions.</p>
    </div>
    @elseif($newStatus === 'Under Review')
    <p>Your application is now being reviewed by our document processor. You will be notified once the review is complete.</p>
    @elseif($newStatus === 'Verified')
    <p>Your documents have been verified. Your application is now being processed for completion.</p>
    @endif

    <p>You can track your application status anytime by logging into your account.</p>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
        <p style="color: #666; font-size: 14px;">
            If you have any questions, please contact our support team.<br>
            Thank you for using RTO Tool.
        </p>
    </div>
</body>
</html>
