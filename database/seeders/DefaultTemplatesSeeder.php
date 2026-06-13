<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use Illuminate\Database\Seeder;

class DefaultTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'initial',
                'subject_line' => 'Quick question about {{ company }}',
                'body' => "Hi {{ first_name }},\n\nI came across {{ company }} and noticed you're growing quickly. We've been helping similar companies streamline their operations and save time on repetitive tasks.\n\nWould it make sense to chat for 15 minutes this week to see if there's a fit?\n\nBest,\n{{ sender_name }}\n\nP.S. Not interested? Just reply \"pass\" and I won't email again.",
                'variables_used' => ['first_name', 'company', 'sender_name'],
            ],
            [
                'name' => 'followup_1',
                'subject_line' => 'Re: Quick question about {{ company }}',
                'body' => "Hi {{ first_name }},\n\nJust wanted to follow up on my last note. I know things get busy.\n\nWe recently helped a company similar to {{ company }} reduce their manual workload by 40%. Happy to share the details if that would be useful.\n\nWould a brief call work this week?\n\nBest,\n{{ sender_name }}\n\nP.S. Not a fit? Just reply \"pass\" and I'll stop reaching out.",
                'variables_used' => ['first_name', 'company', 'sender_name'],
            ],
            [
                'name' => 'followup_2',
                'subject_line' => 'Re: Quick question about {{ company }}',
                'body' => "Hi {{ first_name }},\n\nFollowing up one more time. I don't want to be a pest, but I think there could be a good fit between what we do and what {{ company }} is working on.\n\nIf the timing isn't right, no worries at all. Just let me know and I'll check back in a few months instead.\n\nBest,\n{{ sender_name }}",
                'variables_used' => ['first_name', 'company', 'sender_name'],
            ],
            [
                'name' => 'breakup',
                'subject_line' => 'Closing the loop',
                'body' => "Hi {{ first_name }},\n\nI've reached out a few times and haven't heard back, so I'll assume the timing isn't right.\n\nI'll close the loop on my end. If things change down the road, feel free to reply to this email anytime.\n\nWishing {{ company }} continued success.\n\nBest,\n{{ sender_name }}",
                'variables_used' => ['first_name', 'company', 'sender_name'],
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::firstOrCreate(
                ['name' => $template['name']],
                $template
            );
        }
    }
}
