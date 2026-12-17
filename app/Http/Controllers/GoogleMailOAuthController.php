<?php

namespace App\Http\Controllers;

use App\Filament\Resources\MailAccounts\MailAccountResource;
use App\Models\MailAccount;
use App\Services\Mail\GoogleMailOAuth;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleMailOAuthController extends Controller
{
    /** Porta l'utente al consenso Google per la casella scelta. */
    public function redirect(Request $request, MailAccount $account, GoogleMailOAuth $oauth): RedirectResponse
    {
        abort_unless($request->user()->canAccessTenant($account->company), 403);

        $state = Str::random(40);
        $codeVerifier = GoogleMailOAuth::newCodeVerifier();
        $request->session()->put('google_mail_oauth', ['state' => $state, 'account_id' => $account->id, 'code_verifier' => $codeVerifier]);

        return redirect()->away($oauth->authorizationUrl($account, $state, $codeVerifier));
    }

    /** Ritorno da Google: scambia il codice con i token, poi torna all'elenco delle caselle. */
    public function callback(Request $request, GoogleMailOAuth $oauth): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/admin/login');
        }

        $pending = $request->session()->pull('google_mail_oauth');

        if (! $pending || ! hash_equals((string) $pending['state'], (string) $request->query('state'))) {
            abort(403, 'Richiesta di collegamento non valida o scaduta: riparti dal pulsante «Collega account Google».');
        }

        $account = MailAccount::findOrFail($pending['account_id']);
        abort_unless($request->user()->canAccessTenant($account->company), 403);
        $back = MailAccountResource::getUrl('index', tenant: $account->company);

        if ($request->query('error')) {
            Notification::make()->danger()->title('Collegamento annullato da Google')->body(mb_substr((string) $request->query('error'), 0, 250))->persistent()->send();

            return redirect($back);
        }

        try {
            $oauth->complete($account, (string) $request->query('code'), (string) ($pending['code_verifier'] ?? ''));
        } catch (\Throwable $e) {
            Notification::make()->danger()->title('Collegamento non riuscito')->body($e->getMessage())->persistent()->send();

            return redirect($back);
        }

        Notification::make()->success()->title('Account Google collegato')->body("{$account->email_address}: ora puoi premere «Testa connessione».")->send();

        return redirect($back);
    }
}
