<?php

namespace App\Filament\Widgets;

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

    protected static ?string $heading = '👥 Nomine dipendenti da inviare e in attesa firma';

    private const NOMINATION_DOCUMENT_TYPE_ID = 20;

    /**
     * @var array<string, string>
     */
    private const STATES = [
        'pending' => 'In attesa firma',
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

    public function getWidgetBadge(): ?string
    {
        $count = $this->baseQuery()
            ->whereRaw('('.$this->stateSql().') IN (?, ?)', ['pending', 'to_send'])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public function getWidgetBadgeColor(): string
    {
        return 'warning';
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
            ->where('is_active', true);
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
