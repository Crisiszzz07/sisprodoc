<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestigacionTutorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investigacion_tutor', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_investigacion')->unsigned();
            $table->bigInteger('id_user')->unsigned();
            $table->bigInteger('id_tipo')->unsigned();
            $table->bigInteger('estado_id')->unsigned();

            $table->foreign('id_investigacion')->references('id')->on('investigacion');
            $table->foreign('id_user')->references('id')->on('users');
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
        Schema::dropIfExists('investigacion_tutor');
    }
}
