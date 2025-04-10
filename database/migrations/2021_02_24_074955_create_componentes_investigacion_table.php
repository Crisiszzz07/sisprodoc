<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComponentesInvestigacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('componentes_investigacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_investigacion')->unsigned();            
            $table->bigInteger('id_componente')->unsigned();
            $table->bigInteger('id_estado')->unsigned();
            $table->timestamps();

            $table->foreign('id_investigacion')->references('id')->on('investigacion');
            $table->foreign('id_componente')->references('id')->on('componentes');
            $table->foreign('id_estado')->references('id')->on('componente_estado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('componentes_investigacion');
    }
}
