<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify Your Email</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: #f9fafb; border-radius: 8px; padding: 40px; text-align: center;">
        <h1 style="color: #111827; margin-bottom: 24px;">Verify Your Email Address</h1>
        
        <p style="color: #6b7280; margin-bottom: 24px;">
            Hi {{ $userName }},
        </p>
        
        <p style="color: #6b7280; margin-bottom: 24px;">
            Thank you for registering with RTO Tool. Please click the button below to verify your email address.
        </p>
        
        <a href="{{ $verificationUrl }}" style="display: inline-block; background: #111827; color: #ffffff; padding: 12px 32px; border-radius: 6px; text-decoration: none; font-weight: 500; margin-bottom: 24px;">
            Verify Email Address
        </a>
        
        <p style="color: #9ca3af; font-size: 14px; margin-top: 24px;">
            This link will expire in 24 hours.
        </p>
        
        <p style="color: #9ca3af; font-size: 14px;">
            If you did not create an account, no further action is required.
        </p>
        
        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 32px 0;">
        
        <p style="color: #9ca3af; font-size: 12px;">
            If you're having trouble clicking the button, copy and paste this URL into your browser:<br>
            <a href="{{ $verificationUrl }}" style="color: #6b7280;">{{ $verificationUrl }}</a>
        </p>
    </div>
</body>
</html>
