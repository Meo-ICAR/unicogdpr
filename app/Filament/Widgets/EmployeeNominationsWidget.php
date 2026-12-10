<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Employees\EmployeeResource;
use App\Filament\Resources\RelationManagers\DocumentsRelationManager;
use App\Filament\Widgets\Concerns\IsCollapsible;
use App\Models\Employee;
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
 * Dipendenti e collaboratori attivi dell'azienda selezionata con lo stato
 * della nomina ad incaricato (art. 29 GDPR, tipo documento 20), esportabile
 * in Excel.
 *
 * Stato, in ordine di priorità: in attesa di firma (documento inviato o
 * pending); da inviare (nomina generata in bozza); agli atti (documento
 * firmato o approvato); da predisporre (nessuna nomina).
 */
class EmployeeNominationsWidget extends BaseWidget
{
    use IsCollapsible;

    protected string $view = 'filament.widgets.collapsible-table-widget';

    protected static ?int $sort = 13;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = '👥 Nomine dipendenti: da inviare e da firmare';

    private const NOMINATION_DOCUMENT_TYPE_ID = 20;

    /**
     * @var array<string, string>
     */
    private const STATES = [
        'pending' => 'Da firmare',
        'to_send' => 'Da inviare',
        'filed' => 'Agli atti',
        'missing' => 'Da predisporre',
    ];

    /**
     * @var array<string, string>
     */
    private const STATE_COLORS = [
        'pending' => 'warning',
        'to_send' => 'info',
        'filed' => 'success',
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
            ['label' => 'Ok', 'count' => (int) ($counts['filed'] ?? 0), 'color' => 'success'],
            ['label' => 'Da inviare', 'count' => (int) ($counts['to_send'] ?? 0), 'color' => 'info'],
            ['label' => 'Da firmare', 'count' => (int) ($counts['pending'] ?? 0), 'color' => 'warning'],
            ['label' => 'Da predisporre', 'count' => (int) ($counts['missing'] ?? 0), 'color' => 'danger'],
        ];
    }

    private static function nominationExists(string $statusCondition): string
    {
        return 'EXISTS (SELECT 1 FROM documents d WHERE d.documentable_type = \'employee\''
            .' AND d.documentable_id = employees.id AND d.deleted_at IS NULL'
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
            .' ELSE \'missing\' END';
    }

    private function baseQuery(): Builder
    {
        return Employee::query()
            ->where('company_id', Filament::getTenant()?->getKey())
            ->where('is_active', true)
            ->where(function (Builder $query): void {
                foreach (Employee::TITOLARE_ROLES as $role) {
                    $query->whereJsonDoesntContain('employees.employee_roles', $role);
                }
            })
            ->where(fn (Builder $query): Builder => $query
                ->where('employees.is_external', false)
                ->orWhereRaw('EXISTS (SELECT 1 FROM documents d WHERE d.documentable_type = \'employee\' AND d.documentable_id = employees.id AND d.deleted_at IS NULL AND d.document_type_id = '.self::NOMINATION_DOCUMENT_TYPE_ID.')'));
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                $this->baseQuery()
                    ->select('employees.*')
                    ->selectRaw('('.$this->stateSql().') as nomination_state')
            )
            ->defaultSort('last_name')
            ->columns([
                TextColumn::make('last_name')
                    ->label('Dipendente')
                    ->state(fn (Employee $record): string => $record->full_name)
                    ->url(fn (Employee $record): string => EmployeeResource::getUrl('edit', [
                        'record' => $record,
                        'relation' => array_search(DocumentsRelationManager::class, EmployeeResource::getRelations(), true),
                        'gdpr' => 1,
                    ]))
                    ->weight('bold')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),
                TextColumn::make('employee_roles')
                    ->label('Ruolo')
                    ->state(fn (Employee $record): string => collect($record->employee_roles)->filter()->map(fn (string $role): string => Str::ucfirst($role))->implode(', '))
                    ->wrap(),
                TextColumn::make('hired_at')
                    ->label('Data assunzione')
                    ->date('d/m/Y')
                    ->placeholder('N/D')
                    ->sortable(),
                TextColumn::make('nomination_state')
                    ->label('Nomina incaricato')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::STATES[$state] ?? $state)
                    ->color(fn (string $state): string => self::STATE_COLORS[$state] ?? 'gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('nomination_state')
                    ->label('Nomina incaricato')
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
                            ->withFilename(fn (): string => 'nomine-dipendenti-'.Str::slug((string) Filament::getTenant()?->name).'-'.now()->format('Ymd')),
                    ]),
            ])
            ->paginated([10, 25, 50]);
    }
}
