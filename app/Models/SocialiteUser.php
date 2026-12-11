<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialiteUser extends Model
{
    protected $fillable = ['user_id', 'provider', 'provider_id', 'email', 'avatar', 'token', 'refresh_token', 'expires_at', 'is_personal'];

    protected $hidden = ['token', 'refresh_token'];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_personal' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
