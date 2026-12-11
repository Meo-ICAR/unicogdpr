<?php

namespace App\Listeners;

use DutchCodingCompany\FilamentSocialite\Events\Login;

/**
 * A ogni accesso con Google/Microsoft aggiorna email e immagine profilo
 * dell'account collegato (i token non vengono conservati).
 */
class StoreSocialiteProfile
{
    public function handle(Login $event): void
    {
        $profile = array_filter([
            'email' => $event->oauthUser->getEmail(),
            'avatar' => $event->oauthUser->getAvatar(),
        ]);

        if ($profile !== []) {
            $event->socialiteUser->forceFill($profile)->save();
        }
    }
}
