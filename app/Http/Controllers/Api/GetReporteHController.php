<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GetReporteHController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return response()->download('Consolidados\rocacsv.xlsx');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {        
        set_time_limit(500);
        //D:\\Servicio\\quellaveco\\Consolidados\\
        //$path_script = 'C:\Users\jhony.diaz\Documents\servicio\quellaveco';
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
        if($modelo == "1" || $modelo == 1){
            if($id_filtro_matriz[0] == "13"){ //if($tipo == 1) {                
                $tipo = "agua_v2";
            } elseif($id_filtro_matriz[0] == "70"){ //if($tipo == 2) {
                $tipo = "aguamar";
            } elseif($id_filtro_matriz[0] == "16"){ //if($tipo == 3) {
                $tipo = "aire";
            } elseif($id_filtro_matriz[0] == "28"){ //if($tipo == 4) {
                $tipo = "roca";
            } elseif($id_filtro_matriz[0] == "74"){ //if($tipo == 5) {
                $tipo = "ruido";
            } elseif($id_filtro_matriz[0] == "12"){ //if($tipo == 6) {
                $tipo = "sedimentos";
            // } elseif(in_array("100", $id_filtro_matriz)){ //if($tipo == 8) {
            //     $tipo = "corrientemarina";
            } elseif($id_filtro_matriz[0] == "40"){ //if($tipo == 7) {
                $tipo = "vibraciones";
            } 
        }
        
        //C:\Python38\python.exe D:\Servicio\quellaveco\agua_v2.py "15041" "" "" "2023" "" "" ""
        //$tipo = "agua";
        $ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "'.$numero_proceso.'" "'.$numero_grupo.'" "'.$numero_muestra.'" "'.$anho.'" "'.$fecha_desde.'" "'.$fecha_hasta.'" "'.$tipo_fecha.'" "'.$modelo.'"';
        //$ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "" "118385" "" "2023" "" "" "1" "1"';

        $nombre_archivo = exec($ubicacion);
        
        //return response()->download('C:\\xampp\\htdocs\\quellaveco\\public\\Consolidados\\'.$nombre_archivo,$tipo.'xlsx');    
        return response()->download('C:\\xampp\\htdocs\\quellaveco\\public\\Consolidados\\'.$nombre_archivo,$tipo.'xlsx');
        //return response()->download('Consolidados\\'.$nombre_archivo,$tipo.'xlsx');
         
        // $proceso = $request->proceso;
        // $grupo = $request->grupo;
        // $muestra = $request->muestra;
        // $anho = $request->anho;
        // $desde = $request->desde;
        // $hasta = $request->hasta;
        // $tipo_fecha = $request->tipo_fecha;
        // C:\Python38\python.exe D:\Servicio\quellaveco\Consolidados\agua.py "" "118385" "" "2023" "" "" ""
        //C:\Python38\python.exe D:\Servicio\quellaveco\corriente_marina.py "" "118385" "" "2023" "" "" ""
        //$ubicacion = $path_python.' '.$path_script.'\\'.$tipo.'.py'.' "'.$proceso.'" "'.$grupo.'" "'.$muestra.'" "'.$anho.'" "'.$desde.'" "'.$hasta.'" "'.$tipo_fecha.'"';
        //$nombre_archivo = exec($ubicacion);
	    //echo $tipo;
               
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
