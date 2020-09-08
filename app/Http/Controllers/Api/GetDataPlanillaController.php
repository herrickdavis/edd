<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Planillas;
class GetDataPlanillaController extends Controller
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
        if(isset($request->id_planilla)) {
            $id_planilla = $request->id_planilla;
            $planillas = Planillas::select(['Planillas.id','pe.opciones','equi.equivalentes'])
                            ->leftJoin('planilla_estructuras as pe','pe.id_planilla','=','Planillas.id')
                            ->leftJoin('planilla_equivalentes as equi','equi.id_planilla','=','Planillas.id')
                            ->where('Planillas.id','=',$id_planilla)->get();
        } else {
            $planillas = Planillas::select(['id','nombre_planilla'])->where('activo','S')->get();
        }
        
        return $planillas;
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
