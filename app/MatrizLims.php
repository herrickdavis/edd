<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MatrizLims extends Model
{
    protected $connection = 'sqlsrv';
    protected $table = 'MATRIZ';
}
