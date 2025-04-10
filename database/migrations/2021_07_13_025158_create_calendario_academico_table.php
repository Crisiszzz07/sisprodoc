<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCalendarioAcademicoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calendario_academico', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('fechainicio');
            $table->date('fechafin');
            $table->bigInteger('periodo_academico_id')->unsigned();
            $table->bigInteger('opciones_calendario_academico_id')->unsigned();
            $table->timestamps();

            $table->foreign('periodo_academico_id')->references('id')->on('periodo_academico');
            $table->foreign('opciones_calendario_academico_id')->references('id')->on('opciones_calendario_academico');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calendario_academico');
    }
}
