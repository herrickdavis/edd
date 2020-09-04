<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\PlanillaEstructuras;
use App\PlanillaCondicionales;
use App\PlanillaEquivalentes;
use App\Planillas;

class SetDataPlanillaController extends Controller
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
        if(count($request->id_planilla)>0) {
            $id_planilla = $request->id_planilla;
        }
        
        $nombre_planilla = $request->nombre_planilla;
        $id_usuario = $request->id_usuario;
        $id_usuario_modifico = $request->id_usuario_modifico;
        $activo = $request->activo;
        if(count($request->id_planilla)>0) {
            $update_planilla = Planillas::where('id',$id_planilla)
                                ->update(
                                    [
                                        'nombre_planilla' => $nombre_planilla,
                                        'id_usuario_modifico' => $id_usuario_modifico,
                                        'activo' => $activo
                                    ]
                                );
        } else {
            $id_planilla = Planillas::insertGetId(
                [
                    'nombre_planilla' => $nombre_planilla,
                    'id_usuario_creo' => $id_usuario,
                    'id_usuario_modifico' => $id_usuario_modifico,
                    'activo' => $activo
                ]
            );
        }

        $data_estructura['merge'] = $request->merge;
        $data_estructura['style'] = $request->style;
        $data_estructura['data'] = $request->data;
        $data_estructura['comentarios'] = $request->comentarios;
        $data_estructura['orientacion'] = $request->orientacion;
        $opciones = $request->opciones;
        foreach ($opciones as $fila=>$valor_fila) {
            foreach ($valor_fila as $columna=>$valor_columna) {
                if (count($valor_columna) > 0) {
                    $sub_condicionales = [];
                    foreach ($valor_columna as $orden=>$valor) {
                        $opcion['fila'] = $fila;
                        $opcion['columna'] = $columna;
                        $opcion['orden'] = $orden;
                        $opcion['info01'] = strval($valor['info01']);
                        $opcion['regla1'] = $valor['regla1'];
                        $opcion['campo1'] = strval($valor['campo1']);
                        $opcion['info02'] = $valor['info02'];
                        $opcion['regla2'] = $valor['regla2'];
                        $opcion['campo2'] = $valor['campo2'];
                        $sub_condicionales[] = $opcion;
                    }
                    $condicionales[] = $sub_condicionales;
                }
            }
        }
        $data_estructura['condicionales'] = $condicionales;
        if(count($request->id_planilla)>0) {
            $estructura = PlanillaEstructuras::where('id_planilla',$id_planilla)
                            ->update(
                                [
                                    'opciones' => json_encode($data_estructura)
                                ]
                            );
        } else {
            $estructura = PlanillaEstructuras::insert(
                [
                    'id_planilla' => $id_planilla,
                    'opciones' => json_encode($data_estructura)
                ]
            );
        }
        ### grabo la equivalencia
        $pre_equivalente = $request->data_equivalente;
        $equivalente = [];
        foreach($pre_equivalente as $valor) {
            $equivalente[$valor['ID']] = $valor;
        }

        if(count($request->id_planilla)>0) {
            //dd($equivalente);
            $planilla_equivalente = PlanillaEquivalentes::updateOrCreate(
                                [
                                    'id_planilla' => $id_planilla[0]
                                ],
                                [
                                    'equivalentes' => json_encode($equivalente)
                                ]
                            );
        } else {
            $planilla_equivalente = PlanillaEquivalentes::insert(
                [
                    'id_planilla' => $id_planilla[0],
                    'equivalentes' => json_encode($equivalente)
                ]
            );
        }
        
        /*$opciones = $request->opciones;
        foreach($opciones as $fila=>$valor_fila) {
            foreach($valor_fila as $columna=>$valor_columna) {
                if(count($valor_columna) > 0){
                    foreach($valor_columna as $orden=>$valor) {
                        $columna = $columna;
                        $orden = $orden;
                        $info01 = $valor['info01'];
                        $regla1 = $valor['regla1'];
                        $campo1 = $valor['campo1'];
                        $info02 = $valor['info02'];
                        $regla2 = $valor['regla2'];
                        $campo2 = $valor['campo2'];
                        
                        $condicionales = PlanillaCondicionales::insert(
                            [
                                'id_planilla' => $id_planilla,
                                'columna' => $columna,
                                'orden' => $orden,
                                'info01' => $info01,
                                'regla1' => $regla1,
                                'campo1' => $campo1,
                                'info02' => $info02,
                                'regla2' => $regla2,
                                'campo2' => $campo2,
                            ]
                        );
                    }
                }
            }
        }*/

        

        return $id_planilla;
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
