<?php

namespace App\Filament\Resources\IncidenciaResource\Pages;

use App\Filament\Resources\IncidenciaResource;
use App\Http\Controllers\IncidenciaController;
use App\Models\Fotografia;
use App\Models\Incidencia;
use App\Models\Material;
use App\Models\Serializado;
use App\Models\Solucion;
use Filament\Actions;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms\Components\Textarea;

class EditIncidencia extends EditRecord
{
    protected static string $resource = IncidenciaResource::class;

    protected function getHeaderActions(): array
    {
        return [

            Actions\DeleteAction::make(),

            Actions\Action::make('Iniciar')
                ->label('Iniciar')
                ->hidden(fn() => in_array($this->record->estado, [
                    'iniciada',
                    'finalizado',
                    'cancelada']))
                ->requiresConfirmation()
                ->action(fn() => IncidenciaController::inicioActividad(
                    Incidencia::find($this->record->id)
                ))
                ->color('success')
                ->icon('heroicon-o-check'),

            Actions\Action::make('Material')
                ->label('Agregar Material')
                ->mountUsing(function (Form $form, Incidencia $record) {
                    $form->fill([
                        'materiales' => $record->materiales->map(function ($material) {
                            return [
                                'id' => $material->id,
                                'pivot' => [
                                    'cantidad' => $material->pivot->cantidad,
                                    'serializado_id' => $material->pivot->serializado_id,
                                ],
                                'estado_id' => optional(\App\Models\Serializado::find($material->pivot->serializado_id))->estado,
                            ];
                        })->toArray(),
                    ]);
                })
                ->form([
                    Repeater::make('materiales')
                        //->disabled()
                        //->relationship('materiales')
                        ->schema([
                            Select::make('id')
                                ->label('Material')
                                ->required()
                                ->options(Material::pluck('nombre', 'id')->toArray())
                                ->searchable()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $set('pivot.serializado_id', null);
                                    $set('pivot.estado_id', null);
                                }),
                            TextInput::make('pivot.cantidad')
                                ->label('Cantidad')
                                ->reactive()
                                ->required(),

                            Select::make('pivot.serializado_id')
                                //>relationship('serializados', 'serie')
                                ->label('Serie')
                                ->required()
                                ->options(function (callable $get) {
                                    $materialId = $get('id');
                                    return $materialId
                                        ? Serializado::where('material_id', $materialId)
                                            ->where('estado', 'bodega')
                                            ->pluck('serie', 'id')
                                            ->toArray()
                                        : [];
                                })
                                ->searchable()
                                ->hidden(function (callable $get) {
                                    $materialId = $get('id');
                                    $material = Material::find($materialId);
                                    return $material && $material->tipo == 'Generico';
                                })
                                ->reactive(),


                            Select::make('estado_id')
                                ->label('Estado')
                                ->required()
                                ->options([ // Opciones de estado
                                    'Disponible' => 'Disponible',
                                    'Vendido' => 'Vendido',
                                    'Instalado' => 'Instalado',
                                    'Dañado' => 'Dañado',
                                    'Devuelto' => 'Devuelto',
                                    'Retirado' => 'Retirado',
                                ])
                                ->hidden(function (callable $get) {
                                    // Ocultar este campo si el material seleccionado no es serializado
                                    $materialId = $get('id');
                                    $material = Material::find($materialId);
                                    return $material && $material->tipo === 'Generico';
                                })
                                ->reactive(),
                        ])->columns(4),

                ])
                ->color('primary')
                ->action(function (array $data, ?Incidencia $record) {

                    IncidenciaController::material(
                        Incidencia::find($this->record->id),
                        $data
                    );

                })
                ->hidden(function () {
                    $estado = $this->record->estado;
                    $user = auth()->user();

                    // Técnicos no pueden ver el botón si el estado está en esta lista
                    if ($user->hasRole('tecnico')) {
                        return in_array($estado, ['finalizado', 'pendiente', 'suspendida', 'cancelada']);
                    }

                    // Para otros roles (como admin), solo se oculta en estos estados
                    return in_array($estado, ['pendiente', 'suspendida', 'cancelada']);
                }
                ),

            Actions\Action::make('Finalizar')
                ->form([
                    Select::make('solucion_id')
                        ->label('Solución')
                        ->options(Solucion::all()->pluck('nombre', 'id'))
                        ->required()
                        ->placeholder('Seleccione una solución'),
                    Textarea::make('observaciones')
                        ->label('Observaciones')
                        ->placeholder('Escriba las observaciones')
                        ->default(fn() => $this->record->observaciones ?? '')
                        ->required()
                        ->rows(2),
                    FileUpload::make('fotografia')
                        ->label('Fotografía')
                        ->placeholder('Suba una fotografía')
                        ->disk('public')
                        ->directory(fn() => 'fotografias/' . $this->record->numero_incidencia)
                        ->multiple()
                        ->preserveFilenames(false)
                        ->columnSpanFull(),
                ])
                ->action(function ($data) {
                    // dd($data['fotografia']);
                    IncidenciaController::finalizarActividad(
                        Incidencia::find($this->record->id),
                        $data

                    );

                })
                ->color('success')
                ->hidden(fn() => in_array($this->record->estado, [
                    'finalizado',
                    'suspendida',
                    'cancelada',
                    'pendiente'])),


            Actions\Action::make('Suspender')
                ->form([
                    Textarea::make('observaciones')
                        ->label('Observaciones')
                        ->placeholder('Escriba las observaciones')
                        ->default(fn() => $this->record->observaciones ?? '')
                        ->required()
                        ->rows(2)
                ])
                ->action(function ($data) {
                    IncidenciaController::suspenderActividad(
                        Incidencia::find($this->record->id),
                        $data['observaciones']
                    );

                })
                ->color('info')
                ->hidden(fn() => in_array($this->record->estado, [
                    'suspendida',
                    'finalizado',
                    'cancelada',
                    'pendiente'])),


            Actions\Action::make('Cancelar')
                ->hidden(fn() => in_array($this->record->estado, [
                    'cancelada',
                    'finalizado',
                    'iniciada'])),

            Actions\Action::make('Fotografias')
                ->color('success')
                //->action(fn ($this->record)=> null)
                ->hidden(fn() => in_array($this->record->estado, [
                    'pendiente',
                    'iniciada',
                    'suspendida',
                    'cancelada',
                ]))
                ->modalHeading('Fotografías de la incidencia')
                ->form(function ($record) {
                    $fotografia = collect(Fotografia::where('incidencia_id', $record->id)->get()->map(function ($foto) {
                        return [
                            'id' => $foto['id'],
                            'nombre' => $foto['nombre'],
                            'ruta' => $foto['ruta'],
                        ];
                    }));
                    $campos = $fotografia->map(fn($fotoPath) =>
                        //dd($fotoPath),
                    ViewField::make('foto_' . $fotoPath['id'])
                        ->view('filament.components.foto')
                        ->viewData([
                            'url' => asset('storage/' . $fotoPath['ruta']),
                        ])
                    )->toArray();
                    return [
                        // dd($campos),
                        Grid::make(2)->schema($campos),
                    ];

                }),

            Actions\Action::make('Mapa')
                ->url(fn() => 'https://www.google.com/maps/search/?api=1&query=' . $this->record->latitud . ',' . $this->record->longitud)
                ->openUrlInNewTab()
                ->color('info')
                ->icon('heroicon-o-map'),


        ];
    }
}
