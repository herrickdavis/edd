<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportePlanillas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_edd')->create('reporte_planillas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_reporte');
            $table->foreignId('id_planilla');
            $table->foreignId('formato');
            $table->smallInteger('orden');
            $table->foreignId('separacion')->nullable();
            $table->string('nombre',100)->nullable();
            $table->index(['id_reporte','id_planilla']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_edd')->dropIfExists('reporte_planillas');
    }
}
