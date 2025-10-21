<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Reportes;
use App\ReportePlanillas;
use Illuminate\Support\Facades\DB;

class SetDataReporteController extends Controller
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
        if (count($request->id_reporte) > 0) {
            //ingreso
            $id_reporte = $request->id_reporte[0];
            $formato = $request->formato;
            $separacion = $request->separacion;
            $nombre_reporte = $request->nombre_reporte;
            $id_cliente = implode(',', $request->id_cliente);
            $id_usuario_creo = $request->id_usuario_creo;
            $id_usuario_modifico = $request->id_usuario_modifico;
            $id_pais = $request->id_pais;
            $nombre_archivo = $request->nombre_archivo;
            $configuracion['id_tipo_servicios'] = $request->idTipoServicios;
            $configuracion['surrugados'] = $request->surrugados;
            $matriz['id_tipo_muestra2'] = $request->idTipoMuestra2;
            $reporte_update = Reportes::where('id', $id_reporte)->update(
                [
                    'nombre_reporte' => $nombre_reporte,
                    'id_cliente' => $id_cliente,
                    'id_usuario_creo' => $id_usuario_creo,
                    'id_usuario_modifico' => $id_usuario_modifico,
                    'id_pais' => $id_pais,
                    'nombre_archivo' => $nombre_archivo,
                    'configuracion' => json_encode($configuracion),
                    'matriz' => json_encode($matriz),
                     //'activo' => 'N' //AS 20_02
                ]
            );

            if (count($request->planilla_xls_1) > 0) {
                $planilla_xls_1 = $request->planilla_xls_1;
                $planilla_xls_2 = $request->planilla_xls_2;
                $planilla_xls_3 = $request->planilla_xls_3;
                $planilla_xls_4 = $request->planilla_xls_4;
                $planilla_xls_5 = $request->planilla_xls_5;
                $planilla_xls_6 = $request->planilla_xls_6;
                $planilla_xls_7 = $request->planilla_xls_7;
                $planilla_xls_8 = $request->planilla_xls_8;
                $planilla_xls_9 = $request->planilla_xls_9;
                $planilla_xls_10 = $request->planilla_xls_10;
                $nombre_xls_1 = $request->nombre_xls_1;
                $nombre_xls_2 = $request->nombre_xls_2;
                $nombre_xls_3 = $request->nombre_xls_3;
                $nombre_xls_4 = $request->nombre_xls_4;
                $nombre_xls_5 = $request->nombre_xls_5;
                $nombre_xls_6 = $request->nombre_xls_6;
                $nombre_xls_7 = $request->nombre_xls_7;
                $nombre_xls_8 = $request->nombre_xls_8;
                $nombre_xls_9 = $request->nombre_xls_9;
                $nombre_xls_10 = $request->nombre_xls_10;
                
                for ($i=1;$i<11;$i++) {
                    if (isset(${'planilla_xls_'.$i})) {
                        $id_planilla = ${'planilla_xls_'.$i};
                        $nombre = ${'nombre_xls_'.$i};
                        if (count($id_planilla) > 0) {
                            echo $id_planilla[0]."<br>";
                            $reporte_planilla = ReportePlanillas::updateOrCreate(
                                [
                                    'id_reporte' => $id_reporte,
                                    'formato' => 1,
                                    'orden' => $i
                                ],
                                [
                                    'id_planilla' => $id_planilla[0],
                                    'nombre' => $nombre,
                                    'activo' => 'S'
                                ]
                            );
                        } else {
                            $reporte_planilla = ReportePlanillas::where('id_reporte', $id_reporte)
                                                        ->where('formato', 1)
                                                        ->where('orden', $i)
                                                        ->update(['activo' => 'N']);
                        }
                    }
                }
            }else{
                if(count($request->planilla_xls_1) == 0){
                    $planilla_xls_1 = $request->planilla_xls_1;
                    $planilla_xls_2 = $request->planilla_xls_2;
                    $planilla_xls_3 = $request->planilla_xls_3;
                    $planilla_xls_4 = $request->planilla_xls_4;
                    $planilla_xls_5 = $request->planilla_xls_5;
                    $planilla_xls_6 = $request->planilla_xls_6;
                    $planilla_xls_7 = $request->planilla_xls_7;
                    $planilla_xls_8 = $request->planilla_xls_8;
                    $planilla_xls_9 = $request->planilla_xls_9;
                    $planilla_xls_10 = $request->planilla_xls_10;
                    $nombre_xls_1 = $request->nombre_xls_1;
                    $nombre_xls_2 = $request->nombre_xls_2;
                    $nombre_xls_3 = $request->nombre_xls_3;
                    $nombre_xls_4 = $request->nombre_xls_4;
                    $nombre_xls_5 = $request->nombre_xls_5;
                    $nombre_xls_6 = $request->nombre_xls_6;
                    $nombre_xls_7 = $request->nombre_xls_7;
                    $nombre_xls_8 = $request->nombre_xls_8;
                    $nombre_xls_9 = $request->nombre_xls_9;
                    $nombre_xls_10 = $request->nombre_xls_10; 

                    for ($i=1;$i<11;$i++) {
                        if (isset(${'planilla_xls_'.$i})) {
                            $id_planilla = ${'planilla_xls_'.$i};
                            $nombre = ${'nombre_xls_'.$i};
                            if (count($id_planilla) == 0) {
                                $reporte_planilla = ReportePlanillas::where('id_reporte', $id_reporte)
                                                            ->where('formato', 1)
                                                            ->where('orden', $i)
                                                            ->update(['activo' => 'N']);
                            }
                        }
                    }
                }
            }

            if (count($request->planilla_csv) > 0) {
                $id_planilla = $request->planilla_csv;
                $separacion = $request->separacion_csv;

                $reporte_planilla = ReportePlanillas::updateOrCreate(
                    [
                        'id_reporte' => $id_reporte,
                        'formato' => '2',
                        'orden' => 1
                    ],
                    [
                        'id_planilla' => $id_planilla[0],
                        'separacion' => intval($request->separacion_csv),
                        'activo' => 'S'
                    ]
                );
            } else {
                $reporte_planilla = ReportePlanillas::where('id_reporte', $id_reporte)
                                                        ->where('formato', 2)
                                                        ->where('orden', 1)
                                                        ->update(['activo' => 'N']);
            }

            if (count($request->planilla_txt) > 0) {
                $id_planilla = $request->planilla_txt;
                $separacion = $request->separacion_txt;
                
                $reporte_planilla = ReportePlanillas::updateOrCreate(
                    [
                        'id_reporte' => $id_reporte,
                        'formato' => '3',
                        'orden' => 1
                    ],
                    [
                        'id_planilla' => $id_planilla[0],
                        'separacion' => intval($separacion)
                    ]
                );
            } else {
                $reporte_planilla = ReportePlanillas::where('id_reporte', $id_reporte)
                                                        ->where('formato', 3)
                                                        ->where('orden', 1)
                                                        ->update(['activo' => 'N']);
            }

            if (count($request->planilla_xml) > 0) {
                $id_planilla = $request->planilla_xml;

                $reporte_planilla = ReportePlanillas::updateOrCreate(
                    [
                        'id_reporte' => $id_reporte,
                        'formato' => '4',
                        'orden' => 1
                    ],
                    [
                        'id_planilla' => $id_planilla[0],
                    ]
                );
            } else {
                $reporte_planilla = ReportePlanillas::where('id_reporte', $id_reporte)
                                                        ->where('formato', 4)
                                                        ->where('orden', 1)
                                                        ->update(['activo' => 'N']);
            }
        } else {
            //inserto
            $formato = $request->formato;
            $separacion = $request->separacion;
            $nombre_reporte = $request->nombre_reporte;
            $id_cliente = implode(',', $request->id_cliente);
            $id_usuario_creo = $request->id_usuario_creo;
            $id_usuario_modifico = $request->id_usuario_modifico;
            $id_pais = $request->id_pais;      
            $nombre_archivo = $request->nombre_archivo;      
            $configuracion['id_tipo_servicios'] = $request->idTipoServicios;
            $matriz['id_tipo_muestra2'] = $request->idTipoMuestra2;
            $id_reporte = Reportes::insertGetId(
                [
                    'nombre_reporte' => $nombre_reporte,
                    'id_cliente' => $id_cliente,
                    'id_usuario_creo' => $id_usuario_creo,
                    'id_usuario_modifico' => $id_usuario_modifico,
                    'id_pais' => $id_pais,
                    'nombre_archivo' => $nombre_archivo,
                    'configuracion' => json_encode($configuracion),
                    'matriz' => json_encode($matriz),
                    'activo' => 'N'                    
                ]
            );

            if (isset($request->planilla_xls_1)) {
                $planilla_xls_1 = $request->planilla_xls_1;
                $planilla_xls_2 = $request->planilla_xls_2;
                $planilla_xls_3 = $request->planilla_xls_3;
                $planilla_xls_4 = $request->planilla_xls_4;
                $nombre_xls_1 = $request->nombre_xls_1;
                $nombre_xls_2 = $request->nombre_xls_2;
                $nombre_xls_3 = $request->nombre_xls_3;
                $nombre_xls_4 = $request->nombre_xls_4;

                for ($i=1;$i<5;$i++) {
                    if (isset(${'planilla_xls_'.$i})) {
                        $id_planilla = ${'planilla_xls_'.$i};
                        $nombre = ${'nombre_xls_'.$i};
                        if (count($id_planilla) > 0) {
                            $reporte_planilla = ReportePlanillas::insert(
                                [
                                    'id_reporte' => $id_reporte,
                                    'id_planilla' => $id_planilla[0],
                                    'nombre' => $nombre,
                                    'formato' => '1',
                                    'orden' => $i
                                ]
                            );
                        }
                    }
                }
            }

            if (isset($request->planilla_csv) and count($request->planilla_csv) > 0) {
                $id_planilla = $request->planilla_csv;
                $separacion = $request->separacion_csv;
                $reporte_planilla = ReportePlanillas::insert(
                    [
                        'id_reporte' => $id_reporte,
                        'id_planilla' => $id_planilla[0],
                        'formato' => '2',
                        'orden' => 1,
                        'separacion' => $separacion
                    ]
                );
            }
            if (isset($request->planilla_txt) and count($request->planilla_txt) > 0) {
                $id_planilla = $request->planilla_txt;
                $separacion = $request->separacion_txt;

                $reporte_planilla = ReportePlanillas::insert(
                    [
                        'id_reporte' => $id_reporte,
                        'id_planilla' => $id_planilla[0],
                        'formato' => '3',
                        'orden' => 1,
                        'separacion' => $separacion
                    ]
                );
            }

            if (isset($request->planilla_xml) and count($request->planilla_xml) > 0) {
                $id_planilla = $request->planilla_xml;

                $reporte_planilla = ReportePlanillas::insert(
                    [
                        'id_reporte' => $id_reporte,
                        'id_planilla' => $id_planilla[0],
                        'formato' => '4',
                        'orden' => 1
                    ]
                );
            }
        }
        

        return $id_reporte;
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
        //AS 14_02 14-02
        Reportes::where('id',$id)->update(['estado' => 'N']);
    }
}
