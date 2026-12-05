<?php

namespace Tests\Feature;

use App\Filament\Widgets\NomineStatoWidget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class NomineStatoWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_mostra_i_conteggi_letti_da_unicooam(): void
    {
        Cache::forget('nomine-stato');
        config(['services.nomine_stato' => ['url' => 'https://oam.test', 'key' => 'k']]);
        Http::fake(['oam.test/*' => Http::response(['invio_attivo' => false, 'riepilogo' => ['totale' => 34, 'firmate' => 2, 'da_inviare_persone' => 3, 'da_inviare_fornitori' => 17, 'senza_soggetto' => 12]])]);
        $this->actingAs(User::factory()->create());

        Livewire::test(NomineStatoWidget::class)->assertSee('2 / 34')->assertSee('non attivo');
        Cache::forget('nomine-stato');
    }

    public function test_senza_configurazione_dice_non_disponibile(): void
    {
        Cache::forget('nomine-stato');
        config(['services.nomine_stato' => ['url' => null, 'key' => null]]);
        $this->actingAs(User::factory()->create());

        Livewire::test(NomineStatoWidget::class)->assertSee('non disponibile');
    }
}
