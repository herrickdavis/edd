<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportePlanillas extends Model
{
    protected $fillable = ['id_planilla','nombre'];
    public $timestamps = false;
    protected $connection = 'sqlsrv_edd';
    protected $table = 'reporte_planillas';
}
