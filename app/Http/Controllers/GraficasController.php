<?php

namespace App\Http\Controllers;

use App\Models\Incidencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GraficasController extends Controller
{
    //

    public function reporteIncidencias($data)
    {
        //dd($data);

        //$data = $data;
        $mes = strtotime($data['mesSeleccionado']);

        //dd($mes);

        // Construcción base de la consulta
        $query = Incidencia::with('solucion:id,nombre')
            ->whereMonth('fecha_finalizacion', date('m', $mes))
            ->whereYear('fecha_finalizacion', date('Y', $mes));

       // dd($query);

        // Aplicar filtro de técnico si existe
        if (!empty($data['tecnicoSeleccionado'])) {
            $query->where('tecnico_id', $data['tecnicoSeleccionado']);
        }

        // Ejecutar consulta y procesar resultados
        $datosSolucion = $query->select('solucion_id', DB::raw('COUNT(*) as value'))
            ->groupBy('solucion_id')
            ->get();

      // dd($datosSolucion);
        return $datosSolucion;

    }

    public function reporteTipoIncidencia($data)
    {
        $mes = strtotime($data['mesSeleccionado']);
        // Construcción base de la consulta

        $query = Incidencia::with('tipoIncidencia:id,nombre')
            ->whereMonth('fecha_finalizacion', date('m', $mes))
            ->whereYear('fecha_finalizacion', date('Y', $mes));

        // Aplicar filtro de técnico si existe

        if (!empty($data['tecnicoSeleccionado'])) {
            $query->where('tecnico_id', $data['tecnicoSeleccionado']);
        }

        // Ejecutar consulta y procesar resultados

        $datosTipoIncidencia = $query->select('tipoIncidencia_id', DB::raw('COUNT(*) as value'))
            ->groupBy('tipoIncidencia_id')
            ->get();

        return $datosTipoIncidencia;

    }

    public function cantidadIncidencias($data)
    {
        $mes = strtotime($data['mesSeleccionado']);


        // Construcción base de la consulta

        $query = Incidencia::where('estado', 'Finalizado')
            ->whereYear('fecha_finalizacion', date('Y', $mes));

        // Aplicar filtro de técnico si existe
        if (!empty($data['tecnicoSeleccionado'])) {
            $query->where('tecnico_id', $data['tecnicoSeleccionado']);
        }

        // Ejecutar consulta y procesar resultados

        $datosCantidadIncidencias = $query->select(
            DB::raw('MONTH(fecha_finalizacion) as mes'),
            DB::raw('COUNT(*) as cantidad')
        )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        return $datosCantidadIncidencias;
    }

}
