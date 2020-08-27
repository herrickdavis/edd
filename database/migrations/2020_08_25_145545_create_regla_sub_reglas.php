<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReglaSubReglas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_edd')->create('regla_sub_reglas', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('id_regla');
            $table->smallInteger('id_sub_regla');
            $table->index(['id_regla','id_sub_regla']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_edd')->dropIfExists('regla_sub_reglas');
    }
}
