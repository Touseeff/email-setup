<?php

namespace App\Console\Commands;

use App\Services\PostalSenderService;
use Illuminate\Console\Command;

class SendTestEmail extends Command
{
    protected $signature = 'email:send-test {email : The recipient email address}';
    protected $description = 'Send a test email to verify inbox placement';

    public function handle(PostalSenderService $senderService): int
    {
        $email = $this->argument('email');
        $this->info("Sending test email to {$email}...");

        $result = $senderService->sendTest($email);

        if ($result['success']) {
            $this->info("Test email sent successfully!");
            $this->info("Message ID: " . ($result['message_id'] ?? 'N/A'));
            $this->newLine();
            $this->info("Verify the following:");
            $this->line("  1. Check if email landed in Primary/Inbox (not Promotions/Spam)");
            $this->line("  2. Click 'Show Original' to verify SPF, DKIM, DMARC pass");
            $this->line("  3. Verify Content-Type is text/plain (no multipart/alternative)");
            $this->line("  4. No List-Unsubscribe or X-Mailer headers present");
            return 0;
        }

        $this->error("Failed: " . ($result['error'] ?? 'Unknown error'));
        return 1;
    }
}
