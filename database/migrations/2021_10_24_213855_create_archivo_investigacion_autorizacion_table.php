<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivoInvestigacionAutorizacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivo_investigacion_autorizacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('investigacion_id')->unsigned();
            $table->string('nombrearchivo')->nullable();
            $table->string('rutaarchivo')->nullable();
            $table->timestamps();
            
            $table->foreign('investigacion_id')->references('id')->on('investigacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivo_investigacion_autorizacion');
    }
}
