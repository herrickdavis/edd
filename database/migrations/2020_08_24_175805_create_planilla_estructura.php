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
            $table->json('opciones');
            $table->index(['id_planilla']);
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
