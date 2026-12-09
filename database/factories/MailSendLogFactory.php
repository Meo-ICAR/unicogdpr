<?php

namespace Database\Factories;

use App\Models\MailSendLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MailSendLog>
 */
class MailSendLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mailer' => 'msgraph',
            'from_address' => 'privacy@races.it',
            'recipients' => fake()->safeEmail(),
            'subject' => fake()->sentence(),
            'attachments_count' => 0,
            'status' => 'sent',
            'error' => null,
        ];
    }
}
