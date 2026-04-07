<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund Notification - ProPay</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0;">Refund Processed</h1>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px;">
        <h2 style="color: #1e293b;">Refund Notification</h2>
        <p>Hello {{ $transaction->customer_name ?? 'Customer' }},</p>
        <p>We wanted to inform you that a refund has been processed for your order:</p>
        
        <div style="background: white; padding: 20px; border-radius: 5px; margin: 20px 0;">
            <table style="width: 100%;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Order ID:</td>
                    <td style="padding: 8px 0; font-weight: bold; text-align: right;">{{ $transaction->order_id }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Refund Amount:</td>
                    <td style="padding: 8px 0; font-weight: bold; text-align: right; color: #10b981;">{{ number_format($transaction->amount, 2) }} {{ $transaction->currency }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Merchant:</td>
                    <td style="padding: 8px 0; font-weight: bold; text-align: right;">{{ $transaction->merchant->business_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Date:</td>
                    <td style="padding: 8px 0; font-weight: bold; text-align: right;">{{ now()->format('M d, Y H:i') }}</td>
                </tr>
            </table>
        </div>
        
        <p style="margin-top: 30px; color: #64748b; font-size: 14px;">
            The refund amount will be credited back to your original payment method within 5-7 business days.
        </p>
        
        <p style="margin-top: 20px; color: #64748b; font-size: 14px;">
            If you have any questions, please contact the merchant directly.
        </p>
    </div>
    
    <div style="text-align: center; margin-top: 20px; color: #94a3b8; font-size: 12px;">
        <p>&copy; {{ date('Y') }} ProPay. All rights reserved.</p>
    </div>
</body>
</html>

