<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemasPropuestosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temas_propuestos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->mediumtext('descripcion')->nullable();
            $table->boolean('activo')->default(0);
            $table->bigInteger('campo_investigacion_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('campo_investigacion_id')->references('id')->on('campos_investigacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temas_propuestos');
    }
}
