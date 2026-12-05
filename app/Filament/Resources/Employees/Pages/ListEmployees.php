<?php

namespace App\Filament\Resources\Employees\Pages;

use App\Filament\Resources\Employees\EmployeeResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;
use Throwable;

class ListEmployees extends ListRecords
{
    protected static string $resource = EmployeeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync_organigramma')
                ->label('Aggiorna organigramma da unicooam')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->requiresConfirmation()
                ->modalDescription("Importa da unicooam dipendenti e collaboratori. Chi non è più nell'organigramma viene disattivato, mai cancellato.")
                ->action(function (): void {
                    try {
                        $exitCode = Artisan::call('suite:import', ['--only' => ['organigramma']]);
                    } catch (Throwable $e) {
                        report($e);
                        $exitCode = 1;
                    }

                    Notification::make()
                        ->title($exitCode === 0 ? 'Organigramma aggiornato' : 'Aggiornamento non riuscito: controlla i log')
                        ->color($exitCode === 0 ? 'success' : 'danger')
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
