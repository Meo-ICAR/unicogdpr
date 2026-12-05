<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\DataBreaches\DataBreachResource;
use App\Filament\Widgets\Concerns\IsCollapsible;
use App\Models\DataBreach;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class BreachSlaWidget extends BaseWidget
{
    use IsCollapsible;

    protected string $view = 'filament.widgets.collapsible-table-widget';

    protected static ?int $sort = 10;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = '🚨 SLA 72h Notifica Data Breach al Garante (Art. 33)';

    public function isWidgetCollapsedByDefault(): bool
    {
        return true;
    }

    public function getWidgetBadge(): ?string
    {
        $count = $this->pendingNotificationsQuery()->count();

        return $count > 0 ? (string) $count : null;
    }

    protected function pendingNotificationsQuery(): Builder
    {
        return DataBreach::query()
            ->with('company')
            ->where('is_notifiable_to_authority', true)
            ->whereNull('authority_notified_at')
            ->whereNotNull('discovered_at');
    }

    private function urlFor(DataBreach $record): ?string
    {
        return $record->company
            ? DataBreachResource::getUrl('edit', ['record' => $record], tenant: $record->company)
            : null;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->pendingNotificationsQuery()->orderBy('discovered_at'))
            ->recordUrl(fn (DataBreach $record): ?string => $this->urlFor($record))
            ->emptyStateHeading('Nessuna notifica al Garante pendente')
            ->emptyStateDescription('Tutti gli incidenti notificabili sono stati gestiti entro i termini.')
            ->columns([
                TextColumn::make('name')
                    ->label('Incidente')
                    ->url(fn (DataBreach $record): ?string => $this->urlFor($record))
                    ->description(fn (DataBreach $r) => $r->company?->name)
                    ->weight('semibold')
                    ->wrap()
                    ->sortable(),
                TextColumn::make('severity')
                    ->label('Gravità')
                    ->badge()
                    ->sortable()
                    ->color(fn (string $state) => match ($state) {
                        'high' => 'danger',
                        'medium' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('discovered_at')
                    ->label('Scoperto il')
                    ->dateTime('d/m/Y H:i'),
                TextColumn::make('authority_deadline')
                    ->label('Scadenza Garante (72h)')
                    ->state(fn (DataBreach $r) => $r->authorityNotificationDeadline()?->format('d/m/Y H:i'))
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('discovered_at', $direction)),
                TextColumn::make('hours_left')
                    ->label('Tempo residuo')
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('discovered_at', $direction))
                    ->state(fn (DataBreach $r) => $r->authorityNotificationDeadline()
                        ? now()->diffInHours($r->authorityNotificationDeadline(), false)
                        : null)
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state === null => 'gray',
                        $state < 0 => 'danger',
                        $state <= 12 => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn ($state) => $state === null
                        ? '—'
                        : ($state < 0 ? abs($state).'h di ritardo' : $state.'h rimanenti')),
            ])
            ->paginated([5, 10, 25]);
    }
}
