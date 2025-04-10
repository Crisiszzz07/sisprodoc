<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArchivoHistoricoInvestigacionCertificadoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archivo_historico_investigacion_certificado', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('historico_id')->unsigned()->nullable();
            $table->string('nombrearchivo')->nullable();
            $table->string('rutaarchivo')->nullable();
            $table->timestamps();
            
            $table->foreign('historico_id')->references('id')->on('historico_investigacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archivo_historico_investigacion_certificado');
    }
}
