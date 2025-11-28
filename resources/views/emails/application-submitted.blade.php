<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Application Submitted</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h1 style="color: #2563eb; margin: 0 0 10px 0;">Application Submitted Successfully</h1>
        <p style="margin: 0; color: #666;">Reference Number: <strong>{{ $referenceNumber }}</strong></p>
    </div>

    <p>Dear {{ $customerName }},</p>

    <p>Your vehicle registration application has been successfully submitted and is now in our processing queue.</p>

    <div style="background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 20px 0;">
        <h3 style="margin: 0 0 10px 0; color: #1e40af;">Application Details</h3>
        <p style="margin: 5px 0;"><strong>Reference Number:</strong> {{ $referenceNumber }}</p>
        <p style="margin: 5px 0;"><strong>Submitted On:</strong> {{ $submittedAt }}</p>
        <p style="margin: 5px 0;"><strong>Status:</strong> Submitted</p>
    </div>

    <h3>What happens next?</h3>
    <ol>
        <li>Our document processor will review your application and uploaded documents.</li>
        <li>You will receive email notifications as your application progresses.</li>
        <li>If any additional documents are required, we will notify you.</li>
        <li>Once verified, your application will be processed for completion.</li>
    </ol>

    <p>You can track your application status anytime by logging into your account.</p>

    <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
        <p style="color: #666; font-size: 14px;">
            If you have any questions, please contact our support team.<br>
            Thank you for using RTO Tool.
        </p>
    </div>
</body>
</html>
