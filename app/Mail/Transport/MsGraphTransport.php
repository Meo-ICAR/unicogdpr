<?php

namespace App\Mail\Transport;

use App\Models\MailSendLog;
use App\Services\Mail\GraphApplicationAuth;
use App\Services\Mail\GraphDelegatedAuth;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MessageConverter;

/**
 * Trasporto di posta che invia con Microsoft Graph (POST /users/{casella}/sendMail) usando OAuth2 client credentials.
 * Il mittente è sempre la casella configurata. Con $delegated invia come l'utente della casella (POST /me/sendMail, token
 * delegato); senza, usa il permesso applicativo Mail.Send, che l'amministratore del tenant deve limitare a quella casella
 * (vedi docs/mail-graph.md).
 */
class MsGraphTransport extends AbstractTransport
{
    /** Dimensione massima di un allegato inviato in linea con sendMail (limite Graph: ~3 MB). */
    public const MAX_ATTACHMENT_BYTES = 3 * 1024 * 1024;

    private const GRAPH_URL = 'https://graph.microsoft.com/v1.0';

    private const MAX_ATTEMPTS = 3;

    /**
     * @param  array{tenant_id: ?string, client_id: ?string, client_secret: ?string, mailbox: ?string}  $config
     */
    public function __construct(private array $config, private ?GraphDelegatedAuth $delegated = null)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $recipients = $this->addresses([...$email->getTo(), ...$email->getCc(), ...$email->getBcc()]);

        try {
            $this->sendMail($email);
        } catch (TransportException $exception) {
            $this->log($email, $recipients, 'failed', $exception->getMessage());

            throw $exception;
        }

        $this->log($email, $recipients, 'sent');
    }

    private function sendMail(Email $email): void
    {
        $payload = ['message' => $this->payload($email), 'saveToSentItems' => true];
        $url = self::GRAPH_URL.($this->delegated !== null ? '/me' : '/users/'.rawurlencode($this->mailbox())).'/sendMail';
        $refreshedToken = false;

        for ($attempt = 1; $attempt <= self::MAX_ATTEMPTS; $attempt++) {
            $response = $this->graph()->post($url, $payload);

            if ($response->successful()) {
                return;
            }

            if ($response->status() === 401 && ! $refreshedToken) {
                $this->delegated?->invalidate();
                $this->applicationAuth()->forget();
                $refreshedToken = true;

                continue;
            }

            if ($response->status() === 429 && $attempt < self::MAX_ATTEMPTS) {
                Sleep::for(min(60, max(1, (int) $response->header('Retry-After'))))->seconds();

                continue;
            }

            if ($response->serverError() && $attempt < self::MAX_ATTEMPTS) {
                Sleep::for($attempt * 2)->seconds();

                continue;
            }

            throw new TransportException(GraphApplicationAuth::errorMessage($response));
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Email $email): array
    {
        $html = $email->getHtmlBody();

        return [
            'subject' => (string) $email->getSubject(),
            'body' => [
                'contentType' => $html !== null ? 'HTML' : 'Text',
                'content' => (string) ($html ?? $email->getTextBody()),
            ],
            'toRecipients' => $this->recipients($email->getTo()),
            'ccRecipients' => $this->recipients($email->getCc()),
            'bccRecipients' => $this->recipients($email->getBcc()),
            'replyTo' => $this->recipients($email->getReplyTo()),
            'attachments' => $this->attachments($email),
        ];
    }

    /**
     * @param  array<int, Address>  $addresses
     * @return list<array{emailAddress: array{address: string, name?: string}}>
     */
    private function recipients(array $addresses): array
    {
        return array_values(array_map(fn (Address $address): array => [
            'emailAddress' => array_filter(['address' => $address->getAddress(), 'name' => $address->getName()]),
        ], $addresses));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function attachments(Email $email): array
    {
        $attachments = [];

        foreach ($email->getAttachments() as $part) {
            $content = $part->getBody();

            if (strlen($content) > self::MAX_ATTACHMENT_BYTES) {
                throw new TransportException("Allegato \"{$part->getFilename()}\" oltre il limite di 3 MB per l'invio con Microsoft Graph.");
            }

            $attachments[] = [
                '@odata.type' => '#microsoft.graph.fileAttachment',
                'name' => $part->getFilename() ?: 'allegato',
                'contentType' => $part->getMediaType().'/'.$part->getMediaSubtype(),
                'contentBytes' => base64_encode($content),
            ];
        }

        return $attachments;
    }

    private function graph(): PendingRequest
    {
        return Http::withToken($this->accessToken())->acceptJson()->timeout(30);
    }

    private function accessToken(): string
    {
        if ($this->delegated !== null) {
            try {
                return $this->delegated->accessToken();
            } catch (\RuntimeException $exception) {
                throw new TransportException($exception->getMessage(), 0, $exception);
            }
        }

        try {
            return $this->applicationAuth()->accessToken();
        } catch (\RuntimeException $exception) {
            throw new TransportException($exception->getMessage(), 0, $exception);
        }
    }

    private function applicationAuth(): GraphApplicationAuth
    {
        return new GraphApplicationAuth($this->config);
    }

    private function mailbox(): string
    {
        $mailbox = (string) ($this->config['mailbox'] ?? '');

        if ($mailbox === '') {
            throw new TransportException('Casella mittente Microsoft Graph non configurata (services.msgraph.mailbox).');
        }

        return $mailbox;
    }

    /**
     * @param  array<int, Address>  $addresses
     */
    private function addresses(array $addresses): string
    {
        return implode(', ', array_map(fn (Address $address): string => $address->getAddress(), $addresses));
    }

    private function log(Email $email, string $recipients, string $status, ?string $error = null): void
    {
        MailSendLog::query()->create([
            'mailer' => 'msgraph',
            'from_address' => $this->config['mailbox'] ?? null,
            'recipients' => $recipients,
            'subject' => mb_substr((string) $email->getSubject(), 0, 500),
            'attachments_count' => count($email->getAttachments()),
            'status' => $status,
            'error' => $error === null ? null : mb_substr($error, 0, 2000),
        ]);
    }

    public function __toString(): string
    {
        return 'msgraph://'.($this->config['mailbox'] ?? '');
    }
}
