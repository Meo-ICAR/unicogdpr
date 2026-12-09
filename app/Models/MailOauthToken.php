<?php

namespace App\Models;

use Database\Factories\MailOauthTokenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Token OAuth delegati (refresh e access, cifrati) per inviare con Microsoft Graph come una casella.
 */
#[Fillable(['mailbox', 'user_principal_name', 'refresh_token', 'access_token', 'access_token_expires_at', 'scope'])]
#[Hidden(['refresh_token', 'access_token'])]
class MailOauthToken extends Model
{
    /** @use HasFactory<MailOauthTokenFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'refresh_token' => 'encrypted',
            'access_token' => 'encrypted',
            'access_token_expires_at' => 'datetime',
        ];
    }
}
