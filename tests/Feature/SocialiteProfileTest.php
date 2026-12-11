<?php

namespace Tests\Feature;

use App\Listeners\StoreSocialiteProfile;
use App\Models\SocialiteUser;
use App\Models\User;
use DutchCodingCompany\FilamentSocialite\Events\Login;
use DutchCodingCompany\FilamentSocialite\Models\SocialiteUser as PluginSocialiteUser;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Socialite\Two\User as OauthUser;
use Tests\TestCase;

class SocialiteProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_il_login_salva_avatar_e_lo_espone_come_immagine_profilo(): void
    {
        $user = User::factory()->create();
        $this->assertNull($user->getFilamentAvatarUrl());

        SocialiteUser::create(['user_id' => $user->id, 'provider' => 'google', 'provider_id' => 'g-1']);
        $row = PluginSocialiteUser::where('provider_id', 'g-1')->first();
        $oauth = (new OauthUser)->map(['id' => 'g-1', 'email' => 'x@example.test', 'avatar' => 'https://example.test/a.png']);

        (new StoreSocialiteProfile)->handle(new Login($row, $oauth));

        $this->assertSame('https://example.test/a.png', $user->fresh()->getFilamentAvatarUrl());
    }
}
