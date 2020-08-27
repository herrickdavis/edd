<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanillaCondicionales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_edd')->create('planilla_condicionales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_planilla');
            $table->foreignId('id_usuario_modifico');
            $table->smallInteger('columna');
            $table->smallInteger('orden');
            $table->smallInteger('info01')->nullable();
            $table->smallInteger('regla1')->nullable();;
            $table->string('campo1',100)->nullable();;
            $table->smallInteger('info02')->nullable();;
            $table->smallInteger('regla2')->nullable();;
            $table->string('campo2',100)->nullable();;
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
        Schema::connection('sqlsrv_edd')->dropIfExists('planilla_condicionales');
    }
}
