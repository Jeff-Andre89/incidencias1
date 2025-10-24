<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Fotografia;
use App\Models\Incidenca_Material;
use App\Models\Incidencia;
use App\Models\Serializado;
use App\Models\Tecnico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class IncidenciaController extends Controller
{
    //

    public static function inicioActividad($id)
    {

        Incidencia::where('id', $id->id)->update(['estado' => 'iniciada']);

    }

    public static function suspenderActividad($id, $data)
    {

        Incidencia::where('id', $id->id)->update(['estado' => 'suspendida', 'observaciones' => $data]);

    }

    public static function finalizarActividad($id, $data)
    {

       // dd($tecnico->nombre);

        Incidencia::where('id', $id->id)->update([
            'estado' => 'finalizado',
            'fecha_finalizacion' => date('Y-m-d H:i'),
            'observaciones' => $data['observaciones'],
            'solucion_id' => $data['solucion_id']]);

        $tecnico = Tecnico::find($id->tecnico_id);

        if (isset($data['fotografia']) && !empty($data['fotografia'])) {
            $directorio = "fotografias/{$id->numero_incidencia}/";

            // Asegurarse que el directorio existe
            if (!Storage::disk('public')->exists($directorio)) {
                Storage::disk('public')->makeDirectory($directorio);
            }

            foreach ($data['fotografia'] as $rutaTemporal) {
                // Obtener información del archivo
                $nombreOriginal = basename($rutaTemporal);
                $extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);

                // Nuevo nombre: "ID_TECNICO_TIMESTAMP.EXT"
                $nombreTecnico = Str::slug($id->tecnico->nombre, '_');
                $nuevoNombre = "{$id->numero_incidencia}_{$nombreTecnico}_" . time() . '.' . $extension;


                // Mover el archivo al directorio final
                $rutaFinal = Storage::disk('public')->move(
                    $rutaTemporal,
                    $directorio . $nuevoNombre
                );

                // Guardar en DB
                Fotografia::create([
                    'incidencia_id' => $id->id,
                    'nombre' => $nuevoNombre,
                    'ruta' => $directorio . $nuevoNombre
                ]);
            }
        }

    }

    public static function material(Incidencia $incidencia, array $data)
    {
        $incidencia->materiales()->detach();

        foreach ($data['materiales'] as $item) {

            $incidencia->materiales()->attach($item['id'],
            [
                'cantidad' => $item['pivot']['cantidad'],
                'serializado_id' => $item['pivot']['serializado_id'],

            ]);

           if (!empty($item['pivot']['serializado_id'])) {
               Serializado::where('id', $item['pivot']['serializado_id'])->update([
                   'estado'=> $item['estado_id']
               ]);
           }
        }

    }


}
