<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanillas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_edd')->create('planillas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_planilla',100)->unique();
            $table->foreignId('id_usuario_creo');
            $table->foreignId('id_usuario_modifico');
            $table->enum('activo', ['S', 'N']);
            $table->timestamps();
            $table->index(['id_usuario_creo','id_usuario_modifico']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_edd')->dropIfExists('planillas');
    }
}
