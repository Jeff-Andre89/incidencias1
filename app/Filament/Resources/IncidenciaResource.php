<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncidenciaResource\Pages;
use App\Filament\Resources\IncidenciaResource\RelationManagers;
use App\Models\Cliente;
use App\Models\Incidencia;
use App\Models\Solucion;
use App\Models\Tecnico;
use App\Models\TipoIncidencia;
use Filament\Tables\Actions\ActionGroup;

use Filament\Forms;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Navigation\NavigationItem;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Http\Controllers\IncidenciaController;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use phpDocumentor\Reflection\Types\Self_;

class IncidenciaResource extends Resource
{
    protected static ?string $model = Incidencia::class;

    protected static ?string $navigationIcon = 'heroicon-c-plus-circle';

    protected static ?int $navigationSort = 2;


    public static function getNavigationItems(): array
    {
        return [
            // Ítem para listar (opcional)
            NavigationItem::make(static::getNavigationLabel())
                ->url(static::getUrl('index'))
                ->icon(static::getNavigationIcon())
                ->isActiveWhen(fn(): bool => request()->routeIs(static::getRouteBaseName() . '.index')),

            // Ítem para crear directamente
            NavigationItem::make('Nueva Incidencia')
            ->url(static::getUrl('create'))
            ->icon('heroicon-o-plus')
                ->hidden(fn(): bool => !static::canCreate())
            ->isActiveWhen(fn(): bool => request()->routeIs(static::getRouteBaseName() . '.create')),
        ];
    }

    // inicio variables
    public $clienteTemp;

    // fin variables

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Datos de cliente')
                    ->schema([
                        Select::make('cliente_id')
                            ->label('Cliente')
                            ->relationship('cliente', 'ci')
                            ->options(Cliente::all()->pluck('ci', 'id'))
                            ->searchable(['ci', 'nombre'])
                            ->placeholder('# cédula del cliente')
                            ->required()
                            ->createOptionForm([
                                TextInput::make('nombre')
                                    ->label('Nombre')
                                    ->maxLength(100)
                                    ->required(),
                                TextInput::make('direccion')
                                    ->label('Dirección')
                                    ->maxLength(150)
                                    ->required(),
                                TextInput::make('telefono')
                                    ->label('Teléfono')
                                    ->tel()
                                    ->maxLength(12)
                                    ->required(),
                                TextInput::make('ci')
                                    ->label('Cédula')
                                    ->maxLength(13)
                                    ->unique(ignoreRecord: true)
                                    ->validationMessages([
                                        'unique' => 'La cédula ya está registrada',
                                    ])
                                    ->required(),

                            ])
                            ->afterStateUpdated(function ($state, callable $set) {

                                if ($state != null) {
                                    $clienteTemporal = Cliente::find($state);
                                    $set ('clienteNombre', $clienteTemporal->nombre);
                                    $set ('clienteDireccion', $clienteTemporal->direccion);
                                    $set ('clienteTelefono', $clienteTemporal->telefono);

                                }
                            })
                            ->afterStateHydrated(function ($state, callable $set) {
                                if ($state != null) {
                                    $clienteTemporal = Cliente::find($state);
                                    $set ('clienteNombre', $clienteTemporal->nombre);
                                    $set ('clienteDireccion', $clienteTemporal->direccion);
                                    $set ('clienteTelefono', $clienteTemporal->telefono);
                                }
                            })
                            ->reactive()
                            ->live()
                            ->preload(),

                        Placeholder::make('nombreCliente')
                            ->label('Nombre')
                            ->reactive()
                            ->content(

                                function (callable $get) {
                                    return $get('clienteNombre');
                                }),

                        Placeholder::make('direccionCliente')
                            ->label('Dirección')
                            ->content(function (callable $get) {
                                return $get('clienteDireccion');
                            }),
                        Placeholder::make('telefonoCliente')
                            ->label('Teléfono')
                            ->content(function (callable $get) {
                                return $get('clienteTelefono');
                            }),

                    ])->columns(4)
                    ->model(Incidencia::class),

