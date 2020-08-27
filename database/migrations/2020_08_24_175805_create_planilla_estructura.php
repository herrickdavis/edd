<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanillaEstructura extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_edd')->create('planilla_estructuras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_planilla');
            $table->foreignId('id_usuario_modifico');
            $table->smallInteger('fila');
            $table->smallInteger('columna');
            $table->json('opciones');
            $table->timestamps();
            $table->index(['id_planilla','id_usuario_modifico']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_edd')->dropIfExists('planilla_estructuras');
    }
}
