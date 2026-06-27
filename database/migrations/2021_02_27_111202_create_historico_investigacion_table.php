<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoricoInvestigacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historico_investigacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('anno')->unsigned(); 
            $table->bigInteger('periodo')->unsigned(); 
            $table->string('area');
            $table->string('empresa')->nullable();
            $table->string('nombre_trabajo_grado')->nullable();
            $table->mediumtext('autores');
            $table->string('asesor_metodologico')->nullable();
            $table->string('asesor_disciplinar')->nullable();
            $table->mediumtext('jurado')->nullable();
            $table->text('cita')->nullable();
            $table->bigInteger('tipo_investigacion_id')->unsigned();
            $table->timestamps();
            
            $table->foreign('tipo_investigacion_id')->references('id')->on('tipos_investigacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historico_investigacion');
    }
}
