<?php

namespace Database\Factories;

use App\Models\MailOauthToken;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MailOauthToken>
 */
class MailOauthTokenFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mailbox' => 'privacy@races.it',
            'user_principal_name' => 'privacy@races.it',
            'refresh_token' => fake()->sha256(),
            'access_token' => null,
            'access_token_expires_at' => null,
            'scope' => 'Mail.Send User.Read',
        ];
    }
}
