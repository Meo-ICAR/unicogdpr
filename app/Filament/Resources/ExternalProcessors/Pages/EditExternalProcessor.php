<?php

namespace App\Filament\Resources\ExternalProcessors\Pages;

use App\Filament\Resources\ExternalProcessors\ExternalProcessorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Log;

class EditExternalProcessor extends EditRecord
{
    protected static string $resource = ExternalProcessorResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    /**
     * Ignora le chiamate a un componente senza chiave (inviate dal browser da una pagina non aggiornata)
     * e le registra nel log per individuare il componente che le genera.
     *
     * @param  array<int|string, mixed>  $arguments
     */
    public function callSchemaComponentMethod(?string $componentKey, string $method, array $arguments = []): mixed
    {
        if ($componentKey === null) {
            Log::warning('callSchemaComponentMethod senza chiave', [
                'method' => $method,
                'arguments' => $arguments,
                'calls' => request()->input('components.0.calls'),
                'updates' => array_keys((array) request()->input('components.0.updates', [])),
            ]);

            return null;
        }

        return parent::callSchemaComponentMethod($componentKey, $method, $arguments);
    }
}
