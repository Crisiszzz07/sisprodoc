<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComponenteTextoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('componente_texto', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_componente_investigacion')->unsigned();   
            $table->bigInteger('id_user')->unsigned();
            $table->text('texto');
            $table->timestamps();

            $table->foreign('id_componente_investigacion')->references('id')->on('componentes_investigacion');
            $table->foreign('id_user')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('componente_texto');
    }
}
