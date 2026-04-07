<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Mail Configuration Test ===\n\n";
echo "MAIL_MAILER: " . config('mail.default') . "\n";
echo "MAIL_HOST: " . config('mail.mailers.smtp.host') . "\n";
echo "MAIL_PORT: " . config('mail.mailers.smtp.port') . "\n";
echo "MAIL_USERNAME: " . config('mail.mailers.smtp.username') . "\n";
echo "MAIL_PASSWORD length: " . strlen(config('mail.mailers.smtp.password')) . " characters\n";
echo "MAIL_PASSWORD (first 4 chars): " . substr(config('mail.mailers.smtp.password'), 0, 4) . "***\n";
echo "MAIL_ENCRYPTION: " . config('mail.mailers.smtp.encryption') . "\n";
echo "MAIL_FROM_ADDRESS: " . config('mail.from.address') . "\n\n";

echo "Testing mail connection...\n";

try {
    Mail::raw('Test email from ProPay', function ($message) {
        $message->to(config('mail.mailers.smtp.username'))
                ->subject('ProPay Mail Test');
    });
    echo "✅ Mail sent successfully!\n";
} catch (\Exception $e) {
    echo "❌ Mail failed: " . $e->getMessage() . "\n";
}

