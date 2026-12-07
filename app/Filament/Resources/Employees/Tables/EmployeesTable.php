<?php

namespace App\Filament\Resources\Employees\Tables;

use App\Enums\SmartWorkingMode;
use App\Filament\Concerns\HasNominaIncaricatoBulkActions;
use App\Models\Employee;
use App\Services\DocumentGeneratorService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class EmployeesTable
{
    use HasNominaIncaricatoBulkActions;

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('first_name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('last_name')
                    ->label('Cognome')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('employee_roles')
                    ->label('Ruoli')
                    ->badge()
                    ->color('primary')
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where('employee_roles', 'like', "%{$search}%")),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('department')
                    ->label('Reparto')
                    ->badge()
                    ->color('gray')
                    ->searchable(),
                // Niente ->searchable(): Branch vive sulla connessione
                // condivisa mysql_unicooam, Employee su quella di default —
                // whereHas cross-connection non è eseguibile in una singola query.
                TextColumn::make('branch.name')
                    ->label('Sede')
                    ->placeholder('—'),
                TextColumn::make('job_title')
                    ->label('Mansione')
                    ->searchable(),
                TextColumn::make('smart_working_mode')
                    ->label('Smart Working')
                    ->badge(),
                TextColumn::make('hired_at')
                    ->label('Assunto il')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('smart_working_mode')
                    ->label('Smart Working')
                    ->options(SmartWorkingMode::options()),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('generate_nomina')
                    ->label('Nomina Art. 29 (PDF)')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('primary')
                    ->action(function (Employee $record, DocumentGeneratorService $service) {
                        $pdf = $service->generateNominaIncaricato($record);
                        $fileName = 'Nomina_Art29_'.Str::slug($record->full_name).'.pdf';

                        return response()->streamDownload(
                            fn () => print ($pdf->output()),
                            $fileName,
                            ['Content-Type' => 'application/pdf']
                        );
                    }),
                Action::make('generate_nda')
                    ->label('Accordo NDA (PDF)')
                    ->icon('heroicon-o-shield-check')
                    ->color('gray')
                    ->action(function (Employee $record, DocumentGeneratorService $service) {
                        $pdf = $service->generateAccordoRiservatezza($record);
                        $fileName = 'Accordo_NDA_'.Str::slug($record->full_name).'.pdf';

                        return response()->streamDownload(
                            fn () => print ($pdf->output()),
                            $fileName,
                            ['Content-Type' => 'application/pdf']
                        );
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    static::generateNominaBulkAction(),
                    static::downloadNominaBulkAction(),
                    static::uploadSignedNominaBulkAction(),
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
