<?php

namespace App\Console\Commands;

use App\Services\ContactService;
use Illuminate\Console\Command;

class ImportContacts extends Command
{
    protected $signature = 'email:import-contacts {file : Path to CSV file}';
    protected $description = 'Import contacts from a CSV file';

    public function handle(ContactService $contactService): int
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return 1;
        }

        $this->info("Importing contacts from {$file}...");

        $result = $contactService->importCsv($file);

        $this->info("Import complete!");
        $this->line("  Imported: {$result['imported']}");
        $this->line("  Skipped: {$result['skipped']}");

        if (!empty($result['errors'])) {
            $this->newLine();
            $this->warn("Errors:");
            foreach (array_slice($result['errors'], 0, 20) as $error) {
                $this->line("  - {$error}");
            }
            if (count($result['errors']) > 20) {
                $this->line("  ... and " . (count($result['errors']) - 20) . " more");
            }
        }

        return 0;
    }
}
