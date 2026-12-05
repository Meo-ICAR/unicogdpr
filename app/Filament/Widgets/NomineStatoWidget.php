<?php

namespace App\Filament\Widgets;

use App\Services\NomineStatoClient;
use Filament\Schemas\Components\Component;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Stato dell'invio delle nomine privacy dallo scadenziario di unicooam. */
class NomineStatoWidget extends BaseWidget
{
    protected static ?int $sort = 13;

    protected ?string $heading = '📨 Invio nomine (unicooam)';

    public function getSectionContentComponent(): Component
    {
        return parent::getSectionContentComponent()->collapsible();
    }

    protected function getStats(): array
    {
        $stato = app(NomineStatoClient::class)->stato();

        if ($stato === null) {
            return [Stat::make('Stato invio', 'non disponibile')->description('unicooam non configurato o non raggiungibile')->color('gray')];
        }

        $r = $stato['riepilogo'];

        return [
            Stat::make('Nomine firmate', $r['firmate'].' / '.$r['totale'])->color('success'),
            Stat::make('Da inviare a persone', $r['da_inviare_persone'])->color('warning'),
            Stat::make('Da inviare a fornitori', $r['da_inviare_fornitori'])->color('warning'),
            Stat::make('Persone non in organigramma', $r['senza_soggetto'])->color($r['senza_soggetto'] > 0 ? 'danger' : 'gray'),
            Stat::make('Invio', $stato['invio_attivo'] ? 'attivo' : 'non attivo')->color($stato['invio_attivo'] ? 'success' : 'gray'),
        ];
    }
}
