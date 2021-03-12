<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GetReporteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        set_time_limit(300);
        $id_reporte = $request->id_reporte;
        $numero_grupo = $request->num_grupo;
        $numero_proceso = $request->num_proceso;
        $numero_muestra = $request->num_muestra;
        $anho = $request->num_anho;
        $tipo_fecha = $request->tipo_fecha;
        $fecha_desde = $request->fecha_desde;
        $fecha_hasta = $request->fecha_hasta;
        $id_filtro_matriz = $request->id_filtro_matriz;

        $ubicacion_python = "C:\Python38\python.exe";
        

        if ($id_reporte == "2") {
            $ubicacion_script = env('RUTA_SCRIPT_VALORIZACION', 'C:\Users\jhony.diaz\Documents\servicio\edd2\GenerarValorizacion.py');
            if (count($id_filtro_matriz) > 0) {
                $filtro_extra = "AND MX.CDMATRIZ IN (".implode(",", $id_filtro_matriz).")";
            } else {
                $filtro_extra = "";
            }
            $comando = $ubicacion_python." ".$ubicacion_script.' "'.$numero_grupo.'" "'.$numero_proceso.'" "'.$numero_muestra.'" "'.$anho.'" "'.$tipo_fecha.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$id_reporte.'" "'.$filtro_extra.'"';
            //return $comando;
            $nombre_archivo = exec($comando);
        } elseif (count($id_filtro_matriz) > 0) {
            $ubicacion_script = env('RUTA_SCRIPT_VALORIZACION', 'C:\Users\jhony.diaz\Documents\servicio\edd2\GenerarValorizacion.py');
            $filtro_extra = "AND MX.CDMATRIZ IN (".implode(",", $id_filtro_matriz).") AND A.DTPUBLICACAO IS NOT NULL";
            $comando = $ubicacion_python." ".$ubicacion_script.' "'.$numero_grupo.'" "'.$numero_proceso.'" "'.$numero_muestra.'" "'.$anho.'" "'.$tipo_fecha.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$id_reporte.'" "'.$filtro_extra.'"';
            //return $comando;
            $nombre_archivo = exec($comando);
        } else {
            $ubicacion_script = env('RUTA_SCRIPT', 'C:\Users\jhony.diaz\Documents\servicio\edd2\GenerarEdd.py');
            $comando = $ubicacion_python." ".$ubicacion_script.' "'.$numero_grupo.'" "'.$numero_proceso.'" "'.$numero_muestra.'" "'.$anho.'" "'.$tipo_fecha.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$id_reporte.'"';
            $nombre_archivo = exec($comando);
        }
        return $nombre_archivo;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
