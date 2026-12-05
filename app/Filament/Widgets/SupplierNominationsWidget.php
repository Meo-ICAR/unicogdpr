<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ExternalProcessors\ExternalProcessorResource;
use App\Filament\Resources\RelationManagers\DocumentsRelationManager;
use App\Filament\Widgets\Concerns\IsCollapsible;
use App\Models\ExternalProcessor;
use App\Services\SupplierChecklist;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use pxlrbt\FilamentExcel\Actions\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

/**
 * Fornitori (responsabili esterni) dell'azienda selezionata con lo stato
 * della nomina art. 28 GDPR, esportabile in Excel.
 *
 * Stato della nomina, in ordine di priorità: atto di nomina (tipo documento
 * 21) in attesa di firma; atto agli atti (firmato); nomina già integrata nel
 * contratto (flag has_dpa_signed senza atto separato); da predisporre.
 */
class SupplierNominationsWidget extends BaseWidget
{
    use IsCollapsible;

    protected string $view = 'filament.widgets.collapsible-table-widget';

    protected static ?int $sort = 12;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = '🤝 Fornitori e nomine art. 28 GDPR';

    private const NOMINATION_DOCUMENT_TYPE_ID = 21;

    private const CONTRACT_DOCUMENT_TYPE_ID = 54;

    /**
     * @var array<string, string>
     */
    private const STATES = [
        'pending' => 'Da firmare',
        'to_send' => 'Da inviare',
        'filed' => 'Agli atti',
        'in_contract' => 'Nel contratto',
        'missing' => 'Da predisporre',
    ];

    /**
     * @var array<string, string>
     */
    private const STATE_COLORS = [
        'pending' => 'warning',
        'to_send' => 'info',
        'filed' => 'success',
        'in_contract' => 'info',
        'missing' => 'danger',
    ];

    /**
     * @return list<array{label: ?string, count: int|string, color: string}>
     */
    public function getWidgetBadges(): array
    {
        $counts = $this->baseQuery()
            ->reorder()
            ->selectRaw('('.$this->stateSql().') as nomination_state, COUNT(*) as total')
            ->groupBy('nomination_state')
            ->pluck('total', 'nomination_state');

        return [
            ['label' => 'Ok', 'count' => (int) (($counts['filed'] ?? 0) + ($counts['in_contract'] ?? 0)), 'color' => 'success'],
            ['label' => 'Da inviare', 'count' => (int) ($counts['to_send'] ?? 0), 'color' => 'info'],
            ['label' => 'Da firmare', 'count' => (int) ($counts['pending'] ?? 0), 'color' => 'warning'],
            ['label' => 'Da predisporre', 'count' => (int) ($counts['missing'] ?? 0), 'color' => 'danger'],
        ];
    }

    /**
     * Sottoquery EXISTS su un documento di tipo 21 dell'ordinario fornitore.
     */
    private static function nominationExists(string $statusCondition): string
    {
        return 'EXISTS (SELECT 1 FROM documents d WHERE d.documentable_type = \'external_processor\''
            .' AND d.documentable_id = external_processors.id AND d.deleted_at IS NULL'
            .' AND d.document_type_id = '.self::NOMINATION_DOCUMENT_TYPE_ID
            ." AND {$statusCondition})";
    }

    private function stateSql(): string
    {
        $pending = "d.status IN ('pending', 'sent')";
        $draft = "d.status = 'draft'";

        return 'CASE'
            .' WHEN '.self::nominationExists($pending).' THEN \'pending\''
            .' WHEN '.self::nominationExists($draft).' THEN \'to_send\''
            .' WHEN '.self::nominationExists("NOT ({$pending}) AND NOT ({$draft})").' THEN \'filed\''
            .' WHEN external_processors.has_dpa_signed = 1 THEN \'in_contract\''
            .' ELSE \'missing\' END';
    }

    private function baseQuery(): Builder
    {
        return ExternalProcessor::query()->where('company_id', Filament::getTenant()?->getKey());
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                $this->baseQuery()
                    ->select('external_processors.*')
                    ->selectRaw('('.$this->stateSql().') as nomination_state')
                    ->withCount(['documents as contracts_count' => fn (Builder $query) => $query->where('document_type_id', self::CONTRACT_DOCUMENT_TYPE_ID)])
            )
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label('Fornitore')
                    ->url(fn (ExternalProcessor $record): string => ExternalProcessorResource::getUrl('edit', [
                        'record' => $record,
                        'relation' => array_search(DocumentsRelationManager::class, ExternalProcessorResource::getRelations(), true),
                        'tipo_documento' => self::NOMINATION_DOCUMENT_TYPE_ID,
                    ]))
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('processing_description')
                    ->label('Servizio')
                    ->limit(70)
                    ->tooltip(fn (ExternalProcessor $record): ?string => $record->processing_description)
                    ->searchable(),
                TextColumn::make('contract')
                    ->label('Contratto')
                    ->state(fn (ExternalProcessor $record): string => $record->contracts_count > 0
                        ? 'Sì'.($record->contracts_count > 1 ? " ({$record->contracts_count})" : '')
                        : 'No')
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderBy('contracts_count', $direction)),
                TextColumn::make('contract_date')
                    ->label('Data contratto')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('checklist')
                    ->label('Plico documenti')
                    ->state(function (ExternalProcessor $record): string {
                        $summary = app(SupplierChecklist::class)->summary($record);

                        return "{$summary['filed']}/{$summary['total']}";
                    })
                    ->badge()
                    ->color(function (ExternalProcessor $record): string {
                        $summary = app(SupplierChecklist::class)->summary($record);

                        return $summary['total'] === 0 ? 'gray' : ($summary['filed'] >= $summary['total'] ? 'success' : ($summary['filed'] === 0 ? 'danger' : 'warning'));
                    })
                    ->tooltip(fn (ExternalProcessor $record): string => collect(app(SupplierChecklist::class)->for($record))
                        ->where('required', true)
                        ->where('present', false)
                        ->pluck('name')
                        ->whenEmpty(fn ($names) => $names->push('Plico completo'))
                        ->prepend('Mancano:')
                        ->implode("\n")),
                TextColumn::make('nomination_state')
                    ->label('Nomina art. 28')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::STATES[$state] ?? $state)
                    ->color(fn (string $state): string => self::STATE_COLORS[$state] ?? 'gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('nomination_state')
                    ->label('Nomina art. 28')
                    ->options(self::STATES)
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->whereRaw('('.$this->stateSql().') = ?', [$data['value']])
                        : $query),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Esporta Excel')
                    ->color('success')
                    ->exports([
                        ExcelExport::make()
                            ->fromTable()
                            ->withFilename(fn (): string => 'fornitori-nomine-'.Str::slug((string) Filament::getTenant()?->name).'-'.now()->format('Ymd')),
                    ]),
            ])
            ->paginated([10, 25, 50]);
    }
}
