<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // ── 1. Dati Anagrafici e Fiscali ─────────────────────────────
                Section::make('Dati Anagrafici e Fiscali')
                    ->columnSpanFull()
                    ->icon('heroicon-o-building-office-2')
                    ->columns(2)
                    ->schema([
                        Select::make('holding_id')
                            ->label('Holding / Gruppo Societario')
                            ->relationship('holding', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn () => Auth::user()?->holding_id)
                            ->disabled(fn () => ! empty(Auth::user()?->holding_id))
                            ->dehydrated()
                            ->nullable()
                            ->helperText('Associa questa azienda a un gruppo o holding (lasciare vuoto se autonoma)')
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Ragione Sociale / Denominazione')
                            ->placeholder('Es. Acme S.r.l.')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('vat_number')
                            ->label('Partita IVA')
                            ->placeholder('Es. IT12345678901')
                            ->maxLength(50),

                        TextInput::make('microsoft_tenant_id')
                            ->label('Tenant Microsoft 365')
                            ->placeholder('GUID del tenant o dominio, es. azienda.onmicrosoft.com')
                            ->helperText('Serve a collegare le caselle Microsoft 365 con OAuth. Se vuoto, si ricava dal dominio della casella.')
                            ->maxLength(255),

                        TextInput::make('tax_code')
                            ->label('Codice Fiscale')
                            ->placeholder('Es. 12345678901 o RSSMRA80A01H501U')
                            ->maxLength(50),

                        TextInput::make('address')
                            ->label('Sede Legale')
                            ->placeholder('Via / Piazza, Civico, CAP, Città (Provincia)')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('phone')
                            ->label('Recapito Telefonico Aziendale')
                            ->tel()
                            ->placeholder('Es. +39 02 1234567')
                            ->maxLength(50),

                        TextInput::make('pec')
                            ->label('Indirizzo PEC Ufficiale')
                            ->email()
                            ->placeholder('azienda@pec.it')
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email DPO / Privacy')
                            ->email()
                            ->placeholder('dpo@azienda.it')
                            ->helperText('Contatto privacy riportato nei documenti generati (informativa, procedure).')
                            ->maxLength(255),

                        Toggle::make('is_active')
                            ->label('Cliente Attivo')
                            ->helperText('Disattiva per marcare come lead/prospect non ancora cliente')
                            ->default(false),

                        Textarea::make('notes')
                            ->label('Note')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                // ── 2. Costi e Fatturazione ───────────────────────────────────
                Section::make('Costi e Fatturazione')
                    ->columnSpanFull()
                    ->icon('heroicon-o-banknotes')
                    ->columns(2)
                    ->schema([
                        TextInput::make('startup_cost')
                            ->label('Costo Startup')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01),

                        TextInput::make('monthly_cost')
                            ->label('Costo Mensile')
                            ->numeric()
                            ->prefix('€')
                            ->step(0.01),

                        TextInput::make('advance_percentage')
                            ->label('% Anticipo')
                            ->numeric()
                            ->suffix('%')
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(100),

                        TextInput::make('balance_percentage')
                            ->label('% Saldo')
                            ->numeric()
                            ->suffix('%')
                            ->step(0.01)
                            ->minValue(0)
                            ->maxValue(100),

                        Select::make('billing_frequency')
                            ->label('Periodicità Fatturazione')
                            ->options([
                                'mensile' => 'Mensile',
                                'trimestrale' => 'Trimestrale',
                                'semestrale' => 'Semestrale',
                                'annuale' => 'Annuale',
                            ]),

                        DatePicker::make('payment_start_date')
                            ->label('Data Inizio Pagamento')
                            ->native(false),
                    ]),

                // ── 3. Figure Aziendali e Referenti ──────────────────────────
                Section::make('Figure Aziendali e Referenti')
                    ->columnSpanFull()
                    ->icon('heroicon-o-user-group')
                    ->columns(2)
                    ->schema([
                        TextInput::make('property_name')
                            ->label('Titolare / Legale Rappresentante')
                            ->placeholder('Nome e Cognome')
                            ->maxLength(255),

                        TextInput::make('property_email')
                            ->label('Email Titolare / Amministrazione')
                            ->email()
                            ->placeholder('amministrazione@azienda.it')
                            ->maxLength(255),

                        TextInput::make('referee')
                            ->label('Referente Privacy / Contatto Interno')
                            ->placeholder('Nome e Cognome Referente')
                            ->maxLength(255),

                        TextInput::make('email_referee')
                            ->label('Email Referente Privacy')
                            ->email()
                            ->placeholder('privacy@azienda.it')
                            ->maxLength(255),

                        TextInput::make('it_name')
                            ->label('Referente IT / Sistemi')
                            ->placeholder('Nome e Cognome Resp. IT')
                            ->maxLength(255),

                        TextInput::make('email_it')
                            ->label('Email Referente IT')
                            ->email()
                            ->placeholder('it@azienda.it')
                            ->maxLength(255),
                    ]),
            ]);
    }
}
