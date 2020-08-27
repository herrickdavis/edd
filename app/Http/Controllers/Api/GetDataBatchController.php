<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Informaciones;

class GetDataBatchController extends Controller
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
      $grupo_anho = $request->grupo;
      $grupo = explode("/",$grupo_anho)[0];
      $anho = explode("/",$grupo_anho)[1];

      $data = $this->getData($grupo,$anho);
      echo json_encode($data);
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

    public function getData($numero_grupo, $anho_grupo) {
      $data = DB::connection('sqlsrv')->select('SELECT DISTINCT
                A.CDAMOSTRA AS "codigo_muestra",
                A.IDAMOSTRA AS "idamostra",
                A.NRCONTROLE1 As "numero_muestra",
                A.NRCONTROLE2 As "anho_muestra",
                A.NRCONTROLE3 As "sub_muestra",
                A.SUPLEMENTO As "susti_muestra",
                G.NRCONTROLE1 AS "numero_grupo",
                G.NRCONTROLE2 AS "anho_grupo",
                P.NRCONTROLE1 AS "numero_proceso",
                P.NRCONTROLE2 AS "anho_proceso",
                ITP.DESCITEM AS "descripcion_item_proceso",
                A.IDPROCESSO AS "idproceso",	
                MX.NMMATRIZ as "matriz",
                L.NMLABORATORIO as "nombre_laboratorio",
                UD2.NMUDMETODO02 AS "referencia_metodo_preparacion",
                UD6.NMUDMETODO06 As "referencia_metodo",
                UD1.NMUDMETODO01 AS "referencia_metodo_analise",	
                M.DESCMETODO AS "descripcion_metodo",
                M.IDAUXMETODO AS "idaux_metodo",
                M.IDMETODO AS "id_metodo",
                VS.CAS As "codigo_cas",
                VS.CDVS AS "id_vs",        
                VS.NMVS AS "variable_salida",
                VSA.VLVS AS "resultado",        
                VSA.UNIDADE AS "unidad",
                VSA.CDPARECERVS AS "parecer",
                CASE WHEN VSL.LI01 IS NOT NULL THEN VSL.LI01 WHEN VSL.LI02 IS NOT NULL THEN VSL.LI02 ELSE VSL.LI03 END AS "li",
                CASE WHEN VSL.LS01 IS NOT NULL THEN VSL.LS01 WHEN VSL.LS02 IS NOT NULL THEN VSL.LS02 ELSE VSL.LS03 END AS "ls",
                VSA.LIMITEDET As "limite_deteccion",			
                VSA.LIMITEQUANT As "limite_cuantificacion",
                TA.NMTIPOAMOSTRA AS "tipo_muestra",
                ESOL.IDAUXEMPRESA AS "idaux_empresa_solicitante",
                ESOL.RAZAOSOCIAL AS "solicitante",
                ECON.RAZAOSOCIAL AS "contratante",		
                A.DTCOLETA AS "fecha_muestreo",
                DATERECI.DTSITAMOSTRA AS "fecha_recepcion",
                DATEPUBLI.DTSITAMOSTRA AS "fecha_publicacion",
                A.DTPREVENTREGA AS "fecha_entrega",
                PROVE.VLINFO AS "proveedor",
                SKU.VLINFO AS "sku",
                FPRO.VLINFO AS "fecha_produccion",
                FVEN.VLINFO AS "fecha_vencimiento",
                CASE
                WHEN DTAN.VLVE IS NULL THEN A.DTCOLETA
                ELSE DTAN.VLVE
                END AS "fecha_analisis",
                CL.IDCOLETA AS "id_coleta",
                VSAP.VLVS AS "procedencia_muestra",
                UDSA.CDUDAMOSTRA02 AS "tipo_muestra_servicio"

            FROM GRPAMOSTRA G with (nolock)
                LEFT JOIN AMOSTRASGRPAMOSTRA AGA with (nolock) ON G.CDGRPAMOSTRA = AGA.CDGRPAMOSTRA
                LEFT JOIN AMOSTRA A with (nolock) ON A.CDAMOSTRA = AGA.CDAMOSTRA
                INNER JOIN HISTSITAMOSTRA DATEPUBLI with (nolock) ON DATEPUBLI.CDAMOSTRA = A.CDAMOSTRA AND DATEPUBLI.CDSITAMOSTRA = 4 AND DATEPUBLI.CDHISTORICO = (SELECT MAX(CDHISTORICO) FROM HISTSITAMOSTRA WHERE CDAMOSTRA = A.CDAMOSTRA AND CDSITAMOSTRA = 4)
                LEFT JOIN HISTSITAMOSTRA DATERECI with (nolock) ON DATERECI.CDAMOSTRA = A.CDAMOSTRA AND DATERECI.CDSITAMOSTRA = 2 AND DATERECI.CDHISTORICO = (SELECT MAX(CDHISTORICO) FROM HISTSITAMOSTRA WHERE CDAMOSTRA = A.CDAMOSTRA AND CDSITAMOSTRA = 2)
                LEFT JOIN UDSAMOSTRA UDSA with (nolock) ON UDSA.CDAMOSTRA = A.CDAMOSTRA
                LEFT JOIN LIMITE LIM with (nolock) ON LIM.CDLIMITE = A.CDLIMITE
                LEFT JOIN EMPRESA ECON with (nolock) ON ECON.CDEMPRESA = A.CDEMPRESACON
                LEFT JOIN EMPRESA ESOL with (nolock) ON ESOL.CDEMPRESA = A.CDEMPRESASOL
                LEFT JOIN METODOSAM MA with (nolock) ON MA.CDAMOSTRA = A.CDAMOSTRA
                --LEFT JOIN LABSMETODO LM ON LM.IDAUXMETODO = (SELECT IDAUXMETODO FROM METODOANALISE WHERE CDMETODO = MA.CDMETODO) AND LM.ORDEM = (SELECT MIN(LM1.ORDEM) FROM LABSMETODO LM1 WHERE LM1.IDAUXMETODO = LM.IDAUXMETODO)
                LEFT JOIN LABORATORIO L with (nolock) ON L.CDLABORATORIO = MA.CDLABORATORIO  
                --LEFT JOIN UNIDADE UL with (nolock) ON UL.CDUNIDADE = L.CDUNIDADE
                --LEFT JOIN UDUNIDADE02 PAIS with (nolock) ON PAIS.CDUDUNIDADE02 = UL.CDUDUNIDADE02
                LEFT JOIN METODOANALISE M with (nolock) ON M.CDMETODO = MA.CDMETODO
                LEFT JOIN UDMETODO06 UD6 with (nolock) ON UD6.CDUDMETODO06 = M.CDUDMETODO06
                LEFT JOIN UDMETODO02 UD2 ON UD2.CDUDMETODO02 = M.CDUDMETODO02
                LEFT JOIN UDMETODO01 UD1 with (nolock) ON UD1.CDUDMETODO01 = M.CDUDMETODO01
                LEFT JOIN MATRIZ MX with (nolock) ON MX.CDMATRIZ = A.CDMATRIZ
                LEFT JOIN TIPOAMOSTRA TA with (nolock) ON TA.CDTIPOAMOSTRA = A.CDTIPOAMOSTRA
                LEFT JOIN VSAMOSTRA VSA with (nolock) ON VSA.CDAMOSTRA=A.CDAMOSTRA AND VSA.CDMETODO=MA.CDMETODO
                INNER JOIN VARSAIDA VS with (nolock) ON VS.CDVS=VSA.CDVS AND VS.CDTIPOVS = 1 --AND VS.NMUDVS04 NOT LIKE \'VS\'
                LEFT JOIN VSLIMITE VSL ON VSL.CDLIMITE = A.CDLIMITE AND VSA.CDVS = VSL.CDVS
                LEFT JOIN (SELECT MAX(CDCOLETA) AS CDCOLETA, CDAMOSTRA FROM AMOSTRASCOLETA GROUP BY CDAMOSTRA) ACL ON ACL.CDAMOSTRA = A.CDAMOSTRA
                LEFT JOIN VSAMOSTRA VSAP with (nolock) ON VSAP.CDAMOSTRA = A.CDAMOSTRA AND VSAP.CDVS = 8093 --Descripción Procedencia de la Muestra
                LEFT JOIN AMOSTRASITENSPRO AIP with (nolock) ON AGA.CDAMOSTRA = AIP.CDAMOSTRA AND AIP.FLATIVO = \'S\'
                LEFT JOIN COLETA CL with (nolock) ON CL.CDCOLETA = ACL.CDCOLETA AND CL.CDPROCESSO = AIP.CDPROCESSO
                LEFT JOIN VEMETODO VEM with (nolock) ON VEM.CDMETODO = M.CDMETODO AND VEM.CDVEMETODO = (SELECT MIN(CDVEMETODO) FROM VEMETODO WHERE CDMETODO = M.CDMETODO AND VEM.CDVE = 35)
                LEFT JOIN VEAMOSTRA DTAN with (nolock) ON DTAN.CDAMOSTRA = A.CDAMOSTRA AND DTAN.CDVEMETODO = VEM.CDVEMETODO
                LEFT JOIN INFOAMOSTRA AS I25 with (nolock) ON I25.CDAMOSTRA = A.CDAMOSTRA AND I25.CDINFO = 25 --APERTURA CONTENEDOR
                LEFT JOIN INFOAMOSTRA AS PROVE with (nolock) ON A.CDAMOSTRA = PROVE.CDAMOSTRA AND PROVE.CDINFO = 860 --proveedor para MAKROS PERU
                LEFT JOIN INFOAMOSTRA AS SKU with (nolock) ON A.CDAMOSTRA = SKU.CDAMOSTRA AND SKU.CDINFO = 859 --SKU para MAKROS PERU
                LEFT JOIN INFOAMOSTRA AS FPRO with (nolock) ON A.CDAMOSTRA = FPRO.CDAMOSTRA AND FPRO.CDINFO = 89 --FPRODUCCION para MAKROS PERU
                LEFT JOIN INFOAMOSTRA AS FVEN with (nolock) ON A.CDAMOSTRA = FVEN.CDAMOSTRA AND FVEN.CDINFO = 78 --FVENCIMIENTOpara MAKROS PERU
                INNER JOIN PROCESSO P with (nolock) ON P.CDPROCESSO = AIP.CDPROCESSO AND P.CDSITPROCESSO not in (3,4)
                INNER JOIN ITENSPROCESSO ITP ON ITP.CDPROCESSO = P.CDPROCESSO AND ITP.CDITEM = AIP.CDITEM
            WHERE
                --I25.CDINFO = 25 AND
                A.CDCLASSEAMOSTRA in (1,7) AND A.FLATIVO = \'S\' 
                AND UDSA.CDUDAMOSTRA02 = 0 AND G.NRCONTROLE1 = ? AND G.NRCONTROLE2 = ?',[$numero_grupo,$anho_grupo]);

      foreach($data as $valor) {
        $muestras[$valor->codigo_muestra]['codigo_muestra'] = $valor->codigo_muestra;
        $muestras[$valor->codigo_muestra]['idamostra'] = $valor->idamostra;
        $muestras[$valor->codigo_muestra]['numero_muestra'] = $valor->numero_muestra;
        $muestras[$valor->codigo_muestra]['anho_muestra'] = $valor->anho_muestra;
        $muestras[$valor->codigo_muestra]['sub_muestra'] = $valor->sub_muestra;
        $muestras[$valor->codigo_muestra]['susti_muestra'] = $valor->susti_muestra;
        $muestras[$valor->codigo_muestra]['numero_grupo'] = $valor->numero_grupo;
        $muestras[$valor->codigo_muestra]['anho_grupo'] = $valor->anho_grupo;
        $muestras[$valor->codigo_muestra]['numero_proceso'] = $valor->numero_proceso;
        $muestras[$valor->codigo_muestra]['anho_proceso'] = $valor->anho_proceso;
        $muestras[$valor->codigo_muestra]['descripcion_item_proceso'] = $valor->descripcion_item_proceso;
        $muestras[$valor->codigo_muestra]['idproceso'] = $valor->idproceso;
        $muestras[$valor->codigo_muestra]['matriz'] = $valor->matriz;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['referencia_metodo_preparacion'] = $valor->referencia_metodo_preparacion;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['referencia_metodo'] = $valor->referencia_metodo;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['referencia_metodo_analise'] = $valor->referencia_metodo_analise;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['descripcion_metodo'] = $valor->descripcion_metodo;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['idaux_metodo'] = $valor->idaux_metodo;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['id_metodo'] = $valor->id_metodo;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['nombre_laboratorio'] = $valor->nombre_laboratorio;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['codigo_cas'] = $valor->codigo_cas;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['id_vs'] = $valor->id_vs;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['variable_salida'] = $valor->variable_salida;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['resultado'] = $valor->resultado;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['unidad'] = $valor->unidad;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['parecer'] = $valor->parecer;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['li'] = $valor->li;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['ls'] = $valor->ls;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['limite_deteccion'] = $valor->limite_deteccion;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['limite_cuantificacion'] = $valor->limite_cuantificacion;
        $muestras[$valor->codigo_muestra]['analitos'][$valor->id_vs]['fecha_analisis'] = $valor->fecha_analisis;
        $muestras[$valor->codigo_muestra]['tipo_muestra'] = $valor->tipo_muestra;
        $muestras[$valor->codigo_muestra]['idaux_empresa_solicitante'] = $valor->idaux_empresa_solicitante;
        $muestras[$valor->codigo_muestra]['solicitante'] = $valor->solicitante;
        $muestras[$valor->codigo_muestra]['contratante'] = $valor->contratante;
        $muestras[$valor->codigo_muestra]['fecha_muestreo'] = $valor->fecha_muestreo;
        $muestras[$valor->codigo_muestra]['fecha_recepcion'] = $valor->fecha_recepcion;
        $muestras[$valor->codigo_muestra]['fecha_publicacion'] = $valor->fecha_publicacion;
        $muestras[$valor->codigo_muestra]['fecha_entrega'] = $valor->fecha_entrega;
        $muestras[$valor->codigo_muestra]['proveedor'] = $valor->proveedor;
        $muestras[$valor->codigo_muestra]['sku'] = $valor->sku;
        $muestras[$valor->codigo_muestra]['fecha_produccion'] = $valor->fecha_produccion;
        $muestras[$valor->codigo_muestra]['fecha_vencimiento'] = $valor->fecha_vencimiento;
        $muestras[$valor->codigo_muestra]['fecha_vencimiento'] = $valor->fecha_vencimiento;
        $muestras[$valor->codigo_muestra]['id_coleta'] = $valor->id_coleta;
        $muestras[$valor->codigo_muestra]['procedencia_muestra'] = $valor->procedencia_muestra;
        $muestras[$valor->codigo_muestra]['tipo_muestra_servicio'] = $valor->tipo_muestra_servicio;
        
      }
      return $muestras;
    }
}

