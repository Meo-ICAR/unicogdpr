<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckGraphSecretExpiryTest extends TestCase
{
    public function test_nessun_avviso_se_scadenza_lontana_o_non_impostata(): void
    {
        Mail::shouldReceive('mailer')->never();

        config(['services.msgraph.secret_expires_at' => null]);
        $this->artisan('mail:check-graph-secret')->assertSuccessful();

        config(['services.msgraph.secret_expires_at' => now()->addDays(120)->toDateString()]);
        $this->artisan('mail:check-graph-secret')->assertSuccessful();
    }

    public function test_avviso_a_30_giorni(): void
    {
        $mailer = \Mockery::mock();
        $mailer->shouldReceive('raw')->once()->withArgs(fn ($body) => str_contains($body, 'scade il'));
        Mail::shouldReceive('mailer')->with('msgraph')->once()->andReturn($mailer);

        config(['services.msgraph.secret_expires_at' => now()->addDays(30)->toDateString()]);
        $this->artisan('mail:check-graph-secret')->assertSuccessful();
    }
}
