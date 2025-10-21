<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\PlanillaEquivalentes;

class GetDataEquivalenteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $equivalentes = DB::connection('sqlsrv')
            ->select("
                DECLARE @FeIni DATETIME, @FeFin DATETIME
                SET @FeIni = '2019-01-01 00:00:00.000'
                SET @FeFin = '2020-12-31 23:59:59.999'
                
                SELECT DISTINCT
                CAST(M.IDAUXMETODO AS VARCHAR) + '-' + CAST(VS.CDVS AS VARCHAR) AS CODE,
                VS.NMVS,
                null AS EQUI,
                VS.CAS AS CAS,
                VSA.UNIDADE
                FROM AMOSTRA A
                INNER JOIN HISTSITAMOSTRA DATEPUBLI with (nolock) ON DATEPUBLI.CDAMOSTRA = A.CDAMOSTRA AND DATEPUBLI.CDSITAMOSTRA = 4 AND DATEPUBLI.CDHISTORICO = (SELECT MAX(CDHISTORICO) FROM HISTSITAMOSTRA WHERE CDAMOSTRA = A.CDAMOSTRA AND CDSITAMOSTRA = 4)
                INNER JOIN METODOSAM MA ON MA.CDAMOSTRA = A.CDAMOSTRA
                INNER JOIN METODOANALISE M ON M.CDMETODO = MA.CDMETODO
                INNER JOIN VSAMOSTRA VSA ON VSA.CDAMOSTRA = A.CDAMOSTRA AND VSA.CDMETODO = MA.CDMETODO
                INNER JOIN VARSAIDA VS ON VS.CDVS = VSA.CDVS AND VS.CDTIPOVS <> 2
                INNER JOIN EMPRESA E ON E.CDEMPRESA = A.CDEMPRESASOL
                WHERE
                DATEPUBLI.DTSITAMOSTRA >= @FeIni AND DATEPUBLI.DTSITAMOSTRA <= @FeFin
                AND E.IDAUXEMPRESA = 11004
                ORDER BY 2");
        return $equivalentes;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        set_time_limit(1000);
        $id_empresa = $request->id_empresa;
        $tipo_equivalente = $request->tipo_equivalente;

        if($tipo_equivalente == "1") {
            $equivalentes = DB::connection('sqlsrv')
                ->select("
                DECLARE @FeIni DATETIME, @FeFin DATETIME
                SET @FeIni = DATEADD(YEAR , -2 , getdate())
                SET @FeFin = getdate()
                
                SELECT DISTINCT
                CAST(M.IDAUXMETODO AS VARCHAR) + '-' + CAST(VS.CDVS AS VARCHAR) AS ID,
                VS.NMVS AS MYLIMS,
                null AS EQUIVALENTE,
                M.DESCMETODO as COL1,
                VS.CAS AS COL2,
                VSA.UNIDADE AS COL3
                FROM AMOSTRA A
                INNER JOIN HISTSITAMOSTRA DATEPUBLI with (nolock) ON DATEPUBLI.CDAMOSTRA = A.CDAMOSTRA AND DATEPUBLI.CDSITAMOSTRA = 4 AND DATEPUBLI.CDHISTORICO = (SELECT MAX(CDHISTORICO) FROM HISTSITAMOSTRA WHERE CDAMOSTRA = A.CDAMOSTRA AND CDSITAMOSTRA = 4)
                INNER JOIN METODOSAM MA ON MA.CDAMOSTRA = A.CDAMOSTRA
                INNER JOIN METODOANALISE M ON M.CDMETODO = MA.CDMETODO
                INNER JOIN VSAMOSTRA VSA ON VSA.CDAMOSTRA = A.CDAMOSTRA AND VSA.CDMETODO = MA.CDMETODO
                INNER JOIN VARSAIDA VS ON VS.CDVS = VSA.CDVS AND VS.CDTIPOVS = 1
                INNER JOIN EMPRESA E ON E.CDEMPRESA = A.CDEMPRESASOL
                WHERE
                DATEPUBLI.DTSITAMOSTRA >= @FeIni AND DATEPUBLI.DTSITAMOSTRA <= @FeFin
                AND E.IDAUXEMPRESA = ?
                ORDER BY 2",[$id_empresa[0]]);
        }else{ // AS - 25_07 - 25-07
            if($tipo_equivalente == "3") {
                $equivalentes = DB::connection('sqlsrv')
                    ->select("
                    DECLARE @FeIni DATETIME, @FeFin DATETIME
                    SET @FeIni = DATEADD(YEAR , -2 , getdate())
                    SET @FeFin = getdate()
                    
                    SELECT DISTINCT
                    CAST(M.IDAUXMETODO AS VARCHAR) + '-' + CAST(VS.CDVS AS VARCHAR) AS ID,
                    VS.NMVS AS MYLIMS,
                    null AS EQUIVALENTE,
                    M.DESCMETODO as COL1,
                    VS.CAS AS COL2,
                    VSA.UNIDADE AS COL3
                    FROM AMOSTRA A
                    INNER JOIN HISTSITAMOSTRA DATEPUBLI with (nolock) ON DATEPUBLI.CDAMOSTRA = A.CDAMOSTRA AND DATEPUBLI.CDSITAMOSTRA = 4 AND DATEPUBLI.CDHISTORICO = (SELECT MAX(CDHISTORICO) FROM HISTSITAMOSTRA WHERE CDAMOSTRA = A.CDAMOSTRA AND CDSITAMOSTRA = 4)
                    INNER JOIN METODOSAM MA ON MA.CDAMOSTRA = A.CDAMOSTRA
                    INNER JOIN METODOANALISE M ON M.CDMETODO = MA.CDMETODO
                    INNER JOIN VSAMOSTRA VSA ON VSA.CDAMOSTRA = A.CDAMOSTRA AND VSA.CDMETODO = MA.CDMETODO
                    INNER JOIN VARSAIDA VS ON VS.CDVS = VSA.CDVS AND VS.CDTIPOVS = 1
                    INNER JOIN EMPRESA E ON E.CDEMPRESA = A.CDEMPRESASOL
                    WHERE
                    DATEPUBLI.DTSITAMOSTRA >= @FeIni AND DATEPUBLI.DTSITAMOSTRA <= @FeFin
                    AND E.IDAUXEMPRESA = ?
                    ORDER BY 2",[$id_empresa[0]]);
            }
        }
        

        return $equivalentes;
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
