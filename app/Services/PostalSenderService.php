<?php

namespace App\Services;

use App\Models\DailyStat;
use App\Models\SendLog;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PostalSenderService
{
    private WarmupService $warmupService;

    public function __construct(WarmupService $warmupService)
    {
        $this->warmupService = $warmupService;
    }

    public function buildRawMessage(string $to, string $fromName, string $fromEmail, string $subject, string $body): string
    {
        $date = Carbon::now()->format('D, d M Y H:i:s O');
        $messageId = '<' . Str::uuid() . '@' . explode('@', $fromEmail)[1] . '>';
        $encodedBody = $this->encodeQuotedPrintable($body);

        $headers = [
            "Date: {$date}",
            "From: {$fromName} <{$fromEmail}>",
            "To: {$to}",
            "Subject: {$subject}",
            "Message-ID: {$messageId}",
            "MIME-Version: 1.0",
            "Content-Type: text/plain; charset=UTF-8",
            "Content-Transfer-Encoding: quoted-printable",
        ];

        return implode("\r\n", $headers) . "\r\n\r\n" . $encodedBody;
    }

    public function encodeQuotedPrintable(string $text): string
    {
        return quoted_printable_encode($text);
    }

    public function sendEmail(
        string $to,
        string $fromName,
        string $fromEmail,
        string $subject,
        string $body,
        int $contactId = 0,
        int $campaignId = 0,
        int $step = 0
    ): array {
        $postalUrl = Setting::get('postal_url') ?: config('coldemail.postal_url');
        $apiKey = Setting::get('postal_api_key') ?: config('coldemail.postal_api_key');

        if (!$postalUrl || !$apiKey) {
            return ['success' => false, 'error' => 'Postal URL or API key not configured'];
        }

        // Check daily limit
        $dailyLimit = $this->warmupService->getDailyLimit();
        $todaySent = $this->getTodaySendCount($fromEmail);
        if ($todaySent >= $dailyLimit) {
            return ['success' => false, 'error' => "Daily limit reached for {$fromEmail} ({$todaySent}/{$dailyLimit})"];
        }

        // Build and send
        $rawMessage = $this->buildRawMessage($to, $fromName, $fromEmail, $subject, $body);
        $domain = explode('@', $fromEmail)[1] ?? '';

        try {
            $response = Http::withHeaders([
                'X-Server-API-Key' => $apiKey,
            ])->timeout(30)->post(rtrim($postalUrl, '/') . '/api/v1/send/raw', [
                'mail_from' => $fromEmail,
                'rcpt_to' => [$to],
                'data' => base64_encode($rawMessage),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $messageId = $data['data']['message_id'] ?? '';

                // Increment daily stats
                $this->incrementSendCount($fromEmail, $domain);

                // Record send log
                if ($contactId > 0) {
                    SendLog::create([
                        'contact_id' => $contactId,
                        'campaign_id' => $campaignId,
                        'step' => $step,
                        'domain' => $domain,
                        'sender_email' => $fromEmail,
                        'postal_message_id' => $messageId,
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);
                }

                return ['success' => true, 'message_id' => $messageId];
            }

            return ['success' => false, 'error' => 'Postal API error: ' . $response->body()];
        } catch (\Exception $e) {
            return ['success' => false, 'error' => 'Request failed: ' . $e->getMessage()];
        }
    }

    public function sendWithDelay(): void
    {
        $min = (int) (Setting::get('min_send_interval') ?: config('coldemail.min_send_interval'));
        $max = (int) (Setting::get('max_send_interval') ?: config('coldemail.max_send_interval'));

        $base = rand($min, $max);
        $jitter = rand(-30, 30);
        $delay = max(60, $base + $jitter);

        sleep($delay);
    }

    public function sendTest(string $toEmail): array
    {
        $domains = config('coldemail.domains');
        $senders = config('coldemail.senders');

        if (empty($domains) || empty($senders)) {
            return ['success' => false, 'error' => 'No domains or senders configured'];
        }

        $firstDomain = $domains[0];
        $firstSender = $senders[$firstDomain][0] ?? null;

        if (!$firstSender) {
            return ['success' => false, 'error' => 'No sender configured for domain: ' . $firstDomain];
        }

        $subject = 'Test Email - Inbox Placement Check';
        $body = "Hi,\n\nThis is a test email to verify inbox placement.\n\nPlease check:\n1. Did this land in Primary/Inbox (not Promotions or Spam)?\n2. Click 'Show Original' to verify SPF, DKIM, and DMARC pass.\n3. Verify Content-Type is text/plain (no multipart/alternative).\n\nBest,\n{$firstSender['name']}";

        return $this->sendEmail(
            $toEmail,
            $firstSender['name'],
            $firstSender['email'],
            $subject,
            $body
        );
    }

    private function getTodaySendCount(string $senderEmail): int
    {
        $stat = DailyStat::where('date', Carbon::today()->toDateString())
            ->where('sender_email', $senderEmail)
            ->first();

        return $stat ? $stat->emails_sent : 0;
    }

    private function incrementSendCount(string $senderEmail, string $domain): void
    {
        DailyStat::updateOrCreate(
            ['date' => Carbon::today()->toDateString(), 'sender_email' => $senderEmail],
            ['domain' => $domain]
        )->increment('emails_sent');
    }
}
