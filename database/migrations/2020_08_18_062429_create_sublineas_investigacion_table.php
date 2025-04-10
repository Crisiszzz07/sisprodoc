<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSublineasInvestigacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sublineas_investigacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->mediumtext('descripcion')->nullable();
            $table->boolean('activo')->default(0);
            $table->bigInteger('linea_investigacion_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('linea_investigacion_id')->references('id')->on('lineas_investigacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sublineas_investigacion');
    }
}
