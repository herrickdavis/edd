<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PaisLims extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'PAIS';
}
