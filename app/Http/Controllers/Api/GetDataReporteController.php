<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Reportes;
use App\EmpresaLims;

class GetDataReporteController extends Controller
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
        if (isset($request->id_reporte)) {
            $reportes = Reportes::select([
                'Reportes.id','Reportes.nombre_reporte','Reportes.id_cliente','Reportes.id_pais','Reportes.configuracion','Reportes.matriz','Reportes.estado',
                'Reportes.nombre_archivo','rp.id_planilla','rp.formato','rp.separacion','rp.nombre','rp.orden', 'Reportes.modelo'
            ])
                        ->leftJoin('reporte_planillas as rp', 'rp.id_reporte', '=', 'Reportes.id')
                        ->where('Reportes.id', $request->id_reporte)
                        ->where('Reportes.estado', 'S')
                        ->where('rp.activo', 'S')
                        //->where('rp.activo', 'S')
                        ->get();
                        
            $clientes = EmpresaLims::select(['IDAUXEMPRESA','NMFANTASIA'])->whereIn('IDAUXEMPRESA',explode(",",$reportes[0]['id_cliente']))->distinct()->get();
            $array_cliente = [];
            foreach($clientes as $cliente) {
                $array_cliente[$cliente->IDAUXEMPRESA] = $cliente->NMFANTASIA;
            }
            $reportes[0]->id_cliente = $array_cliente;
        } else {
            $reportes = Reportes::select(['id','nombre_reporte','nombre_archivo', 'matriz','estado', 'modelo']) //AS 14_02 14-02
                ->where('Reportes.estado', 'S') //AS 14_02 14-02
                ->get();
        }
        
        return $reportes;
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
