<?php

namespace App\Filament\Pages;

use App\Filament\Resources\PagesResource\Widgets\CantidadIncidencias;
use App\Filament\Resources\PagesResource\Widgets\IncidenciasChart;
use App\Filament\Resources\PagesResource\Widgets\TipoIncidencias;
use App\Http\Controllers\GraficasController;
use App\Models\Incidencia;
use App\Models\Tecnico;

//use Filament\Actions\Action;
use App\Models\TipoIncidencia;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Infolists\Components\Fieldset;
use Filament\Pages\Page;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\VerticalAlignment;
use Illuminate\Support\Facades\DB;

class Reportes extends Page
{

    use HasPageShield;
    protected static ?string $navigationIcon = 'heroicon-m-chart-pie';

    protected static string $view = 'filament.pages.reportes';

    protected static ?string $navigationGroup = 'Reportes';



    public $mesSeleccionado;
    public $tecnicoSeleccionado;

    public static function make(): static
    {
        return parent::make()->columnSpan(6);
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make('Tecnicos')
                ->description('Seleccionar mes y tecnico para generar el reporte o solo mes para un reporte general')
                /*->headerActions([
                    Actions::make('Generar')
                ])*/
                ->schema([
                    DatePicker::make('mesSeleccionado')
                        ->format('Y-m')
                        ->required()
                        ->label('Seleccionar Mes'),
                    //->afterStateUpdated(),
                    Select::make('tecnicoSeleccionado')
                        ->label('Seleccionar Tecnico')
                        ->options(Tecnico::all()->pluck('nombre', 'id'))
                        ->searchable()
                        //->required()
                        ->placeholder('Seleccionar Tecnico'),
                    Actions::make([
                        Action::make('Generar')
                            ->action(fn() => $this->datosReporte($this->form->getState())),

                    ])
                        ->alignment(Alignment::Center)
                        ->verticalAlignment(VerticalAlignment::End)


                ])->columns(3)


        ];
    }

    public function datosReporte($data)
    {

        $datosSolucion = (new GraficasController())->reporteIncidencias($data);
        $datosTipoIncidencia = (new GraficasController())->reporteTipoIncidencia($data);

        //dd($datosSolucion, $datosTipoIncidencia);

        $datosCantidadIncidencias = (new GraficasController())->cantidadIncidencias($data)
            ->mapWithKeys(fn($item) => [
                \DateTime::createFromFormat('!m', $item->mes)->format('F') => $item->cantidad
            ])
            ->toArray();




        if ($datosSolucion->isEmpty() && $datosTipoIncidencia->isEmpty() && $datosCantidadIncidencias->isEmpty()) {
            $this->dispatch('actualizarDatosActividades', datos: []);
            $this->dispatch('actualizarDatosTipoIncidencias', datos: []);
            $this->dispatch('actualizarDatosCantidadIncidencias', datos: []);
            return;
        }

        // Datos de soluciones para grafico
        $total = $datosSolucion->sum('value');
        $datosTotal = $datosSolucion->mapWithKeys(fn($item) => [
            $item->solucion->nombre => $total > 0 ? round(($item->value / $total) * 100) : 0
        ])->toArray();

        $this->dispatch('actualizarDatosActividades', datos: $datosTotal);


        // Datos de tipo de incidencia para grafico
        $totalTipoIncidencia = $datosTipoIncidencia->sum('value');
        $datosTipoIncidenciaTotal = $datosTipoIncidencia->mapWithKeys(fn($item) => [
            $item->tipoIncidencia->nombre => $totalTipoIncidencia > 0 ? round(($item->value / $totalTipoIncidencia) * 100) : 0
        ])->toArray();
        $this->dispatch('actualizarDatosTipoIncidencias', datos: $datosTipoIncidenciaTotal);

        // Datos de cantidad de incidencias para grafico

        $this->dispatch('actualizarDatosCantidadIncidencias', datos: $datosCantidadIncidencias);


    }

    protected function getFooterWidgets(): array
    {
        return [

                TipoIncidencias::class,
                IncidenciasChart::class,
                CantidadIncidencias::class,

        ];
    }

}
