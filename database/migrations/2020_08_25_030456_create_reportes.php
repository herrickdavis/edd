<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReportes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_edd')->create('reportes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_reporte',100)->unique();
            $table->foreignId('id_cliente',100);
            $table->foreignId('id_usuario_creo');
            $table->foreignId('id_usuario_modifico');
            $table->foreignId('id_pais');
            $table->string('formato',1);
            $table->enum('horientacion', ['V', 'H']);
            $table->string('separacion',)->nullable();
            $table->timestamps();
            $table->index(['id_cliente','id_usuario_creo','id_usuario_modifico']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_edd')->dropIfExists('reportes');
    }
}
