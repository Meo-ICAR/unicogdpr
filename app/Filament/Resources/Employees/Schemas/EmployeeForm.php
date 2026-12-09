<?php

namespace App\Filament\Resources\Employees\Schemas;

use App\Enums\SmartWorkingMode;
use App\Models\EmployeeType;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dati Anagrafici e Contatti')
                    ->columnSpanFull()
                    ->icon('heroicon-o-user')
                    ->columns(2)
                    ->schema([
                        TextInput::make('first_name')
                            ->label('Nome')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('last_name')
                            ->label('Cognome')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('tax_code')
                            ->label('Codice Fiscale')
                            ->maxLength(16),
                        TextInput::make('email')
                            ->label('Email Aziendale / Personale')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('Telefono')
                            ->tel()
                            ->maxLength(50),
                        Select::make('user_id')
                            ->label('Account Utente di Sistema')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload(),
                    ]),

                Section::make('Inquadramento Aziendale e Ruolo')
                    ->columnSpanFull()
                    ->icon('heroicon-o-briefcase')
                    ->columns(2)
                    ->schema([
                        Select::make('employee_type_id')
                            ->label('Tipo / Ruolo')
                            ->relationship('employeeType', 'name')
                            ->searchable()
                            ->preload(),
                        TagsInput::make('employee_roles')
                            ->label('Ruoli')
                            ->helperText('Determinano il modello di nomina e le istruzioni (es. istruttore, commerciale, dipendente).')
                            ->suggestions(fn (): array => EmployeeType::query()->orderBy('name')->pluck('name')->filter()->values()->all())
                            ->columnSpanFull(),
                        Select::make('branch_id')
                            ->label('Sede')
                            ->relationship(
                                'branch',
                                'name',
                                modifyQueryUsing: fn (Builder $query) => $query->where('company_id', Filament::getTenant()?->id),
                            )
                            ->searchable()
                            ->preload(),
                        Select::make('smart_working_mode')
                            ->label('Smart Working')
                            ->options(SmartWorkingMode::options())
                            ->default(SmartWorkingMode::NonConcesso->value)
                            ->required(),
                        TextInput::make('department')
                            ->label('Reparto / Area')
                            ->maxLength(255)
                            ->placeholder('Es. Amministrazione, IT, Risorse Umane'),
                        TextInput::make('job_title')
                            ->label('Mansione / Ruolo')
                            ->maxLength(255)
                            ->placeholder('Es. Responsabile Trattamento Dati, Sviluppatore'),
                        TextInput::make('oam_code')
                            ->label('Codice OAM (se applicabile)')
                            ->maxLength(100),
                        DatePicker::make('oam_at')
                            ->label('Data iscrizione OAM'),
                        TextInput::make('ivass_code')
                            ->label('Codice IVASS (se applicabile)')
                            ->maxLength(100),
                        DatePicker::make('ivass_at')
                            ->label('Data iscrizione IVASS'),
                        DatePicker::make('hired_at')
                            ->label('Data Assunzione'),
                        DatePicker::make('terminated_at')
                            ->label('Data Fine Rapporto'),
                    ]),
            ]);
    }
}
