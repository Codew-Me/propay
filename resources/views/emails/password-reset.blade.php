<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - ProPay</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <!-- Logo/Header -->
        <div style="text-align: center; margin-bottom: 30px;">
            <div style="display: inline-block; width: 40px; height: 40px; background: #6366f1; border-radius: 8px; line-height: 40px; color: white; font-weight: bold; font-size: 18px;">
                P
            </div>
            <h1 style="margin: 10px 0 0 0; color: #0f172a; font-size: 24px;">ProPay</h1>
        </div>

        <!-- Content -->
        <h2 style="color: #0f172a; margin-top: 0;">Reset Your Password</h2>
        
        <p style="color: #64748b; margin-bottom: 20px;">
            Hello {{ $user->owner_name ?? $user->business_name }},
        </p>

        <p style="color: #64748b; margin-bottom: 20px;">
            We received a request to reset your password for your ProPay account. Click the button below to reset your password:
        </p>

        <!-- CTA Button -->
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $resetUrl }}" 
               style="display: inline-block; padding: 12px 24px; background: #6366f1; color: white; text-decoration: none; border-radius: 6px; font-weight: 500;">
                Reset Password
            </a>
        </div>

        <!-- Alternative Link -->
        <p style="color: #64748b; font-size: 14px; margin-bottom: 20px;">
            Or copy and paste this link into your browser:
        </p>
        <p style="color: #6366f1; font-size: 12px; word-break: break-all; margin-bottom: 20px;">
            {{ $resetUrl }}
        </p>

        <!-- Security Note -->
        <div style="background: #f8fafc; border-left: 4px solid #6366f1; padding: 15px; margin: 20px 0; border-radius: 4px;">
            <p style="color: #64748b; font-size: 14px; margin: 0;">
                <strong style="color: #0f172a;">Security Note:</strong> This link will expire in 60 minutes. If you didn't request a password reset, please ignore this email or contact our support team.
            </p>
        </div>

        <!-- Footer -->
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 30px 0;">
        <p style="color: #94a3b8; font-size: 12px; text-align: center; margin: 0;">
            © {{ date('Y') }} ProPay. All rights reserved.<br>
            This is an automated email, please do not reply.
        </p>
    </div>
</body>
</html>

