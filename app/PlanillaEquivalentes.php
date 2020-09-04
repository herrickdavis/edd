<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PlanillaEquivalentes extends Model
{
    public $timestamps = false;
    protected $fillable = ['id_planilla','equivalentes'];
}
