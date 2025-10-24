<?php

namespace App\Filament\Resources\TipoIncidenciaResource\Pages;

use App\Filament\Resources\TipoIncidenciaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTipoIncidencia extends EditRecord
{
    protected static string $resource = TipoIncidenciaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
