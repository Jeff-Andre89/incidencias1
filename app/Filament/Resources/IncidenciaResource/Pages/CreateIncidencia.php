<?php

namespace App\Filament\Resources\IncidenciaResource\Pages;

use App\Filament\Resources\IncidenciaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CreateIncidencia extends CreateRecord
{
    protected static string $resource = IncidenciaResource::class;

     protected function mutateFormDataBeforeCreate(array $data): array
{


        $data['user_id'] = Auth::id();
        $data['numero_incidencia'] = 'INC-' . now()->format('ymdHis');
        $data['estado'] = 'pendiente';


    //dd($data);

    return $data;
}

}