                Section::make('Datos de incidencia')
                    ->schema([

                        Forms\Components\Placeholder::make('numero_incidencia')
                            ->hidden(function (callable $get, $operation) {
                                return $operation === 'create';
                            })
                            ->content(function ($state) {
                                //dd($state);
                                return $state;
                            }),

                        Forms\Components\Placeholder::make('orden_trabajo')
                            ->hidden(function ($state, callable $get, $operation) {
                                // dd($state);
                                return $operation === 'create' || $state === null;
                            })
                            ->content(function ($state) {
                                //dd($state);
                                return $state;
                            }),

                        Forms\Components\DatePicker::make('fecha_creacion')
                            ->required(),
                        Forms\Components\DatePicker::make('fecha_finalizacion')
                            ->hidden(fn(callable $get): bool => $get('estado') !== 'finalizado'),


                        Forms\Components\Select::make('prioridad')
                            ->label('Prioridad')
                            ->options([
                                'baja' => 'Baja',
                                'media' => 'Media',
                                'alta' => 'Alta',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('latitud')
                            ->numeric()
                            ->default(null),
                        Forms\Components\TextInput::make('longitud')
                            ->numeric()
                            ->default(null),
                        Forms\Components\Select::make('tipoIncidencia_id')
                            ->label('Tipo de incidencia')
                            //->relationship('tipoincidencia', 'nombre')
                            ->options(TipoIncidencia::all()->pluck('nombre', 'id'))
                            ->required(),

                        Forms\Components\Select::make('tecnico_id')
                            ->label('Tecnico')
                            //->relationship('tecnico', 'nombre')
                            ->options(Tecnico::all()->pluck('nombre', 'id'))
                            ->required(),


                        Forms\Components\Textarea::make('descripcion')
                            ->required()
                            ->columnSpanFull(),


                        Forms\Components\Textarea::make('observaciones')
                            ->hidden(fn(callable $get): bool => $get('estado') !== 'finalizado')
                            ->columnSpanFull(),


                        Forms\Components\Select::make('solucion_id')
                             ->options( Solucion::all()->pluck('nombre', 'id'))
                             ->hidden(fn(callable $get): bool => $get('estado') !== 'finalizado'),

                        /* Forms\Components\Select::make('user_id')
                             ->relationship('user', 'name')
                             ->default(null),*/

                    ])
                    ->columns(4)
                    ->model(Incidencia::class),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fecha_creacion')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fecha_finalizacion')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('numero_incidencia')
                    ->searchable(),
                Tables\Columns\TextColumn::make('orden_trabajo')
                    ->searchable(),
                Tables\Columns\TextColumn::make('prioridad'),
                Tables\Columns\TextColumn::make('estado')
                ->badge()
                ->color(fn ($state): string => match ($state) {
                    'pendiente' => 'warning',
                    'iniciada' => 'success',
                    'finalizado' => 'info',
                    'cancelada' => 'danger',
                    'suspendida' => 'gray',
                }),
             /*   Tables\Columns\TextColumn::make('latitud')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('longitud')
                    ->numeric()
                    ->sortable(),*/
                Tables\Columns\TextColumn::make('cliente.nombre')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tipoIncidencia.nombre')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tecnico.nombre')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('solucion.nombre')
                    ->sortable(),
                /*Tables\Columns\TextColumn::make('user.name')
                    ->sortable(),*/
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
                Tables\Filters\SelectFilter::make('estado')
                ->options([
                    'pendiente' => 'Pendiente',
                    'iniciada' => 'Iniciada',
                    'finalizado' => 'Finalizado',
                    'cancelada' => 'Cancelada',
                    'suspendida' => 'Suspendida',
                ])

            ])
            ->actions([

                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\EditAction::make(),
                ]),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIncidencias::route('/'),
            'create' => Pages\CreateIncidencia::route('/create'),
            'edit' => Pages\EditIncidencia::route('/{record}/edit'),
        ];
    }

    public static function dataCliente($state): array
    {
        return [
            'clienteTemp' => IncidenciaController::datosCliente($state),
        ];

    }
}
