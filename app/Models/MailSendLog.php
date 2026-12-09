<?php

namespace App\Models;

use Database\Factories\MailSendLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Registro degli invii di posta con trasporto proprio (es. Microsoft Graph), per audit GDPR.
 */
#[Fillable(['mailer', 'from_address', 'recipients', 'subject', 'attachments_count', 'status', 'error'])]
class MailSendLog extends Model
{
    /** @use HasFactory<MailSendLogFactory> */
    use HasFactory;
}
