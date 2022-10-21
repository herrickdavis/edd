<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Informaciones;
use App\Reglas;

class GetDataConfiguracionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $informaciones = Informaciones::select(['id','nombre','nombre_tabla','categoria'])->get();
        $reglas = Reglas::select(['Reglas.id as regla_id','Reglas.nombre as nombre_regla','sr.id as id_sub_regla','sr.nombre as nombre_sub_regla'])
                        ->leftJoin('regla_sub_reglas as rsr','rsr.id_regla','=','Reglas.id')
                        ->leftJoin('sub_reglas as sr','sr.id','=','rsr.id_sub_regla')->get();
        $pre_reglas = [];
        foreach($reglas as $regla) {
            $reglas_agrupadas[$regla->regla_id]['id'] = $regla->regla_id;
            $reglas_agrupadas[$regla->regla_id]['nombre'] = $regla->nombre_regla;
            if($regla->id_sub_regla != null) {
                $sub_regla['id'] = $regla->id_sub_regla;
                $sub_regla['nombre'] = $regla->nombre_sub_regla;
                array_push($pre_reglas,$sub_regla);
                $reglas_agrupadas[$regla->regla_id]['sub_regla'] = $pre_reglas;
            }
        }
        $configuraciones['informaciones'] = $informaciones;
        $configuraciones['reglas'] = $reglas_agrupadas;
        dd(json_encode($configuraciones));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $informaciones = Informaciones::select(['id','nombre','nombre_tabla','categoria'])->get();
        $reglas = Reglas::select(['Reglas.id as regla_id','Reglas.nombre as nombre_regla','sr.id as id_sub_regla','sr.nombre as nombre_sub_regla'])
                        ->leftJoin('regla_sub_reglas as rsr','rsr.id_regla','=','Reglas.id')
                        ->leftJoin('sub_reglas as sr','sr.id','=','rsr.id_sub_regla')->get();
        
        $informaciones = $informaciones->toArray();
        
        /*foreach($informaciones as $key=>$value) {
            $informaciones[$key]["nombre"] == __('messages.'.$value["nombre_tabla"]);
            dd($informaciones);
        }*/
        
        for($i=0;$i<count($informaciones);$i++) {
            $informaciones[$i]["nombre"] = __('messages.'.$informaciones[$i]["nombre_tabla"]);
        }
        $configuraciones['informaciones'] = $informaciones;
        $configuraciones['reglas'] = $reglas;
        return json_encode($configuraciones);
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
