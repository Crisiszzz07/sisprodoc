<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestigacionUserAsignacionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('investigacion_user_asignacion', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_investigacion')->unsigned();            
            $table->bigInteger('id_user')->unsigned();
            $table->string('estado');
            $table->string('motivo')->nullable();
            $table->timestamps();

            $table->foreign('id_investigacion')->references('id')->on('investigacion');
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
        Schema::dropIfExists('componentes_investigacion');
    }
}
