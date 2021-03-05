<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\TipoServicio;

class GetTipoServicioController extends Controller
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
        $tipoServicios = TipoServicio::select(['CDUDAMOSTRA02','NMUDAMOSTRA02'])->get();

        $rpta = [];
        foreach ($tipoServicios as $tipo) {
            if ($tipo->CDUDAMOSTRA02 == 0) {
                $pre['CDUDAMOSTRA02'] = $tipo->CDUDAMOSTRA02;
                $pre['NMUDAMOSTRA02'] = "Muestra";
            } else {
                $pre['CDUDAMOSTRA02'] = $tipo->CDUDAMOSTRA02;
                $pre['NMUDAMOSTRA02'] = $tipo->NMUDAMOSTRA02;
            }
            
            array_push($rpta, $pre);
        }
        return $rpta;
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
