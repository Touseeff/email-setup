<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Http\UploadedFile;

class ContactService
{
    private const ROLE_ADDRESSES = [
        'info', 'admin', 'support', 'help', 'sales', 'contact',
        'webmaster', 'postmaster', 'abuse', 'noreply', 'no-reply',
        'mailer-daemon', 'root', 'security', 'billing', 'legal',
        'hr', 'marketing', 'press', 'media', 'feedback', 'office',
    ];

    private const EMAIL_REGEX = '/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/';

    public function validateEmail(string $email): array
    {
        $email = strtolower(trim($email));

        if (!preg_match(self::EMAIL_REGEX, $email)) {
            return ['valid' => false, 'reason' => 'Invalid email format'];
        }

        $localPart = explode('@', $email)[0];
        if (in_array($localPart, self::ROLE_ADDRESSES)) {
            return ['valid' => false, 'reason' => 'Role-based address'];
        }

        return ['valid' => true, 'reason' => ''];
    }

    public function importCsv(string $filePath): array
    {
        $imported = 0;
        $skipped = 0;
        $errors = [];

        if (!file_exists($filePath)) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['File not found']];
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            return ['imported' => 0, 'skipped' => 0, 'errors' => ['Cannot open file']];
        }

        // Skip header
        $header = fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $email = strtolower(trim($row[0] ?? ''));
            $firstName = trim($row[1] ?? '');
            $lastName = trim($row[2] ?? '');
            $company = trim($row[3] ?? '');

            if (empty($email)) {
                $skipped++;
                continue;
            }

            $validation = $this->validateEmail($email);
            if (!$validation['valid']) {
                $skipped++;
                $errors[] = "{$email}: {$validation['reason']}";
                continue;
            }

            try {
                $created = Contact::firstOrCreate(
                    ['email' => $email],
                    [
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'company' => $company,
                        'status' => 'active',
                    ]
                );

                if ($created->wasRecentlyCreated) {
                    $imported++;
                } else {
                    $skipped++;
                    $errors[] = "{$email}: Duplicate";
                }
            } catch (\Exception $e) {
                $skipped++;
                $errors[] = "{$email}: {$e->getMessage()}";
            }
        }

        fclose($handle);

        return ['imported' => $imported, 'skipped' => $skipped, 'errors' => $errors];
    }

    public function importFromUpload(UploadedFile $file): array
    {
        $path = $file->storeAs('imports', 'contacts_' . time() . '.csv');
        $fullPath = storage_path('app/' . $path);

        return $this->importCsv($fullPath);
    }

    public function markOptedOut(string $email): bool
    {
        return Contact::where('email', $email)->update(['status' => 'opted_out']) > 0;
    }

    public function markBounced(string $email): bool
    {
        return Contact::where('email', $email)->update(['status' => 'bounced']) > 0;
    }

    public function getStats(): array
    {
        return [
            'total' => Contact::count(),
            'active' => Contact::active()->count(),
            'opted_out' => Contact::optedOut()->count(),
            'bounced' => Contact::bounced()->count(),
        ];
    }
}
