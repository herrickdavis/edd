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
        $modelo = $request->modelo;

        $ubicacion_python = env('RUTA_PYTHON',"C:\Python38\python.exe");

        if($modelo == "0" || $modelo == 0){ // Horizontal
            if ($id_reporte == "-1") {
                $ubicacion_script = env('RUTA_SCRIPT_VALORIZACION', 'D:\Servicio\edd2\GenerarValorizacion.py');
                if (count($id_filtro_matriz) > 0) {
                    $filtro_extra = "AND MX.CDMATRIZ IN (".implode(",", $id_filtro_matriz).")";
                } else {
                    $filtro_extra = "";
                }
                $comando = $ubicacion_python." ".$ubicacion_script.' "'.$numero_grupo.'" "'.$numero_proceso.'" "'.$numero_muestra.'" "'.$anho.'" "'.$tipo_fecha.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$id_reporte.'" "'.$filtro_extra.'"';
                //return $comando;
                $nombre_archivo = exec($comando);
            } elseif (count($id_filtro_matriz) > 0) {
                $ubicacion_script = env('RUTA_SCRIPT', 'D:\Servicio\edd2\GenerarEdd.py');
                $filtro_extra = "AND MX.CDMATRIZ IN (".implode(",", $id_filtro_matriz).") AND A.DTPUBLICACAO IS NOT NULL";
                $comando = $ubicacion_python." ".$ubicacion_script.' "'.$numero_grupo.'" "'.$numero_proceso.'" "'.$numero_muestra.'" "'.$anho.'" "'.$tipo_fecha.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$id_reporte.'" "'.$filtro_extra.'"';
                //return $comando;
                $nombre_archivo = exec($comando);
            } else {
                $ubicacion_script = env('RUTA_SCRIPT', 'D:\Servicio\edd2\GenerarEdd.py');
                $comando = $ubicacion_python." ".$ubicacion_script.' "'.$numero_grupo.'" "'.$numero_proceso.'" "'.$numero_muestra.'" "'.$anho.'" "'.$tipo_fecha.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$id_reporte.'"';
                $nombre_archivo = exec($comando);
            }

            return $nombre_archivo;
        }else{
            if($modelo == "1" || $modelo == 1){
                if($id_reporte == 104 || $id_reporte == "104"){
                    set_time_limit(500);
                    //D:\\Servicio\\quellaveco\\Consolidados\\
                    $id_reporte = $request->id_reporte;
                    $numero_grupo = $request->num_grupo;
                    $numero_proceso = $request->num_proceso;
                    $numero_muestra = $request->num_muestra;
                    $anho = $request->num_anho;
                    $tipo_fecha = $request->tipo_fecha;
                    $fecha_desde = $request->fecha_desde;
                    $fecha_hasta = $request->fecha_hasta;
                    $id_filtro_matriz = $request->id_filtro_matriz;
                    $modelo = "1";
                    //$tipo = $request->tipo;
    
                    $path_python = 'C:\Python38\python.exe';
                    $path_script = 'D:\Servicio\Hudbay_Generador';
                    if($modelo == "1" || $modelo == 1){                             // WebLims              - Python
                        if($id_filtro_matriz[0] == "13"){ //if($tipo == 1) {        // Agua                 - Agua
                            $tipo = "agua_v2";
                        } elseif($id_filtro_matriz[0] == "157"){ //if($tipo == 2) { // CHI Agua-Bebida      - Agua_bebida
                            $tipo = "agua_bebida_v2";
                        } elseif($id_filtro_matriz[0] == "16"){ //if($tipo == 3) {  // Aire                 - Aire
                            $tipo = "aire_v2";
                        } elseif($id_filtro_matriz[0] == "71"){ //if($tipo == 4) {  // Aguas Residuales     - agua_residual_domestica
                            $tipo = "agua_residual_domestica_v2";
                        } elseif($id_filtro_matriz[0] == "104"){ //if($tipo == 5) { // PER - Aguas Residuales - agua_residual_industrial
                            $tipo = "agua_residual_industrial_v2";
                        } elseif($id_filtro_matriz[0] == "160"){ //if($tipo == 6) { // CHI - Agua Superficial - agua_superficial
                            $tipo = "agua_superficial_v2";
                        } elseif($id_filtro_matriz[0] == "40"){ //if($tipo == 7) {  // Vibraciones  - Vibraciones
                            $tipo = "vibraciones_v2";
                        }elseif($id_filtro_matriz[0] == "12"){                      // Sedimentos  - Sedimentos
                            $tipo = "sedimentos_v2";
                        }
                        // }elseif($id_filtro_matriz[0] == "7"){                       // AR           - Corriente Marina
                        //     $tipo = "corrientemarina_v2";
                        // }elseif($id_filtro_matriz[0] == "151"){                     // COL - Sedimentos Marinos -  Sedimentos Marino
                        //     $tipo = "Sedimento_Marinos_v2";
                        // }elseif($id_filtro_matriz[0] == "172"){                     // POLVO        - Polvo Sedimentable
                        //     $tipo = "polvosedimentable_v2";
                        // }
                    }
                    //$tipo = "agua";
                    //C:\Python38\python.exe D:\Servicio\quellaveco\agua_v2.py "15041" "" "" "2023" "" "" ""
                    $ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "'.$numero_proceso.'" "'.$numero_grupo.'" "'.$numero_muestra.'" "'.$anho.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$tipo_fecha.'" "'.$modelo.'"';
                    //$ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "" "118385" "" "2023" "" "" "1" "1"';
    
                    $nombre_archivo = exec($ubicacion);
    
                    //return response()->download('C:\\xampp\\htdocs\\quellaveco\\public\\Consolidados\\'.$nombre_archivo,$tipo.'xlsx');
                    return response()->download('D:\\Servicio\\Hudbay_Generador\Consolidados\\'.$nombre_archivo,$tipo.'xlsx');
    
                    // C:\Python38\python.exe D:\Servicio\quellaveco\Consolidados\agua.py "" "118385" "" "2023" "" "" ""
                    //C:\Python38\python.exe D:\Servicio\quellaveco\corriente_marina.py "" "118385" "" "2023" "" "" ""
                }else if($id_reporte == 103 || $id_reporte == "103"){
                    set_time_limit(500);
                    //D:\\Servicio\\quellaveco\\Consolidados\\
                    $id_reporte = $request->id_reporte;
                    $numero_grupo = $request->num_grupo;
                    $numero_proceso = $request->num_proceso;
                    $numero_muestra = $request->num_muestra;
                    $anho = $request->num_anho;
                    $tipo_fecha = $request->tipo_fecha;
                    $fecha_desde = $request->fecha_desde;
                    $fecha_hasta = $request->fecha_hasta;
                    $id_filtro_matriz = $request->id_filtro_matriz;
                    $modelo = "1";
                    //$tipo = $request->tipo;
    
                    $path_python = 'C:\Python38\python.exe';
                    $path_script = 'D:\Servicio\quellaveco';
                    if($modelo == "1" || $modelo == 1){                             // WebLims      - Python
                        if($id_filtro_matriz[0] == "13"){ //if($tipo == 1) {        // Agua         - Agua
                            $tipo = "agua_v2";
                        } elseif($id_filtro_matriz[0] == "70"){ //if($tipo == 2) {  // Agua de Mar  - Agua Mar
                            $tipo = "aguamar_v2";
                        } elseif($id_filtro_matriz[0] == "16"){ //if($tipo == 3) {  // Aire          - Aire
                            $tipo = "aire_v2";
                        } elseif($id_filtro_matriz[0] == "28"){ //if($tipo == 4) {  // Roca          - Roca
                            $tipo = "roca_v2";
                        } elseif($id_filtro_matriz[0] == "19"){ //if($tipo == 5) {  // PER - Ruido Ambiental - Ruido
                            $tipo = "ruido_v2";
                        } elseif($id_filtro_matriz[0] == "12"){ //if($tipo == 6) {  // Sedimento    - Sedimentos
                            $tipo = "sedimentos_v2";
                        } elseif($id_filtro_matriz[0] == "40"){ //if($tipo == 7) {  // Vibraciones  - Vibraciones
                            $tipo = "vibraciones_v2";
                        }elseif($id_filtro_matriz[0] == "109"){                     // PER - Suelo  - Suelo
                            $tipo = "suelo_v2";
                        }elseif($id_filtro_matriz[0] == "7"){                       // AR           - Corriente Marina
                            $tipo = "corrientemarina_v2";
                        }elseif($id_filtro_matriz[0] == "151"){                     // COL - Sedimentos Marinos -  Sedimentos Marino
                            $tipo = "Sedimento_Marinos_v2";
                        }elseif($id_filtro_matriz[0] == "172"){                     // POLVO        - Polvo Sedimentable
                            $tipo = "polvosedimentable_v2";
                        }
                    }
                    //$tipo = "agua";
                    //C:\Python38\python.exe D:\Servicio\quellaveco\agua_v2.py "15041" "" "" "2023" "" "" ""
                    $ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "'.$numero_proceso.'" "'.$numero_grupo.'" "'.$numero_muestra.'" "'.$anho.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$tipo_fecha.'" "'.$modelo.'"';
                    //$ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "" "118385" "" "2023" "" "" "1" "1"';
    
                    $nombre_archivo = exec($ubicacion);
    
                    //return response()->download('C:\\xampp\\htdocs\\quellaveco\\public\\Consolidados\\'.$nombre_archivo,$tipo.'xlsx');
                    return response()->download('D:\\Servicio\\quellaveco\Consolidados\\'.$nombre_archivo,$tipo.'xlsx');
    
                    // C:\Python38\python.exe D:\Servicio\quellaveco\Consolidados\agua.py "" "118385" "" "2023" "" "" ""
                    //C:\Python38\python.exe D:\Servicio\quellaveco\corriente_marina.py "" "118385" "" "2023" "" "" ""
                }                
            }
        }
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
