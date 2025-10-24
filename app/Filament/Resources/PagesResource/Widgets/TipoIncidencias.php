<?php

namespace App\Filament\Resources\PagesResource\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Incidencia;
use Carbon\Carbon;
use Livewire\Attributes\On;

class TipoIncidencias extends ChartWidget
{
    protected static ?string $heading = 'Grafica soluciones atendidas';

    public ?string $filter = null;

    public $datosTecnicos = [];

    #[On('actualizarDatosActividades')]

    public function actualizarDatos($datos)
    {
        $this->datosTecnicos = $datos;
        //dd($this->datosTecnicos);
    }

    protected function getData(): array
    {

        return [
            //
            'datasets' => [
                [
                    'label' => 'Soluciones',
                    'data' => array_values($this->datosTecnicos),
                    'backgroundColor' => [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                    ],
                ],
            ],
            'labels' => array_keys($this->datosTecnicos),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    public function getDescription(): ?string
    {
        return '% de soluciones atendidas';
    }


}
