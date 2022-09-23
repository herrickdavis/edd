<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportePlanillas extends Model
{
    protected $fillable = ['id_reporte','id_planilla','formato','orden','separacion','nombre','activo'];
    public $timestamps = false;
    protected $connection = 'sqlsrv_edd';
    protected $table = 'reporte_planillas';
}
