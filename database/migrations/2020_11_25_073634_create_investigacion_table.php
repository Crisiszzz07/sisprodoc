<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestigacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investigacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('titulo');
            $table->bigInteger('tema_propuesto_id')->unsigned();
            $table->bigInteger('tipo_investigacion_id')->unsigned();
            $table->bigInteger('estado_id')->unsigned();
            $table->timestamps();

            $table->foreign('tema_propuesto_id')->references('id')->on('temas_propuestos');
            $table->foreign('tipo_investigacion_id')->references('id')->on('tipos_investigacion');
            $table->foreign('estado_id')->references('id')->on('investigacion_estado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('investigacion');
    }
}
