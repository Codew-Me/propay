<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form Submission - ProPay</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #0ea5e9 0%, #9333ea 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0;">New Contact Form Submission</h1>
    </div>
    
    <div style="background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px;">
        <p style="margin-bottom: 20px;">You have received a new contact form submission from the ProPay website:</p>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <p style="margin: 10px 0;"><strong>Name:</strong> {{ $name }}</p>
            <p style="margin: 10px 0;"><strong>Email:</strong> <a href="mailto:{{ $email }}" style="color: #0ea5e9;">{{ $email }}</a></p>
            @if($company)
                <p style="margin: 10px 0;"><strong>Company:</strong> {{ $company }}</p>
            @endif
            <p style="margin: 10px 0;"><strong>Message:</strong></p>
            <div style="background: #f3f4f6; padding: 15px; border-radius: 5px; margin-top: 10px;">
                <p style="margin: 0; white-space: pre-wrap;">{{ $message }}</p>
            </div>
        </div>
        
        <p style="color: #6b7280; font-size: 14px; margin-top: 20px;">
            This email was sent from the ProPay contact form.
        </p>
    </div>
</body>
</html>

