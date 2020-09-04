<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpresaLims extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'EMPRESA';
}
