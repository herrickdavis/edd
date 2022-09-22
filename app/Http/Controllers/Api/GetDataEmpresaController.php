<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\EmpresaLims;

class GetDataEmpresaController extends Controller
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
        $id_pais = $request->id_pais;

        if(isset($request->empresa)) {
            $nombre_empresa = $request->empresa;
            $empresas = EmpresaLims::select(
                [
                    'IDAUXEMPRESA','NMFANTASIA'
                ])
                ->where('CDPAIS',$id_pais)
                ->where('FLATIVO','S')
                ->where('NMFANTASIA','like','%'.$nombre_empresa.'%')
                ->limit(6)
                ->get();
        } else {
            $empresas = EmpresaLims::select(['IDAUXEMPRESA','NMFANTASIA'])->where('CDPAIS',$id_pais)->where('FLATIVO','S')->get();
        }
        return $empresas;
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
